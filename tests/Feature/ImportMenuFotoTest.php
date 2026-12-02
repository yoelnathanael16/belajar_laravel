<?php

namespace Tests\Feature;

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImportMenuFotoTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private string $folder;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->folder = sys_get_temp_dir().'/foto-pawon-test-'.uniqid();
        mkdir($this->folder);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->folder.'/*') ?: [] as $f) {
            unlink($f);
        }
        @rmdir($this->folder);
        parent::tearDown();
    }

    private function buatFoto(string $nama, int $w = 100, int $h = 100): void
    {
        $im = imagecreatetruecolor($w, $h);
        imagejpeg($im, $this->folder.'/'.$nama);
    }

    public function test_imports_and_resizes_mapped_photos(): void
    {
        $this->buatFoto('Ayam Goreng.jpg', 2000, 4000);

        $this->artisan('menu:import-foto', ['folder' => $this->folder])->assertExitCode(0);

        $foto = Menu::where('slug', 'ayam-goreng')->value('foto');
        $this->assertStringStartsWith('menu/', $foto);
        Storage::disk('public')->assertExists($foto);
        [$w, $h] = getimagesize(Storage::disk('public')->path($foto));
        $this->assertSame(1200, $h);
        $this->assertSame(600, $w);
    }

    public function test_one_file_fills_several_menus_with_separate_copies(): void
    {
        $this->buatFoto('Tempe Mendoan.jpg');

        $this->artisan('menu:import-foto', ['folder' => $this->folder])->assertExitCode(0);

        $a = Menu::where('slug', 'mendoan')->value('foto');
        $b = Menu::where('slug', 'mendoan-12k')->value('foto');
        $this->assertNotSame($a, $b);
        Storage::disk('public')->assertExists($a);
        Storage::disk('public')->assertExists($b);
    }

    public function test_replaces_previous_upload_but_keeps_bundled_photo(): void
    {
        Storage::disk('public')->put('menu/lama.jpg', 'x');
        Menu::where('slug', 'botok-ontong')->update(['foto' => 'menu/lama.jpg']);
        $this->assertSame('garang-asem.jpg', Menu::where('slug', 'garang-asem')->value('foto'));
        $bawaan = resource_path('images/pawon/garang-asem.jpg');
        $this->buatFoto('Botok Ontong.jpg');
        $this->buatFoto('Garang Asem.jpg');

        $this->artisan('menu:import-foto', ['folder' => $this->folder])->assertExitCode(0);

        Storage::disk('public')->assertMissing('menu/lama.jpg');
        $this->assertStringStartsWith('menu/', Menu::where('slug', 'garang-asem')->value('foto'));
        $this->assertFileExists($bawaan);
    }

    public function test_failed_write_keeps_old_upload_and_menu_unchanged(): void
    {
        $disk = Storage::disk('public');
        $disk->put('menu/lama.jpg', 'x');
        Menu::where('slug', 'botok-ontong')->update(['foto' => 'menu/lama.jpg']);
        $this->buatFoto('Botok Ontong.jpg');

        // put() gagal diam-diam (return false) seperti disk dengan throw => false.
        $rusak = \Mockery::mock($disk)->makePartial();
        $rusak->shouldReceive('put')->andReturn(false);
        Storage::set('public', $rusak);

        $this->artisan('menu:import-foto', ['folder' => $this->folder])
            ->expectsOutputToContain('gagal menulis foto')
            ->assertExitCode(0);

        $this->assertSame('menu/lama.jpg', Menu::where('slug', 'botok-ontong')->value('foto'));
        $this->assertTrue($disk->exists('menu/lama.jpg'));
    }

    public function test_missing_files_are_skipped(): void
    {
        $this->buatFoto('Weci.jpg');

        $this->artisan('menu:import-foto', ['folder' => $this->folder])->assertExitCode(0);

        $this->assertSame(1, Menu::where('foto', 'like', 'menu/%')->count());
        $this->assertStringStartsWith('menu/', Menu::where('slug', 'weci')->value('foto'));
    }

    public function test_fails_when_folder_missing(): void
    {
        $this->artisan('menu:import-foto', ['folder' => $this->folder.'/tidak-ada'])->assertExitCode(1);

        $this->assertSame(0, Menu::where('foto', 'like', 'menu/%')->count());
    }

    public function test_applies_exif_orientation_so_photo_is_upright(): void
    {
        if (! function_exists('exif_read_data')) {
            $this->markTestSkipped('ext-exif tidak aktif');
        }

        // 200x100, sudut kiri-atas merah; Orientation=6 artinya putar 90 derajat searah jarum jam.
        $im = imagecreatetruecolor(200, 100);
        imagefilledrectangle($im, 0, 0, 199, 99, imagecolorallocate($im, 255, 255, 255));
        imagefilledrectangle($im, 0, 0, 39, 39, imagecolorallocate($im, 255, 0, 0));
        ob_start();
        imagejpeg($im, null, 95);
        $jpeg = ob_get_clean();
        $tiff = "II*\x00\x08\x00\x00\x00"."\x01\x00"."\x12\x01\x03\x00\x01\x00\x00\x00\x06\x00\x00\x00"."\x00\x00\x00\x00";
        $exif = "Exif\x00\x00".$tiff;
        $app1 = "\xFF\xE1".pack('n', strlen($exif) + 2).$exif;
        file_put_contents($this->folder.'/Weci.jpg', substr($jpeg, 0, 2).$app1.substr($jpeg, 2));

        $this->artisan('menu:import-foto', ['folder' => $this->folder])->assertExitCode(0);

        $hasil = imagecreatefromjpeg(Storage::disk('public')->path(Menu::where('slug', 'weci')->value('foto')));
        $this->assertSame(100, imagesx($hasil));
        $this->assertSame(200, imagesy($hasil));
        $merah = fn (int $x, int $y) => (imagecolorat($hasil, $x, $y) >> 16 & 255) > 200 && (imagecolorat($hasil, $x, $y) >> 8 & 255) < 80;
        $this->assertTrue($merah(90, 10), 'sudut merah harus di kanan-atas');
        $this->assertFalse($merah(10, 10));
    }
}
