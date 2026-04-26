<x-app-layout>
    <div class="py-6 px-8 max-w-2xl mx-auto">

        <div class="flex justify-between mb-6">
            <h1 class="text-2xl font-bold">Tambah Dokter</h1>
            <a href="{{ route('dokter.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded">
                Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dokter.store') }}" method="POST"
              class="bg-white shadow rounded p-6">
            @csrf

            <div class="mb-4">
                <label class="block font-medium mb-1">Nama</label>
                <input type="text" name="nama"
                       value="{{ old('nama') }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Spesialisasi</label>
                <input type="text" name="spesialisasi"
                       value="{{ old('spesialisasi') }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">No. Telepon</label>
                <input type="text" name="no_telp"
                       value="{{ old('no_telp') }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Email</label>
                <input type="email" name="email"
                       value="{{ old('email') }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <button type="submit"
                    class="bg-blue-500 text-white px-6 py-2 rounded w-full">
                Simpan
            </button>

        </form>
    </div>
</x-app-layout>
