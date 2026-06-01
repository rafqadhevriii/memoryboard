@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">

    @if(session('success'))
        <div class="mb-8 px-5 py-4 bg-[#f8f1e7] border border-[#e7d8c6] rounded-2xl">
            <p class="text-[#6b4f3a] text-sm font-medium">
                {{ session('success') }}
            </p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-[320px_1fr] gap-8">

        <div class="bg-white border border-[#eadfce] rounded-[32px] p-7 shadow-[0_12px_40px_rgba(69,26,3,0.06)] h-fit">

            <h2 class="text-2xl font-bold text-[#2a2118] mb-6">
                Tambah Kategori
            </h2>

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-medium text-[#6b4f3a] mb-2">
                        Nama Kategori
                    </label>

                    <input
                        type="text"
                        name="name"
                        required
                        placeholder="Contoh: Liburan, Keluarga, Sahabat"
                        class="w-full bg-[#fcfaf7] border border-[#e8dccd] text-[#3f2c1d] rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-[#8b5e3c]"
                    >

                    @error('name')
                        <span class="text-red-500 text-xs mt-2 block">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#8b5e3c] hover:bg-[#744b2c] text-white font-medium py-3.5 rounded-full transition"
                >
                    Simpan Kategori
                </button>

            </form>

        </div>

        <div class="bg-white border border-[#eadfce] rounded-[32px] p-7 shadow-[0_12px_40px_rgba(69,26,3,0.06)]">

            <h2 class="text-2xl font-bold text-[#2a2118] mb-6">
                Daftar Kategori
            </h2>

            @if(isset($categories) && count($categories) > 0)

                <div class="space-y-3">

                    @foreach($categories as $category)

                        <div class="border border-[#f0e7db] rounded-2xl p-4">

                            <div
                                id="view-row-{{ $category->id }}"
                                class="flex items-center justify-between gap-6"
                            >

                                <div class="flex items-center gap-3">

                                    <span class="w-3 h-3 rounded-full bg-[#b08968]"></span>

                                    <span class="font-semibold text-[#3f2c1d] text-base">
                                        {{ $category->name }}
                                    </span>

                                </div>

                                <div class="flex items-center gap-2">

                                    <button
                                        type="button"
                                        onclick="toggleEdit('{{ $category->id }}')"
                                        class="px-4 py-2 rounded-full bg-[#f8f1e7] text-[#8b5e3c] text-sm font-medium hover:bg-[#eadfce] transition"
                                    >
                                        Edit
                                    </button>

                                    <form
                                        action="{{ route('categories.destroy', $category->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="px-4 py-2 rounded-full bg-[#f4e7e1] text-[#9a4a3f] text-sm font-medium hover:bg-[#ead4cb] transition"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </div>

                            <div
                                id="edit-row-{{ $category->id }}"
                                class="hidden mt-4 pt-4 border-t border-[#f0e7db]"
                            >

                                <form
                                    action="{{ route('categories.update', $category->id) }}"
                                    method="POST"
                                    class="flex flex-col md:flex-row gap-3"
                                >
                                    @csrf
                                    @method('PUT')

                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ $category->name }}"
                                        required
                                        class="flex-1 bg-[#fcfaf7] border border-[#e8dccd] text-[#3f2c1d] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#8b5e3c]"
                                    >

                                    <button
                                        type="submit"
                                        class="bg-[#8b5e3c] hover:bg-[#744b2c] text-white px-5 py-3 rounded-xl text-sm"
                                    >
                                        Simpan
                                    </button>

                                    <button
                                        type="button"
                                        onclick="toggleEdit('{{ $category->id }}')"
                                        class="bg-[#efe6db] hover:bg-[#e7dbcb] text-[#6b4f3a] px-5 py-3 rounded-xl text-sm"
                                    >
                                        Batal
                                    </button>

                                </form>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="text-center py-16">

                    <p class="text-[#9c8a78]">
                        Belum ada kategori yang dibuat.
                    </p>

                </div>

            @endif

        </div>

    </div>

</div>

<script>
function toggleEdit(id) {

    const viewRow = document.getElementById('view-row-' + id);
    const editRow = document.getElementById('edit-row-' + id);

    if (editRow.classList.contains('hidden')) {

        editRow.classList.remove('hidden');
        viewRow.classList.add('opacity-50');

    } else {

        editRow.classList.add('hidden');
        viewRow.classList.remove('opacity-50');

    }
}
</script>
@endsection
