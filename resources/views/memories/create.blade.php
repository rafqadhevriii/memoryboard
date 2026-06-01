@extends('layouts.app')

@section('content')
<div class="create-memory-container">

    <div class="create-memory-card">

        <div class="create-memory-header">
            <p class="create-memory-label">
                Create Memory
            </p>

            <h1 class="create-memory-title">
                Tambah Kenangan Baru
            </h1>

            <p class="create-memory-subtitle">
                Simpan cerita, foto, lokasi, dan orang yang terlibat dalam momen ini.
            </p>
        </div>

        <div class="create-memory-body">
            <form action="{{ route('board.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="form-label">
                        Judul Momen
                    </label>

                    <input
                        type="text"
                        name="title"
                        required
                        placeholder="Tuliskan nama memori ini..."
                        class="memory-input"
                    >
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">
                            Kategori
                        </label>

                        <select name="category" required class="memory-select">
                            <option value="">Pilih Kategori</option>

                            @foreach(\App\Models\Category::all() as $cat)
                                <option value="{{ $cat->name }}">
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
                            <option value="PUBLISHED">Published</option>
                            <option value="DRAFT">Draft</option>
                            <option value="ARCHIVED">Archived</option>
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
                        placeholder="Ceritakan detail momen berhargamu di sini..."
                        class="memory-textarea"
                    ></textarea>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">
                            Lokasi
                        </label>

                        <input
                            type="text"
                            name="location"
                            placeholder="Contoh: Banda Aceh"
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
                            placeholder="Contoh: Budi, Ani, Andi"
                            class="memory-input"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Unggah Foto Momen
                    </label>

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
                        Simpan Kenangan
                    </button>
                </div>

            </form>
        </div>

    </div>

</div>
@endsection
