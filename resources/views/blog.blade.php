@extends('layout.app')
@section('content')
    <main class="flex-grow w-full max-w-4xl mx-auto px-4 py-12">
        <div class="mb-10 border-b border-slate-300 pb-4">
            <h1 class="text-3xl md:text-4xl font-bold text-slate-900">Catatan & Eksplorasi</h1>
            <p class="text-slate-600 mt-2">coding,dan logika algoritma.</p>
        </div>
        <div class="flex flex-col gap-6">
            <article class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="text-2xl font-bold text-slate-900 mb-2">Aplikasi calculator HSr</h3>
                <p class="text-xs text-slate-400 mb-4">Dipublikasikan pada: 19 Oktober 2026</p>
                <p class="text-slate-600 leading-relaxed">
                    Sebuah aplikasi yang digunakan untuk menghitung material level up dari sebuah karakter di game honkai
                    star rail (masih belum selesai) saat ini baru ada 3 karakter.</p>
                <a href="https://github.com/jovianpieter/VisualProgramming-JovianPieter"
                    class="inline-block mt-4 text-blue-600 font-semibold text-sm">Lihat &rarr;</a>
            </article>
            <article class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="text-2xl font-bold text-slate-900 mb-2">Jurnal pelajaran calculus</h3>
                <p class="text-xs text-slate-400 mb-4">Dipublikasikan pada: 05 Oktober 2026</p>
                <p class="text-slate-600 leading-relaxed">
                    Menulis catatan dari pelajaran calculus tentang apa yang saya pahami selama satu semester. saat ini baru
                    di minggu ke 6 belum selesai
                </p>
                <a href="https://jovianpieter.github.io/" class="inline-block mt-4 text-blue-600 font-semibold text-sm">Baca
                    &rarr;</a>
            </article>
        </div>
    </main>
@endsection