<x-app-layout>
    <form action="{{ route('dokter.update', $dokter->id) }}" method="POST" class="bg-white shadow rounded p-6">
        @csrf
        @method('PUT')

        {{-- Nama --}}
        <input type="text" name="nama" value="{{ old('nama', $dokter->nama) }}">

        {{-- Spesialisasi --}}
        <input type="text" name="spesialisasi" value="{{ old('spesialisasi', $dokter->spesialisasi) }}">

        {{-- No. Telepon --}}
        <input type="text" name="no_telp" value="{{ old('no_telp', $dokter->no_telp) }}">

        {{-- Email --}}
        <input type="email" name="email" value="{{ old('email', $dokter->email) }}">

        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded w-full">
            Simpan
        </button>
    </form>

</x-app-layout>
