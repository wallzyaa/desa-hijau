<?php

namespace Tests\Feature;

use App\Filament\Resources\Plants\Pages\CreatePlant;
use App\Filament\Resources\Plants\Pages\EditPlant;
use App\Filament\Widgets\PlantStatsWidget;
use App\Models\Plant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DummyPlantSeeder;
use Database\Seeders\PlantSeeder;
use Database\Seeders\ProductionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_tamu_yang_membuka_admin_diarahkan_ke_halaman_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/plants')->assertRedirect('/admin/login');
    }

    public function test_admin_bisa_membuka_daftar_tanaman(): void
    {
        $this->seed(PlantSeeder::class);

        $this->actingAs($this->admin())
            ->get('/admin/plants')
            ->assertOk()
            ->assertSee('Tanaman')
            ->assertSee('Jahe');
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
        $this->seed(PlantSeeder::class);
        $plant = Plant::where('slug', 'jahe')->firstOrFail();

        Livewire::test(EditPlant::class, ['record' => $plant->getRouteKey()])
            ->fillForm(['status' => 'Sudah ditanam'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Sudah ditanam', $plant->fresh()->status);
    }

    public function test_admin_bisa_menghapus_tanaman(): void
    {
        $this->seed(PlantSeeder::class);
        $plant = Plant::where('slug', 'jahe')->firstOrFail();

        Livewire::test(EditPlant::class, ['record' => $plant->getRouteKey()])
            ->callAction('delete');

        $this->assertDatabaseMissing('plants', ['slug' => 'jahe']);
    }

    public function test_foto_hasil_upload_admin_tampil_di_halaman_publik(): void
    {
        Storage::fake('public');
        $this->seed(PlantSeeder::class);
        $plant = Plant::where('slug', 'jahe')->firstOrFail();

        Livewire::test(EditPlant::class, ['record' => $plant->getRouteKey()])
            ->fillForm([
                'foto_url' => UploadedFile::fake()->image('jahe.jpg'),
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
        $this->seed(PlantSeeder::class);
        $this->seed(DummyPlantSeeder::class);

        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertOk();

        Livewire::test(PlantStatsWidget::class)
            ->assertSee('Total tanaman')
            ->assertSee('Sayuran')
            ->assertSee('Bunga')
            ->assertSee('TOGA')
            ->assertSee('3');
    }

    public function test_seeder_database_tidak_menyertakan_dummy_di_luar_local(): void
    {
        // Environment test bukan local -> dummy tidak boleh ikut.
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('plants', 1);
        $this->assertDatabaseMissing('plants', ['nama_tanaman' => '[DUMMY] Bayam Hijau']);
    }

    public function test_seeder_database_menyertakan_dummy_di_local(): void
    {
        $this->app->detectEnvironment(fn () => 'local');

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('plants', 3);
        $this->assertDatabaseHas('plants', ['nama_tanaman' => '[DUMMY] Bayam Hijau']);
    }

    public function test_seeder_produksi_tanpa_dummy(): void
    {
        $this->seed(ProductionSeeder::class);

        $this->assertDatabaseCount('plants', 1);
        $this->assertDatabaseHas('plants', ['slug' => 'jahe']);
        $this->assertDatabaseMissing('plants', ['nama_tanaman' => '[DUMMY] Mawar Merah']);
    }

    public function test_template_csv_bisa_dibaca_perintah_import(): void
    {
        $this->artisan('plants:import', ['path' => base_path('docs/template-tanaman.csv')])
            ->expectsOutputToContain('1 ditambahkan')
            ->assertSuccessful();

        $this->assertDatabaseHas('plants', [
            'slug' => 'jahe',
            'nama_tanaman' => 'Jahe',
            'kategori' => 'TOGA',
        ]);
    }
}
