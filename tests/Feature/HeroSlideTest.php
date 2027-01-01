<?php

namespace Tests\Feature;

use App\Filament\Resources\HeroSlides\Pages\CreateHeroSlide;
use App\Filament\Resources\HeroSlides\Pages\EditHeroSlide;
use App\Models\HeroSlide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class HeroSlideTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function buatSlide(array $override = []): HeroSlide
    {
        return HeroSlide::create(array_merge([
            'gambar' => 'https://contoh.test/slide.jpg',
            'teks_alternatif' => 'Slide contoh',
            'urutan' => 1,
            'aktif' => true,
        ], $override));
    }

    public function test_slide_aktif_tampil_sesuai_urutan_dan_yang_nonaktif_tidak_tampil(): void
    {
        $this->buatSlide(['gambar' => 'https://contoh.test/b.jpg', 'teks_alternatif' => 'Alt B', 'urutan' => 2]);
        $this->buatSlide(['gambar' => 'https://contoh.test/a.jpg', 'teks_alternatif' => 'Alt A', 'urutan' => 1]);
        $this->buatSlide(['gambar' => 'https://contoh.test/c.jpg', 'teks_alternatif' => 'Alt C', 'urutan' => 3, 'aktif' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Kenali tanaman di sekitar desa kita')
            ->assertSee('Lihat katalog tanaman')
            ->assertSeeInOrder(['https://contoh.test/a.jpg', 'https://contoh.test/b.jpg'])
            ->assertSeeInOrder(['Alt A', 'Alt B'])
            ->assertDontSee('Alt C')
            ->assertDontSee('https://contoh.test/c.jpg');
    }

    public function test_tanpa_slide_aktif_hero_memakai_gradasi_hijau(): void
    {
        $this->buatSlide(['aktif' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee('from-green-900')
            ->assertSee('Kenali tanaman di sekitar desa kita')
            ->assertDontSee('hero-track')
            ->assertDontSee('hero.jpg');
    }

    public function test_satu_slide_tanpa_titik_dan_tanpa_autoplay(): void
    {
        $this->buatSlide();

        $this->get('/')
            ->assertOk()
            ->assertSee('hero-track')
            ->assertSee('fetchpriority="high"', false)
            ->assertDontSee('hero-dots')
            ->assertDontSee('setInterval');
    }

    public function test_dua_slide_punya_titik_indikator_dan_autoplay(): void
    {
        $this->buatSlide(['urutan' => 1]);
        $this->buatSlide(['urutan' => 2, 'gambar' => 'https://contoh.test/dua.jpg']);

        $this->get('/')
            ->assertOk()
            ->assertSee('hero-dots')
            ->assertSee('data-slide="0"', false)
            ->assertSee('data-slide="1"', false)
            ->assertSee('setInterval', false)
            ->assertSee('fetchpriority="high"', false)
            ->assertSee('loading="lazy"', false);
    }

    public function test_autoplay_tidak_berhenti_saat_kursor_di_atas_tetapi_berhenti_saat_ditekan(): void
    {
        $this->buatSlide(['urutan' => 1]);
        $this->buatSlide(['urutan' => 2, 'gambar' => 'https://contoh.test/dua.jpg']);

        $this->get('/')
            ->assertOk()
            ->assertSee('JEDA_SETELAH_DITEKAN = 3000', false)
            ->assertSee('track.addEventListener(ev, tahan', false)
            ->assertSee('document.addEventListener(ev, lepas', false)
            ->assertDontSee('mouseenter', false)
            ->assertDontSee('mouseleave', false);
    }

    public function test_batas_lima_slide_aktif_dan_slide_nonaktif_tidak_dihitung(): void
    {
        Storage::fake('public');

        for ($i = 1; $i <= 5; $i++) {
            Storage::disk('public')->put("hero/{$i}.jpg", 'x');
            $this->buatSlide(['urutan' => $i, 'gambar' => "hero/{$i}.jpg"]);
        }

        // Slide aktif ke-6 ditolak.
        Livewire::test(CreateHeroSlide::class)
            ->fillForm([
                'gambar' => UploadedFile::fake()->image('baru.jpg', 1600, 900),
                'teks_alternatif' => 'Baru',
                'aktif' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['aktif']);

        $this->assertDatabaseCount('hero_slides', 5);

        // Slide nonaktif tidak dibatasi.
        Livewire::test(CreateHeroSlide::class)
            ->fillForm([
                'gambar' => UploadedFile::fake()->image('nonaktif.jpg', 1600, 900),
                'teks_alternatif' => 'Nonaktif',
                'aktif' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseCount('hero_slides', 6);

        // Mengaktifkan slide nonaktif saat sudah ada 5 aktif ditolak.
        $nonaktif = HeroSlide::where('aktif', false)->firstOrFail();

        Livewire::test(EditHeroSlide::class, ['record' => $nonaktif->getRouteKey()])
            ->fillForm(['aktif' => true])
            ->call('save')
            ->assertHasFormErrors(['aktif']);

        // Nonaktifkan satu slide lain, lalu aktifkan slide tadi: boleh.
        $aktif = HeroSlide::where('aktif', true)->firstOrFail();

        Livewire::test(EditHeroSlide::class, ['record' => $aktif->getRouteKey()])
            ->fillForm(['aktif' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        Livewire::test(EditHeroSlide::class, ['record' => $nonaktif->getRouteKey()])
            ->fillForm(['aktif' => true])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(5, HeroSlide::where('aktif', true)->count());
    }

    public function test_akses_resource_slide_hanya_admin(): void
    {
        $this->get('/admin/hero-slides')->assertRedirect('/admin/login');

        $bukanAdmin = User::factory()->create(['is_admin' => false]);
        $this->actingAs($bukanAdmin)->get('/admin/hero-slides')->assertForbidden();

        $this->actingAs($this->admin())
            ->get('/admin/hero-slides')
            ->assertOk()
            ->assertSee('Slide Beranda');
    }

    public function test_upload_gambar_hero_diperkecil_ke_lebar_maksimal_1600(): void
    {
        Storage::fake('public');
        $slide = $this->buatSlide(['gambar' => 'https://contoh.test/lama.jpg']);

        Livewire::test(EditHeroSlide::class, ['record' => $slide->getRouteKey()])
            ->fillForm(['gambar' => UploadedFile::fake()->image('hero.jpg', 2400, 1200)])
            ->call('save')
            ->assertHasNoFormErrors();

        $slide->refresh();

        $this->assertStringStartsWith('hero/', $slide->gambar);
        $this->assertStringEndsWith('.jpg', $slide->gambar);
        Storage::disk('public')->assertExists($slide->gambar);

        $info = getimagesize(Storage::disk('public')->path($slide->gambar));

        $this->assertSame(1920, $info[0]);
        $this->assertSame(960, $info[1]);
        $this->assertSame(IMAGETYPE_JPEG, $info[2]);
    }

    public function test_urutan_otomatis_saat_membuat_slide_baru(): void
    {
        Storage::fake('public');

        Livewire::test(CreateHeroSlide::class)
            ->fillForm([
                'gambar' => UploadedFile::fake()->image('satu.jpg', 1600, 900),
                'aktif' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::test(CreateHeroSlide::class)
            ->fillForm([
                'gambar' => UploadedFile::fake()->image('dua.jpg', 1600, 900),
                'aktif' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame([1, 2], HeroSlide::orderBy('urutan')->pluck('urutan')->all());
    }

    public function test_slide_pakai_teks_khusus_dan_fallback_ke_teks_utama(): void
    {
        \App\Models\HeroSetting::utama()->update([
            'judul' => 'Judul Utama Desa',
            'deskripsi' => 'Deskripsi utama desa.',
            'tombol_teks' => 'Tombol Utama',
            'tombol_link' => '/tanaman',
        ]);

        $this->buatSlide([
            'urutan' => 1,
            'judul' => 'Judul Slide Khusus',
            'deskripsi' => 'Deskripsi khusus slide satu.',
            'tombol_teks' => 'Jelajahi',
            'tombol_link' => '/#program',
        ]);

        $this->buatSlide([
            'urutan' => 2,
            'gambar' => 'https://contoh.test/dua.jpg',
            'judul' => null,
            'deskripsi' => null,
            'tombol_teks' => null,
            'tombol_link' => null,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Judul Slide Khusus')
            ->assertSee('Deskripsi khusus slide satu.')
            ->assertSee('Jelajahi')
            ->assertSee('href="/#program"', false)
            ->assertSee('Judul Utama Desa')
            ->assertSee('Deskripsi utama desa.')
            ->assertSee('Tombol Utama')
            ->assertSee('href="/tanaman"', false);
    }

    public function test_admin_bisa_menyimpan_teks_slide_dan_teks_utama(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('hero/lama.jpg', 'x');
        $slide = $this->buatSlide(['gambar' => 'hero/lama.jpg']);

        $this->actingAs($this->admin());

        Livewire::test(EditHeroSlide::class, ['record' => $slide->getRouteKey()])
            ->fillForm([
                'judul' => 'Judul Dari Admin',
                'deskripsi' => 'Deskripsi singkat dari admin.',
                'tombol_teks' => 'Buka Katalog',
                'tombol_link' => '/tanaman',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $slide->refresh();
        $this->assertSame('Judul Dari Admin', $slide->judul);
        $this->assertSame('Deskripsi singkat dari admin.', $slide->deskripsi);
        $this->assertSame('Buka Katalog', $slide->tombol_teks);
        $this->assertSame('/tanaman', $slide->tombol_link);

        Livewire::test(\App\Filament\Resources\HeroSlides\Pages\ListHeroSlides::class)
            ->callAction('teks_utama', [
                'judul' => 'Teks Utama Baru',
                'deskripsi' => 'Deskripsi utama baru.',
                'tombol_teks' => 'Lihat Semua',
                'tombol_link' => '/tanaman',
            ])
            ->assertHasNoActionErrors();

        $utama = \App\Models\HeroSetting::utama();
        $this->assertSame('Teks Utama Baru', $utama->judul);
        $this->assertSame('Deskripsi utama baru.', $utama->deskripsi);
        $this->assertSame('Lihat Semua', $utama->tombol_teks);

        // Link tidak aman (javascript:) ditolak pada slide maupun teks utama.
        Livewire::test(EditHeroSlide::class, ['record' => $slide->getRouteKey()])
            ->fillForm(['tombol_link' => 'javascript:alert(1)'])
            ->call('save')
            ->assertHasFormErrors(['tombol_link']);

        Livewire::test(\App\Filament\Resources\HeroSlides\Pages\ListHeroSlides::class)
            ->callAction('teks_utama', [
                'judul' => 'Teks Utama Baru',
                'deskripsi' => 'Deskripsi utama baru.',
                'tombol_teks' => 'Lihat Semua',
                'tombol_link' => 'javascript:alert(1)',
            ])
            ->assertHasActionErrors(['tombol_link']);
    }
}
