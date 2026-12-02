@extends('layout.app')
@section('content')
    <main class="flex-grow w-full flex flex-col items-center justify-center p-4 py-12 gap-8">
        @foreach ($abouts as $about)
        <div class="bg-white border border-slate-200 shadow-sm w-full max-w-2xl rounded-xl p-8 md:p-12 text-center">
            <h3 class="text-slate-900 text-3xl font-bold mb-4">{{ $about->Title }}</h3>
            <p class="text-base text-slate-600 mb-4">
                Halo! Saya adalah mahasiswa Informatika semester {{ $about->Semester }} di {{ $about->kampus->kampus }}.
                Saya memiliki minat dalam mempelajari kode dan logika pemrograman.
            </p>
            <p class="text-base text-slate-600 mb-8">
                Fokus utama saya saat ini adalah mempelajari logika pemrograman
                dan menerapkan praktik penulisan kode yang bersih dan efisien.
            </p>
            <a href="/contact"
                class="inline-block py-2.5 px-6 text-sm rounded-md font-semibold text-white bg-blue-600 hover:bg-blue-700">
                Hubungi Saya
            </a>
        </div>
        <div class="bg-white border border-slate-200 shadow-sm w-full max-w-sm rounded-lg p-4 sm:p-6">
            <div>
                <h3 class="text-slate-900 text-base font-bold">Progres Akademik {{ $about->Progress_akademik }}</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Saat ini sedang menempuh perkuliahan untuk mendalami ilmu komputer dan bahasa pemrograman.
                </p>
            </div>
            <div class="w-full mt-6">
                <div class="flex mb-2 text-sm text-slate-700 font-semibold">
                    <p class="flex-1">Semester {{ $about->Semester }}</p>
                    <p>8 Semester</p>
                </div>
                <div class="bg-slate-200 rounded-full h-2.5">
                    <div class="h-full rounded-full bg-blue-600" style="width: 37.5%;"></div>
                </div>
            </div>
        </div>
        @endforeach
    </main>
@endsection