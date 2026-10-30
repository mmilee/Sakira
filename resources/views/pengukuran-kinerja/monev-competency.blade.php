@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- HEADER TITLE TANPA FOTO -->
    <div class="bg-sky-900 rounded-2xl p-6 md:p-8 shadow-sm border border-sky-800 flex items-center justify-between">
        <div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-amber-300 tracking-wide">
                Monev Competency ASN
            </h1>
            <p class="text-sky-100 text-sm mt-1 font-medium">
                Monitoring dan Evaluasi Pemenuhan Kompetensi Aparatur Sipil Negara
            </p>
        </div>
        <div class="hidden sm:block text-amber-300 opacity-20">
            <i class="fa-solid fa-user-graduate text-6xl"></i>
        </div>
    </div>

    <!-- KONTEN DAFTAR TAUTAN MONEV -->
    <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm space-y-4">
        <h2 class="text-xl font-bold text-sky-800 border-b border-sky-100 pb-2">
            Dokumen Evaluasi Kompetensi
        </h2>

        <div class="space-y-3 pt-1">
            <a href="https://docs.google.com/spreadsheets" target="_blank" 
               class="flex items-center justify-between p-3.5 bg-slate-50 hover:bg-sky-50 border border-slate-200 hover:border-sky-300 rounded-xl transition group">
                <div class="flex items-center gap-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <span class="text-sm font-semibold text-slate-700 group-hover:text-sky-800">Matriks Pemenuhan Jam Pelajaran (JP) ASN</span>
                </div>
                <i class="fa-solid fa-angles-right text-xs text-sky-600 group-hover:translate-x-1 transition-transform"></i>
            </a>

            <a href="https://docs.google.com/spreadsheets" target="_blank" 
               class="flex items-center justify-between p-3.5 bg-slate-50 hover:bg-sky-50 border border-slate-200 hover:border-sky-300 rounded-xl transition group">
                <div class="flex items-center gap-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <span class="text-sm font-semibold text-slate-700 group-hover:text-sky-800">Laporan Evaluasi Pengembangan Kompetensi</span>
                </div>
                <i class="fa-solid fa-angles-right text-xs text-sky-600 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
    </div>

</div>
@endsection