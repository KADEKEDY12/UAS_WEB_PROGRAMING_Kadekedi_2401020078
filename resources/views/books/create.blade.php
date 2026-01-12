@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <h5 class="mb-0">➕ Tambah Buku</h5>
    </div>

    <div class="card-body">
        <form method="POST"
              action="{{ route('books.store') }}"
              enctype="multipart/form-data">
            @csrf

            <!-- Judul -->
            <div class="mb-3">
                <label class="form-label">Judul Buku</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       placeholder="Judul Buku"
                       required>
            </div>

            <!-- Penulis -->
            <div class="mb-3">
                <label class="form-label">Penulis</label>
                <input type="text"
                       name="author"
                       class="form-control"
                       placeholder="Nama Penulis"
                       required>
            </div>

            <!-- Tahun -->
            <div class="mb-3">
                <label class="form-label">Tahun Terbit</label>
                <input type="number"
                       name="year"
                       class="form-control"
                       placeholder="Tahun"
                       required>
            </div>

            <!-- Kategori -->
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id"
                        class="form-select"
                        required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

        
            <!-- Tombol -->
            <div class="d-flex gap-2">
                <button class="btn btn-primary">
                    💾 Simpan Buku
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
