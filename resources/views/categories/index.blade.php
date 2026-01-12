@extends('layouts.app')

@section('content')
<h4>📂 Kategori</h4>

<form method="POST" action="{{ route('categories.store') }}" class="mb-3">
@csrf
<div class="input-group">
    <input name="name" class="form-control" placeholder="Nama Kategori">
    <button class="btn btn-primary">Tambah</button>
</div>
</form>

<ul class="list-group">
@foreach($categories as $cat)
<li class="list-group-item d-flex justify-content-between">
    {{ $cat->name }}
    <form method="POST" action="{{ route('categories.destroy',$cat->id) }}">
        @csrf @method('DELETE')
        <button class="btn btn-danger btn-sm">Hapus</button>
    </form>
</li>
@endforeach
</ul>
@endsection
