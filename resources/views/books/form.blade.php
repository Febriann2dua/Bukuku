<div>
    <label>Judul</label>
    <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}" required><br>
    <label>Penulis</label>
    <input type="text" name="author" value="{{ old('author', $book->author ?? '') }}" required><br>
    <label>Tahun Terbit</label>
    <input type="number" name="published_year" value="{{ old('published_year', $book->published_year ?? '') }}" required><br>
    <label>Deskripsi</label>
    <textarea name="description">{{ old('description', $book->description ?? '') }}</textarea><br>
</div>
