@extends('layouts.app')

@section('content')
<div class="container py-4">

<!-- HEADER -->
<div class="d-flex justify-content-between mb-4">
    <h4 class="fw-bold">📚 Koleksi Buku</h4>
    <a href="{{ route('books.create') }}" class="btn btn-primary">
        ➕ Tambah Buku
    </a>
</div>

<!-- FILTER -->
<form class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               class="form-control"
               placeholder="Cari judul / penulis">
    </div>

    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">-- Semua Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                    {{ request('category') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <button class="btn btn-primary w-100">🔍 Filter</button>
    </div>
</form>

<!-- CARD GRID -->
<div class="row">
@foreach($books as $book)
<div class="col-md-4 mb-4">
    <div class="card shadow-sm h-100 border-0">

        <!-- COVER
        <img src="{{ $book->cover
            ? asset('storage/'.$book->cover)
            : asset('images/default-book.png') }}"
             class="card-img-top"
             style="height:220px; object-fit:cover"> -->

        <div class="card-body d-flex flex-column">
            <h6 class="fw-bold">{{ $book->title }}</h6>
            <small class="text-muted">{{ $book->author }}</small>

            <span class="badge bg-info my-2">
                {{ $book->category->name }}
            </span>

            <div class="mt-auto d-flex gap-2">
                <a href="{{ route('books.edit',$book->id) }}"
                   class="btn btn-warning btn-sm w-100">
                    ✏️ Edit
                </a>
            </div>
        </div>
    </div>
</div>
@endforeach
</div>

<!-- PAGINATION -->
<div class="mt-4">
    {{ $books->withQueryString()->links('pagination::bootstrap-5') }}
</div>

</div>
@endsection
