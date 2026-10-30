@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- HERO BANNER DENGAN BACKGROUND FOTO GEDUNG -->
    <div class="relative w-full h-48 md:h-56 rounded-2xl overflow-hidden shadow-lg border border-slate-200">
        <!-- Foto Background Gedung (Ganti kantor.jpg dengan foto Anda di public/images/) -->
        <img src="{{ asset('images/kantor.jpg') }}" 
             alt="Gedung BKK Banjarmasin" 
             class="w-full h-full object-cover"
             onerror="this.src='https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=1200'">
        
        <!-- Overlay Gelap agar Teks Judul Terbaca Jelas -->
        <div class="absolute inset-0 bg-gradient-to-r from-sky-950/80 via-sky-900/60 to-transparent flex items-center px-8">
            <div>
                <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-wide drop-shadow-md">
                    Perencanaan Kinerja
                </h1>
                <p class="text-sky-100 text-sm mt-1 font-medium">
                    Balai Kekarantinaan Kesehatan (BKK) Kelas I Banjarmasin
                </p>
            </div>
        </div>
    </div>

    <!-- KONTEN DAFTAR TARGET & DOKUMEN -->
    <div class="bg-white rounded-2xl p-6 md:p-8 border border-slate-200 shadow-sm space-y-10">
        
        <!-- SEKSI 1: TARGET KINERJA 2026 -->
        <div class="flex flex-col md:flex-row items-center gap-6 md:gap-10 pb-8 border-b border-slate-200">
            <!-- Ilustrasi Target -->
            <div class="w-32 h-32 md:w-40 md:h-40 shrink-0 flex items-center justify-center bg-sky-50 rounded-2xl p-4 border border-sky-100 shadow-inner">
                <i class="fa-solid fa-bullseye text-6xl text-sky-600"></i>
            </div>
            
            <!-- Daftar Link -->
            <div class="flex-1 space-y-4 w-full">
                <h2 class="text-2xl font-bold text-sky-700 border-b border-sky-100 pb-2">
                    Target Kinerja 2026
                </h2>
                
                <div class="space-y-3 pt-1">
                    <a href="https://docs.google.com/spreadsheets" target="_blank" 
                       class="flex items-center justify-between p-3.5 bg-slate-50 hover:bg-sky-50 border border-slate-200 hover:border-sky-300 rounded-xl transition group">
                        <div class="flex items-center gap-3">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span class="text-sm font-semibold text-slate-700 group-hover:text-sky-800">Target Kinerja Satker</span>
                        </div>
                        <i class="fa-solid fa-angles-right text-xs text-sky-600 group-hover:translate-x-1 transition-transform"></i>
                    </a>

                    <a href="https://docs.google.com/spreadsheets" target="_blank" 
                       class="flex items-center justify-between p-3.5 bg-slate-50 hover:bg-sky-50 border border-slate-200 hover:border-sky-300 rounded-xl transition group">
                        <div class="flex items-center gap-3">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span class="text-sm font-semibold text-slate-700 group-hover:text-sky-800">Rencana & Target Kinerja Individu</span>
                        </div>
                        <i class="fa-solid fa-angles-right text-xs text-sky-600 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- SEKSI 2: TARGET KINERJA 2025 -->
        <div class="flex flex-col md:flex-row items-center gap-6 md:gap-10">
            <!-- Ilustrasi Target -->
            <div class="w-32 h-32 md:w-40 md:h-40 shrink-0 flex items-center justify-center bg-blue-50 rounded-2xl p-4 border border-blue-100 shadow-inner">
                <i class="fa-solid fa-bullseye text-6xl text-blue-600"></i>
            </div>
            
            <!-- Daftar Link -->
            <div class="flex-1 space-y-4 w-full">
                <h2 class="text-2xl font-bold text-sky-700 border-b border-sky-100 pb-2">
                    Target Kinerja 2025
                </h2>
                
                <div class="space-y-3 pt-1">
                    <a href="https://docs.google.com/spreadsheets" target="_blank" 
                       class="flex items-center justify-between p-3.5 bg-slate-50 hover:bg-sky-50 border border-slate-200 hover:border-sky-300 rounded-xl transition group">
                        <div class="flex items-center gap-3">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span class="text-sm font-semibold text-slate-700 group-hover:text-sky-800">Target Kinerja Satker</span>
                        </div>
                        <i class="fa-solid fa-angles-right text-xs text-sky-600 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection