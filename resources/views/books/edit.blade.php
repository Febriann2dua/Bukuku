@extends('layouts.app')

@section('content')
<div class="col-md-6 mx-auto">
    <h3 class="mb-4">Edit Buku</h3>

    <form method="POST" action="{{ route('books.update', $book->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Judul Buku</label>
            <input type="text" name="title" value="{{ $book->title }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="author" class="form-label">Penulis</label>
            <input type="text" name="author" value="{{ $book->author }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="published_year" class="form-label">Tahun Terbit</label>
            <input type="number" name="published_year" value="{{ $book->published_year }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="4">{{ $book->description }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
