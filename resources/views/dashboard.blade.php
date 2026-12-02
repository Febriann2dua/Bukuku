@extends('layouts.app')

@section('content')
<div class="text-center">
    <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
    <p class="lead">Aplikasi manajemen katalog buku pribadi.</p>
    <a href="{{ route('books.index') }}" class="btn btn-success mt-3">Lihat Daftar Buku</a>
</div>
@endsection
