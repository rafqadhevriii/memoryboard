@extends('layouts.app')

@section('content')
<div class="create-memory-container">

    <div class="create-memory-card">

        <div class="create-memory-header">
            <p class="create-memory-label">
                Edit Memory
            </p>

            <h1 class="create-memory-title">
                Ubah Kenangan
            </h1>

            <p class="create-memory-subtitle">
                Perbarui cerita, foto, lokasi, dan detail momen yang sudah kamu simpan.
            </p>
        </div>

        <div class="create-memory-body">
            <form action="{{ route('board.update', $memory->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">
                        Judul Momen
                    </label>

                    <input
                        type="text"
                        name="title"
                        value="{{ old('title', $memory->title) }}"
                        required
                        class="memory-input"
                    >
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">
                            Kategori
                        </label>

                        <select name="category" required class="memory-select">
                            @foreach(\App\Models\Category::all() as $cat)
                                <option
                                    value="{{ $cat->name }}"
                                    {{ old('category', $memory->category) == $cat->name ? 'selected' : '' }}
                                >
                                    {{ ucfirst(strtolower($cat->name)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Status
                        </label>

                        <select name="status" class="memory-select">
                            <option value="PUBLISHED" {{ old('status', $memory->status) == 'PUBLISHED' ? 'selected' : '' }}>
                                Published
                            </option>

                            <option value="DRAFT" {{ old('status', $memory->status) == 'DRAFT' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="ARCHIVED" {{ old('status', $memory->status) == 'ARCHIVED' ? 'selected' : '' }}>
                                Archived
                            </option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Cerita / Isi Memori
                    </label>

                    <textarea
                        name="content"
                        required
                        class="memory-textarea"
                    >{{ old('content', $memory->content) }}</textarea>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">
                            Lokasi
                        </label>

                        <input
                            type="text"
                            name="location"
                            value="{{ old('location', $memory->location) }}"
                            class="memory-input"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Bersama
                        </label>

                        <input
                            type="text"
                            name="friends"
                            value="{{ old('friends', is_array($memory->tags) ? implode(', ', $memory->tags) : '') }}"
                            class="memory-input"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Ganti Foto Momen
                    </label>

                    @if($memory->image_url)
                        <div class="current-image-note">
                            <span>Foto sekarang:</span>
                            <span>{{ $memory->image_url }}</span>
                        </div>
                    @endif

                    <input
                        type="file"
                        name="image"
                        class="memory-file"
                    >
                </div>

                <div class="memory-footer">
                    <a href="{{ route('board.index') }}" class="memory-back">
                        Kembali
                    </a>

                    <button type="submit" class="memory-submit">
                        Perbarui Kenangan
                    </button>
                </div>

            </form>
        </div>

    </div>

</div>
@endsection
