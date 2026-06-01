<header class="hero-navbar">

    <div class="hero-top">

        <div class="hero-content">
            <h1 class="hero-title">
                Digital Memory Board
            </h1>

            <p class="hero-subtitle">
                Simpan cerita, foto, dan kenangan berharga dalam satu tempat.
            </p>
        </div>

        @auth
            <div class="profile-wrapper">

                <button
                    type="button"
                    id="profileBtn"
                    class="profile-trigger"
                    onclick="toggleProfileMenu()"
                >
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </button>

                <div id="profileDropdown" class="profile-dropdown hidden">

                    <div class="profile-header">

                        <div class="profile-avatar-large">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div class="profile-text">
                            <div class="profile-name">
                                {{ auth()->user()->name }}
                            </div>

                            <div class="profile-email">
                                {{ auth()->user()->email }}
                            </div>
                        </div>

                    </div>

                    <div class="profile-menu">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit">
                                Logout
                            </button>
                        </form>
                    </div>

                </div>

            </div>
        @endauth

    </div>

    <form action="{{ route('board.index') }}" method="GET" class="hero-search">

        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif

        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif

        @if(request('date'))
            <input type="hidden" name="date" value="{{ request('date') }}">
        @endif

        <span class="search-icon">
            🔍
        </span>

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari memory..."
            class="search-input"
        >

    </form>

    <div class="nav-filter-row">

        <nav class="board-nav">

            <a
                href="{{ route('board.index') }}"
                class="{{ request()->routeIs('board.index') ? 'active' : '' }}"
            >
                Board
            </a>

            <a
                href="{{ route('categories.index') }}"
                class="{{ request()->routeIs('categories.*') ? 'active' : '' }}"
            >
                Kategori
            </a>

        </nav>

        @if(request()->routeIs('board.index'))
            <form
                action="{{ route('board.index') }}"
                method="GET"
                class="filter-inline"
            >

                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <div class="filter-pill">
                    <span>Kategori</span>

                    <select name="category" onchange="this.form.submit()">
                        <option value="ALL" {{ request('category') == 'ALL' ? 'selected' : '' }}>
                            Semua
                        </option>

                        @foreach($categories ?? [] as $cat)
                            <option
                                value="{{ $cat }}"
                                {{ request('category') == $cat ? 'selected' : '' }}
                            >
                                {{ ucfirst(strtolower($cat)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-pill">
                    <span>Status</span>

                    <select name="status" onchange="this.form.submit()">
                        <option value="ALL" {{ request('status') == 'ALL' ? 'selected' : '' }}>
                            Semua
                        </option>

                        <option value="PUBLISHED" {{ request('status') == 'PUBLISHED' ? 'selected' : '' }}>
                            Published
                        </option>

                        <option value="DRAFT" {{ request('status') == 'DRAFT' ? 'selected' : '' }}>
                            Draft
                        </option>

                        <option value="ARCHIVED" {{ request('status') == 'ARCHIVED' ? 'selected' : '' }}>
                            Archived
                        </option>
                    </select>
                </div>

                <div class="filter-pill">
                    <span>Urutan</span>

                    <select name="date" onchange="this.form.submit()">
                        <option value="LATEST" {{ request('date') == 'LATEST' ? 'selected' : '' }}>
                            Terbaru
                        </option>

                        <option value="OLDEST" {{ request('date') == 'OLDEST' ? 'selected' : '' }}>
                            Terlama
                        </option>
                    </select>
                </div>

                @if(request('search') || (request('category') && request('category') != 'ALL') || (request('status') && request('status') != 'ALL') || (request('date') && request('date') != 'LATEST'))
                    <a href="{{ route('board.index') }}" class="reset-filter">
                        Reset
                    </a>
                @endif

            </form>
        @endif

    </div>

</header>

<script>
function toggleProfileMenu() {
    const dropdown = document.getElementById('profileDropdown');

    if (dropdown) {
        dropdown.classList.toggle('hidden');
    }
}

window.addEventListener('click', function(e) {
    const dropdown = document.getElementById('profileDropdown');
    const btn = document.getElementById('profileBtn');

    if (dropdown && btn && !btn.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.classList.add('hidden');
    }
});
</script>
