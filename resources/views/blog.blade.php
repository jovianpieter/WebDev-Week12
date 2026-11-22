@extends('layout.app')
@section('content')
    <main class="flex-grow w-full max-w-4xl mx-auto px-4 py-12">
        <div class="mb-10 border-b border-slate-300 pb-4">
            <h1 class="text-3xl md:text-4xl font-bold text-slate-900">Catatan & Eksplorasi</h1>
            <p class="text-slate-600 mt-2">coding,dan logika algoritma.</p>
        </div>
        @foreach ($blogs as $blog )
        <div class="flex flex-col gap-6">
            <article class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="text-2xl font-bold text-slate-900 mb-2">{{ $blog->Judul }}</h3>
                <p class="text-xs text-slate-400 mb-4">Dipublikasikan pada: {{ $blog->Dipublikasikan }}</p>
                <p class="text-slate-600 leading-relaxed">
                    {{$blog->Isi}}</p>
                <a href="#"
                    class="inline-block mt-4 text-blue-600 font-semibold text-sm">Lihat &rarr;</a>
            </article>
        </div>
        @endforeach
    </main>
@endsection