@extends('layouts.main')

@section('title', 'Edit Artikel - NyawitSpot')

@section('content')
<section class="writer-section">
    <div class="container">
        <div class="writer-panel form-panel">
            <h1>Edit Artikel</h1>

            @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('writer.articles.update', $article) }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-field">
                    <label for="title">Judul Artikel</label>
                    <input id="title" name="title" type="text"
                        value="{{ old('title', $article->title) }}"
                        required maxlength="255">
                </div>

                <div class="form-field">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" required>
                        @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('category_id', $article->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label for="excerpt">Ringkasan</label>
                    <textarea id="excerpt" name="excerpt" rows="3"
                        maxlength="500">{{ old('excerpt', $article->excerpt) }}</textarea>
                </div>

                <div class="form-field">
                    <label for="content">Isi Artikel</label>
                    <textarea id="content" name="content" rows="12"
                        required>{{ old('content', $article->content) }}</textarea>
                </div>

                @if ($article->featured_image)
                <p>Gambar saat ini:</p>
                <img class="edit-image"
                    src="{{ asset('storage/' . $article->featured_image) }}"
                    alt="Gambar artikel">
                @endif

                <div class="form-field">
                    <label for="featured_image">Ganti Gambar (opsional)</label>
                    <input id="featured_image" name="featured_image"
                        type="file" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="form-actions">
                    <a href="{{ route('writer.dashboard') }}" class="btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection