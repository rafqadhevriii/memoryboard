@extends('layouts.app')

@section('content')
<div class="max-w-[1200px] mx-auto px-6 py-8">

    @if(session('success'))
        <div class="mb-8 px-5 py-4 bg-[#f8f1e7] border border-[#eadfce] text-[#6b4f3a] text-sm rounded-2xl animate-fade-in">
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-10">
        <div>
            <p class="text-xs uppercase tracking-[0.22em] text-[#9c8a78] font-semibold mb-3">
                Memory Collection
            </p>

            <h1 class="text-3xl md:text-4xl font-bold tracking-tight text-[#2a2118]">
                Kenangan Tersimpan
            </h1>

            <p class="text-sm text-[#8b7a68] mt-3 max-w-xl leading-relaxed">
                Potongan cerita, foto, tempat, dan momen kecil yang kamu simpan dalam satu papan digital.
            </p>
        </div>

        <a
            href="{{ route('board.create') }}"
            class="inline-flex items-center justify-center bg-[#8b5e3c] hover:bg-[#744b2c] text-white text-sm font-semibold px-6 py-3 rounded-full shadow-[0_12px_28px_rgba(69,26,3,0.14)] transition"
        >
            Tambah Kenangan
        </a>
    </div>

    <div class="board-grid">
        @if(isset($memories) && $memories->count() > 0)

            @php
                $colors = ['postit-yellow', 'postit-pink', 'postit-blue', 'postit-green'];
                $styles = [
                    'style="transform: rotate(0.6deg);"',
                    'style="transform: rotate(-0.8deg);"',
                    'style="transform: rotate(0.9deg);"',
                    'style="transform: rotate(-0.5deg);"'
                ];
            @endphp

            @foreach($memories as $index => $memory)
                @php
                    $postitColor = $colors[$index % count($colors)];
                    $postitRotate = $styles[$index % count($styles)];
                @endphp

                <div class="postit-wrapper" {!! $postitRotate !!}>
                    <a
                        href="{{ route('board.show', $memory->id) }}"
                        class="block memory-card {{ $postitColor }}"
                    >

                        <div>
                            <div class="flex items-center justify-between text-[11px] font-semibold tracking-wide text-[#8b7a68] uppercase mb-4">
                                <span>
                                    {{ $memory->category ?? 'Note' }}
                                </span>

                                <span>
                                    {{ $memory->created_at ? \Carbon\Carbon::parse($memory->created_at)->format('d M Y') : '-' }}
                                </span>
                            </div>

                            @if(!empty($memory->image_url))
                                <div class="memory-image-container">
                                    <img
                                        src="{{ asset($memory->image_url) }}"
                                        class="memory-image"
                                        alt="{{ $memory->title }}"
                                    >
                                </div>
                            @endif

                            <h3 class="memory-title line-clamp-1">
                                {{ $memory->title }}
                            </h3>

                            <p class="text-sm line-clamp-4 whitespace-pre-line mt-2">
                                {{ strip_tags($memory->content) }}
                            </p>
                        </div>

                        <div class="mt-auto pt-5 flex items-center justify-between border-t border-[#2a2118]/5">
                            <span class="text-xs text-[#8b7a68] truncate max-w-[140px]">
                                {{ Str::limit($memory->location ?? 'Tanpa lokasi', 18) }}
                            </span>

                            <span class="text-xs font-semibold text-[#8b5e3c] bg-white/45 px-3 py-1 rounded-full">
                                Baca
                            </span>
                        </div>

                    </a>
                </div>
            @endforeach

        @else
            <div class="col-span-full">
                <div class="bg-white/75 border border-[#eadfce] rounded-[2rem] px-8 py-16 text-center shadow-[0_18px_50px_rgba(69,26,3,0.06)]">
                    <p class="text-xs uppercase tracking-[0.22em] text-[#9c8a78] font-semibold mb-3">
                        Board Kosong
                    </p>

                    <h3 class="text-2xl font-bold text-[#2a2118]">
                        Belum ada kenangan
                    </h3>

                    <p class="text-sm text-[#8b7a68] mt-3 max-w-md mx-auto leading-relaxed">
                        Mulai simpan cerita pertama kamu agar papan ini tidak kosong.
                    </p>

                    <a
                        href="{{ route('board.create') }}"
                        class="mt-6 inline-flex bg-[#8b5e3c] hover:bg-[#744b2c] text-white text-sm font-semibold px-6 py-3 rounded-full transition"
                    >
                        Tambah Kenangan
                    </a>
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
