@extends('layouts.app')

@section('content')
<div class="memory-detail-container animate-fade-in">

    <div class="memory-detail-actions">
        <a href="{{ route('board.index') }}" class="detail-back-link">
            Kembali ke Board
        </a>

        <div class="detail-action-group">
            <a href="{{ route('board.edit', $memory->id) }}" class="detail-edit-btn">
                Edit
            </a>

            <form
                action="{{ route('board.destroy', $memory->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menghapus kenangan ini?')"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="detail-delete-btn">
                    Hapus
                </button>
            </form>
        </div>
    </div>

    <article class="memory-detail-card">

        @if(!empty($memory->image_url))
            <div class="detail-image-wrapper">
                <img
                    src="{{ asset($memory->image_url) }}"
                    class="detail-image"
                    alt="{{ $memory->title }}"
                >
            </div>
        @endif

        <div class="detail-meta">
            <span class="detail-category">
                {{ $memory->category }}
            </span>

            @if(!empty($memory->location))
                <span class="detail-location">
                    {{ $memory->location }}
                </span>
            @endif

            <span class="detail-date">
                {{ \Carbon\Carbon::parse($memory->created_at)->format('d F Y H:i') }}
            </span>
        </div>

        <h1 class="detail-title">
            {{ $memory->title }}
        </h1>

        <div class="detail-content">
            {{ $memory->content }}
        </div>

    </article>

</div>
@endsection
