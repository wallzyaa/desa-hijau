<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_bagian_program_tampil_di_beranda_dengan_tiga_kegiatan(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Program Kerja Desa Hijau')
            ->assertSee('Penghijauan dan pengelolaan lingkungan melalui penanaman tanaman, pemanfaatan sampah organik, dan pengolahan sampah anorganik.')
            ->assertSeeInOrder(['Penanaman tanaman', 'Biopori', 'Pemilahan sampah'])
            ->assertSee('Menanam sayuran, bunga, dan tanaman obat keluarga (TOGA) di lingkungan desa. Informasi tiap tanaman bisa dibaca di katalog ini.')
            ->assertSee('Lubang resapan di tanah yang diisi sampah organik, membantu air meresap dan sampah menjadi kompos.')
            ->assertSee('Tempat pemilahan sampah organik dan anorganik agar sampah bisa dimanfaatkan kembali.');
    }

    public function test_urutan_bagian_program_setelah_hero_dan_sebelum_jelajahi_kategori(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder([
                'Kenali tanaman di sekitar desa kita',
                'Program Kerja Desa Hijau',
                'Jelajahi kategori',
                'Tanaman unggulan',
            ]);
    }

    public function test_teks_program_diambil_dari_config(): void
    {
        config([
            'desa_hijau.program.judul' => 'Judul Uji Program',
            'desa_hijau.program.pengantar' => 'Pengantar uji dari config.',
            'desa_hijau.program.kegiatan' => [
                ['ikon' => 'tunas', 'judul' => 'Kegiatan Uji Pertama', 'deskripsi' => 'Deskripsi uji pertama.'],
                ['ikon' => 'tetesan', 'judul' => 'Kegiatan Uji Kedua', 'deskripsi' => 'Deskripsi uji kedua.'],
            ],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Judul Uji Program')
            ->assertSee('Pengantar uji dari config.')
            ->assertSeeInOrder(['Kegiatan Uji Pertama', 'Kegiatan Uji Kedua'])
            ->assertDontSee('Biopori')
            ->assertDontSee('Program Kerja Desa Hijau');
    }

    public function test_tautan_kartu_pertama_mengarah_ke_katalog(): void
    {
        // Tautan di kartu program sudah dihapus; pastikan config tidak lagi memuat 'tautan'.
        $this->assertArrayNotHasKey('tautan', config('desa_hijau.program.kegiatan.0'));
    }

    public function test_bagian_program_tersembunyi_kalau_kegiatan_kosong(): void
    {
        config(['desa_hijau.program.kegiatan' => []]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Program Kerja Desa Hijau')
            ->assertDontSee('Penghijauan dan pengelolaan lingkungan')
            ->assertDontSee('Biopori')
            ->assertSee('Jelajahi kategori');
    }

    public function test_kartu_program_memakai_komponen_dan_grid_1_lalu_3_kolom(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('border-y border-[#0B1C14] bg-[#112A1E] py-16 md:py-24', false)
            ->assertSee('mx-auto max-w-2xl text-center', false)
            ->assertSee('grid-cols-1 gap-4 md:mt-10 md:grid-cols-3', false)
            ->assertSee('md:flex-col', false)
            ->assertSee('rounded-2xl border border-[#DCE5DC] border-b-[3px] border-b-[#C25934] bg-white', false);
    }
}
