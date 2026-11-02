@extends('layout.app')
@section('content')
    <main class="flex-grow w-full max-w-6xl mx-auto px-4 py-8 flex flex-col justify-center gap-12">
        <div class="text-center">
            <span class="inline-block background-color: bg-black text-emerald-400 rounded-full">
                PROGRAMMER
            </span>

            <h1 class="text-4xl font-extrabold text-slate-900 mb-6">
                Halo, saya Jovian Pieter
            </h1>

            <p class="text-lg text-slate-600 leading-relaxed">
                Mahasiswa IMT Universitas Ciputra Makassar Semester 3.
                Mahasiswa Informatika. Berfokus pada eksplorasi baris kode
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
            <div class="bg-slate-900 p-8 rounded-xl border border-slate-800">
                <h3 class="text-2xl font-bold mb-2 text-white">Web & Software Development</h3>
                <p class="text-slate-300 md:text-base">
                    Membangun aplikasi web dan perangkat lunak yang responsif. Fokus pada pembuatan antarmuka dan sistem
                    yang berjalan lancar.
                </p>
            </div>
            <div class="bg-white p-8 rounded-xl border-2 border-slate-200">
                <h3 class="text-2xl font-bold mb-2 text-slate-900">Algoritma & Logika</h3>
                <p class="text-slate-600 md:text-base">
                    Menerapkan pemecahan masalah yang baik untuk menulis baris kode yang bersih, mudah dibaca, dan efisien.
                </p>
            </div>

        </div>
    </main>
    <!--<script src="js/script.js"></script> -->
@endsection