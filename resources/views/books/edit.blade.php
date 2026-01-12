@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <h5 class="mb-0">✏️ Edit Buku</h5>
    </div>

    <div class="card-body">
        <form method="POST"
              action="{{ route('books.update', $book->id) }}"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Judul -->
            <div class="mb-3">
                <label class="form-label">Judul Buku</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ $book->title }}"
                       required>
            </div>

            <!-- Penulis -->
            <div class="mb-3">
                <label class="form-label">Penulis</label>
                <input type="text"
                       name="author"
                       class="form-control"
                       value="{{ $book->author }}"
                       required>
            </div>

            <!-- Tahun -->
            <div class="mb-3">
                <label class="form-label">Tahun Terbit</label>
                <input type="number"
                       name="year"
                       class="form-control"
                       value="{{ $book->year }}"
                       required>
            </div>

            <!-- Kategori -->
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ $book->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Cover Lama
            @if($book->cover)
                <div class="mb-3">
                    <label class="form-label d-block">Cover Saat Ini</label>
                    <img src="{{ asset('storage/covers/'.$book->cover) }}" alt="Cover Buku">


                </div>
            @endif -->

            <!-- Ganti Cover
            <div class="mb-3">
                <label class="form-label">Ganti Cover (Opsional)</label>
                <input type="file"
                       name="cover"
                       class="form-control"
                       accept="image/*">
            </div> -->

            <!-- Ganti PDF
            <div class="mb-4">
                <label class="form-label">Ganti File PDF (Opsional)</label>
                <input type="file"
                       name="pdf_file"
                       class="form-control"
                       accept="application/pdf">
            </div> -->

            <!-- Tombol -->
            <div class="d-flex gap-2">
                <button class="btn btn-primary">
                    💾 Update Buku
                </button>
                <a href="{{ route('books.index') }}"
                   class="btn btn-secondary">
                    ⬅ Kembali
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
