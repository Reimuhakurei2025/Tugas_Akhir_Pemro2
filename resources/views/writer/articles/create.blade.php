@extends('layouts.main')

@section('title', 'Tulis Artikel - NyawitSpot')

@section('content')
<section class="writer-section">
    <div class="container">
        <div class="writer-panel form-panel">
            <h1>Tulis Artikel Baru</h1>
            <p>Artikel baru akan disimpan sebagai draft.</p>

            @if ($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali input kamu:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('writer.articles.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-field">
                    <label for="title">Judul Artikel</label>
                    <input id="title" name="title" type="text"
                        value="{{ old('title') }}" required maxlength="255">
                </div>

                <div class="form-field">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('category_id')==$category->id)>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label for="excerpt">Ringkasan (opsional)</label>
                    <textarea id="excerpt" name="excerpt" rows="3"
                        maxlength="500">{{ old('excerpt') }}</textarea>
                </div>

                <div class="form-field">
                    <label for="content">Isi Artikel</label>
                    <textarea id="content" name="content" rows="12"
                        required>{{ old('content') }}</textarea>
                </div>

                <div class="form-field">
                    <label for="featured_image">Gambar Utama (opsional)</label>
                    <input id="featured_image" name="featured_image"
                        type="file" accept=".jpg,.jpeg,.png,.webp">
                    <small>Format JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.</small>
                </div>

                <div class="form-actions">
                    <a href="{{ route('writer.dashboard') }}" class="btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary">
                        Simpan Draft
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection