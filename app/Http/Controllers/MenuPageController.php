<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class MenuPageController extends Controller
{
    public function jadwalLive(): View
    {
        return $this->page('Jadwal Live', 'Kelola jadwal live streaming TikTok E-Label.');
    }

    public function penilaian(): View
    {
        return $this->page('Penilaian', 'Input nilai performa talent setelah live streaming selesai.');
    }

    public function kriteria(): View
    {
        return $this->page('Kriteria', 'Kelola kriteria penilaian untuk perhitungan fuzzy.');
    }

    public function fuzzy(): View
    {
        return $this->page('Proses Fuzzy', 'Proses fuzzifikasi, inferensi, dan defuzzifikasi.');
    }

    public function ranking(): View
    {
        return $this->page('Ranking', 'Lihat hasil ranking talent terbaik berdasarkan nilai fuzzy.');
    }

    public function laporan(): View
    {
        return $this->page('Laporan', 'Cetak dan lihat laporan hasil penilaian talent.');
    }

    public function pengguna(): View
    {
        return $this->page('Pengguna', 'Kelola akun pengguna sistem.');
    }

    private function page(string $title, string $description): View
    {
        return view('menus.placeholder', compact('title', 'description'));
    }
}
