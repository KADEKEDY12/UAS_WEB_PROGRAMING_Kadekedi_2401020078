@extends('layouts.app')

@section('content')

<!-- HERO -->
<div class="hero text-white">
    <div class="container text-center">
        <h1 class="fw-bold mb-3" data-aos="fade-down">
            Selamat Datang di <span class="text-warning">Perpustakaan Digital</span>
        </h1>

        <p class="fs-5 mb-4" data-aos="fade-up">
            Jelajahi ribuan koleksi buku digital dari berbagai kategori
            untuk menambah wawasan dan pengetahuan Anda.
        </p>

        <a href="{{ route('books.index') }}"
           class="btn btn-warning btn-lg px-4"
           data-aos="zoom-in">
            📖 Jelajahi Koleksi
        </a>
    </div>
</div>

<!-- KOLEKSI -->
<div class="container py-5">
    <h3 class="text-center mb-4" data-aos="fade-up">📚 Koleksi Terbaru</h3>

    <div class="row">
        @forelse($books->take(6) as $book)
        <div class="col-md-4 mb-4" data-aos="fade-up">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-semibold">{{ $book->title }}</h5>
                    <small class="text-muted">
                        {{ $book->author }} • {{ $book->year }}
                    </small>

                    <span class="badge bg-info my-2 w-fit">
                        {{ $book->category->name ?? '-' }}
                    </span>

                    <a href="{{ asset('storage/'.$book->pdf_file) }}"
                       target="_blank"
                       class="btn btn-success btn-sm mt-auto">
                        📖 Baca Buku
                    </a>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center">Belum ada buku</p>
        @endforelse
    </div>
</div>

<!-- TENTANG -->
<div id="tentang" class="bg-primary text-white py-5">
    <div class="container text-center" data-aos="fade-up">
        <h4 class="mb-3">Tentang Kami</h4>
        <p>
            Perpustakaan Digital adalah platform buku elektronik
            untuk memudahkan akses literatur kapan saja dan di mana saja.
        </p>
    </div>
</div>

@endsection
