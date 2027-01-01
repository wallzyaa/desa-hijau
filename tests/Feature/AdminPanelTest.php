<?php

namespace Tests\Feature;

use App\Filament\Resources\Plants\Pages\CreatePlant;
use App\Filament\Resources\Plants\Pages\EditPlant;
use App\Filament\Widgets\PlantStatsWidget;
use App\Models\Plant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DummyPlantSeeder;
use Database\Seeders\ProductionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function buatJahe(array $override = []): Plant
    {
        return Plant::create(array_merge([
            'nama_tanaman' => 'Jahe',
            'nama_ilmiah' => 'Zingiber officinale Roscoe',
            'kategori' => 'Tanaman Obat',
            'deskripsi' => 'Tanaman rimpang aromatik.',
            'status' => 'Belum ditanam',
            'foto_url' => 'url-foto-jahe.jpg',
            'link_bibit' => 'https://shopee.co.id/search?keyword=bibit%20jahe',
        ], $override));
    }

    public function test_tamu_yang_membuka_admin_diarahkan_ke_halaman_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/plants')->assertRedirect('/admin/login');
    }

    public function test_admin_bisa_membuka_daftar_tanaman(): void
    {
        $this->buatJahe();

        $this->actingAs($this->admin())
            ->get('/admin/plants')
            ->assertOk()
            ->assertSee('Tanaman')
            ->assertSee('Jahe');
    }

    public function test_user_tanpa_is_admin_ditolak_dari_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/plants')->assertForbidden();
    }

    public function test_user_hasil_make_filament_user_adalah_admin_dan_bisa_masuk_panel(): void
    {
        $this->artisan('make:filament-user', [
            '--name' => 'Admin Baru',
            '--email' => 'admin.baru@example.test',
            '--password' => 'rahasia12345',
        ])->assertSuccessful();

        $user = User::where('email', 'admin.baru@example.test')->firstOrFail();

        $this->assertTrue($user->is_admin);

        $this->actingAs($user)->get('/admin')->assertOk();
        $this->actingAs($user)->get('/admin/plants')->assertOk();
    }

    public function test_tidak_ada_route_registrasi_publik(): void
    {
        $uris = collect(Route::getRoutes())->map(fn ($route) => $route->uri());

        $this->assertFalse($uris->contains(fn (string $uri) => str_contains($uri, 'register')));
        $this->assertFalse($uris->contains(fn (string $uri) => str_contains($uri, 'signup')));

        $this->get('/register')->assertNotFound();
        $this->get('/daftar')->assertNotFound();
    }

    public function test_admin_bisa_menambah_tanaman_lewat_form(): void
    {
        Livewire::test(CreatePlant::class)
            ->fillForm([
                'nama_tanaman' => 'Kenanga',
                'nama_ilmiah' => 'Cananga odorata',
                'kategori' => 'Bunga',
                'deskripsi' => 'Tanaman berbunga harum.',
                'status' => 'Belum ditanam',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('plants', [
            'nama_tanaman' => 'Kenanga',
            'slug' => 'kenanga',
            'kategori' => 'Bunga',
        ]);
    }

    public function test_admin_bisa_mengubah_status_tanaman(): void
    {
        $plant = $this->buatJahe();

        Livewire::test(EditPlant::class, ['record' => $plant->getRouteKey()])
            ->fillForm(['status' => 'Sudah ditanam'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Sudah ditanam', $plant->fresh()->status);
    }

    public function test_admin_bisa_menghapus_tanaman(): void
    {
        $plant = $this->buatJahe();

        Livewire::test(EditPlant::class, ['record' => $plant->getRouteKey()])
            ->callAction('delete');

        $this->assertDatabaseMissing('plants', ['slug' => 'jahe']);
    }

    public function test_foto_hasil_upload_admin_tampil_di_halaman_publik(): void
    {
        Storage::fake('public');
        $plant = $this->buatJahe();

        Livewire::test(EditPlant::class, ['record' => $plant->getRouteKey()])
            ->fillForm([
                'foto_url' => UploadedFile::fake()->image('jahe.jpg', 1200, 900),
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $plant->refresh();

        $this->assertNotNull($plant->foto_url);
        $this->assertStringStartsWith('plants/', $plant->foto_url);
        Storage::disk('public')->assertExists($plant->foto_url);

        $url = '/storage/'.$plant->foto_url;

        $this->get('/tanaman/jahe')
            ->assertOk()
            ->assertSee($url, false);

        $this->get('/tanaman')
            ->assertOk()
            ->assertSee($url, false);
    }

    public function test_dashboard_menampilkan_jumlah_tanaman_dan_per_kategori(): void
    {
        $this->buatJahe();
        Plant::create(['nama_tanaman' => 'Bayam', 'kategori' => 'Sayuran']);
        Plant::create(['nama_tanaman' => 'Mangga', 'kategori' => 'Buah']);
        Plant::create(['nama_tanaman' => 'Mawar', 'kategori' => 'Bunga']);
        Plant::create(['nama_tanaman' => 'Bambu', 'kategori' => 'Lainnya']);

        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertOk();

        Livewire::test(PlantStatsWidget::class)
            ->assertSee('Total tanaman')
            ->assertSee('Sayuran')
            ->assertSee('Buah')
            ->assertSee('Bunga')
            ->assertSee('Tanaman Obat')
            ->assertSee('Lainnya')
            ->assertSee('5');
    }

    public function test_foto_besar_diperkecil_jadi_jpeg_1920px(): void
    {
        Storage::fake('public');
        $plant = $this->buatJahe();

        $besar = UploadedFile::fake()->image('besar.jpg', 2400, 1800);

        Livewire::test(EditPlant::class, ['record' => $plant->getRouteKey()])
            ->fillForm(['foto_url' => $besar])
            ->call('save')
            ->assertHasNoFormErrors();

        $plant->refresh();

        $this->assertStringEndsWith('.jpg', $plant->foto_url);
        Storage::disk('public')->assertExists($plant->foto_url);

        $info = getimagesize(Storage::disk('public')->path($plant->foto_url));

        $this->assertSame(1920, $info[0]);
        $this->assertSame(1440, $info[1]);
        $this->assertSame(IMAGETYPE_JPEG, $info[2]);
    }

    public function test_foto_kecil_tidak_diperbesar(): void
    {
        Storage::fake('public');
        $plant = $this->buatJahe();

        $kecil = UploadedFile::fake()->image('kecil.png', 1200, 800);

        Livewire::test(EditPlant::class, ['record' => $plant->getRouteKey()])
            ->fillForm(['foto_url' => $kecil])
            ->call('save')
            ->assertHasNoFormErrors();

        $info = getimagesize(Storage::disk('public')->path($plant->fresh()->foto_url));

        $this->assertSame(1200, $info[0]);
        $this->assertSame(800, $info[1]);
        $this->assertSame(IMAGETYPE_JPEG, $info[2]);
    }

    public function test_foto_di_bawah_1200px_ditolak(): void
    {
        Storage::fake('public');
        $plant = $this->buatJahe();

        $terlaluKecil = UploadedFile::fake()->image('kecil.png', 600, 400);

        Livewire::test(EditPlant::class, ['record' => $plant->getRouteKey()])
            ->fillForm(['foto_url' => $terlaluKecil])
            ->call('save')
            ->assertHasFormErrors(['foto_url']);
    }

    public function test_foto_lebih_dari_8mb_ditolak(): void
    {
        Storage::fake('public');
        $plant = $this->buatJahe();

        $terlaluBesar = UploadedFile::fake()->image('besar.jpg', 3000, 3000)->size(9000);

        Livewire::test(EditPlant::class, ['record' => $plant->getRouteKey()])
            ->fillForm(['foto_url' => $terlaluBesar])
            ->call('save')
            ->assertHasFormErrors(['foto_url']);

        $this->assertSame('url-foto-jahe.jpg', $plant->fresh()->foto_url);
    }

    public function test_db_seed_di_production_tidak_menambah_tanaman_apa_pun(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $this->artisan('db:seed', ['--force' => true])->assertSuccessful();

        $this->assertDatabaseCount('plants', 0);
    }

    public function test_db_seed_di_local_menghasilkan_11_tanaman(): void
    {
        $this->app->detectEnvironment(fn () => 'local');

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('plants', 11);

        // Hanya data uji lokal: 4 tanaman ditandai sudah ditanam oleh seeder.
        foreach (['Terong Ungu', 'Tomat', 'Cabai Rawit', 'Jahe Emprit'] as $nama) {
            $this->assertDatabaseHas('plants', ['nama_tanaman' => $nama, 'status' => 'Sudah ditanam']);
        }

        $this->assertDatabaseHas('plants', [
            'nama_tanaman' => 'Terong Ungu',
            'kategori' => 'Sayuran',
            'famili' => 'Solanaceae',
            'kerajaan' => 'Plantae',
            'divisi' => 'Tracheophyta',
            'kelas' => 'Magnoliopsida',
            'ordo' => 'Solanales',
        ]);
        $this->assertDatabaseHas('plants', ['nama_tanaman' => 'Bugenvil', 'kategori' => 'Bunga']);
        $this->assertDatabaseHas('plants', ['nama_tanaman' => 'Salam', 'kategori' => 'Tanaman Obat']);
        $this->assertDatabaseHas('plants', ['nama_tanaman' => 'Kencur', 'kategori' => 'Tanaman Obat']);

        $this->assertDatabaseMissing('plants', ['nama_tanaman' => '[DUMMY] Buah Contoh']);
        $this->assertDatabaseMissing('plants', ['nama_tanaman' => '[DUMMY] Tanaman Lainnya']);
        $this->assertDatabaseMissing('plants', ['nama_tanaman' => '[DUMMY] Bayam Hijau']);
        $this->assertDatabaseMissing('plants', ['nama_tanaman' => 'Bayam Hijau']);

        // Idempotent: dijalankan lagi tetap 11.
        $this->seed(DummyPlantSeeder::class);
        $this->assertDatabaseCount('plants', 11);
    }

    public function test_seeder_produksi_kosong_tanpa_data_tanaman(): void
    {
        $this->seed(ProductionSeeder::class);

        $this->assertDatabaseCount('plants', 0);
    }

    public function test_template_csv_bisa_dibaca_perintah_import(): void
    {
        $this->artisan('plants:import', ['path' => base_path('docs/template-tanaman.csv')])
            ->expectsOutputToContain('1 ditambahkan')
            ->assertSuccessful();

        $this->assertDatabaseHas('plants', [
            'slug' => 'jahe',
            'nama_tanaman' => 'Jahe',
            'kategori' => 'Tanaman Obat',
        ]);
    }
}
