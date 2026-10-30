<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KinerjaController extends Controller
{
    // 1. Dashboard Utama
    public function dashboard()
    {
        return view('dashboard');
    }

    // 2. Perencanaan Kinerja
    public function perencanaan()
    {
        return view('perencanaan-kinerja.index');
    }

    public function target2026()
    {
        return view('target-kinerja.target2026');
    }

    public function target2025()
    {
        return view('target-kinerja.target2025');
    }

    public function dokumenPerencanaan()
    {
        return view('perencanaan-kinerja.dokumen');
    }

    // 3. Pengukuran Kinerja / Capaian Kinerja Berkala
    public function capaian2026()
    {
        return view('capaian-kinerja.berkala.capaian2026');
    }

    public function capaian2025()
    {
        return view('capaian-kinerja.berkala.capaian2025');
    }

    public function semester1_2026()
    {
        return view('capaian-kinerja.berkala.semesterI-2026');
    }

    public function semester2_2026()
    {
        return view('capaian-kinerja.berkala.semesterII-2026');
    }

    public function semester1_2025()
    {
        return view('capaian-kinerja.berkala.semesterI-2025');
    }

    public function semester2_2025()
    {
        return view('capaian-kinerja.berkala.semesterII-2025');
    }

    public function monevCompetency()
    {
        return view('pengukuran-kinerja.monev-competency');
    }

    // 4. Pelaporan Kinerja & Evaluasi SAKIP
    public function sakip()
    {
        return view('pelaporan-kinerja.sakip');
    }
}