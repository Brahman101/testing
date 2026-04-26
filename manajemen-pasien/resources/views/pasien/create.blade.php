<x-app-layout>
    <div class="py-6 px-8 max-w-2xl mx-auto">
        <div class="flex justify-between mb-6">
            <h1 class="text-2xl font-bold">Tambah Pasien</h1>
            <a href="{{ route('pasien.index') }}"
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

        <form action="{{ route('pasien.store') }}" method="POST"
              class="bg-white shadow rounded p-6">
            @csrf

            <div class="mb-4">
                <label class="block font-medium mb-1">Nama</label>
                <input type="text" name="nama"
                       value="{{ old('nama') }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir"
                       value="{{ old('tanggal_lahir') }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Alamat</label>
                <input type="text" name="alamat"
                       value="{{ old('alamat') }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Nomor Telepon</label>
                <input type="text" name="no_telp"
                       value="{{ old('no_telp') }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="w-full border rounded px-3 py-2">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Dokter</label>
                <select name="dokter_id" class="w-full border rounded px-3 py-2">
                    <option value="">Pilih Dokter</option>
                    @foreach($dokter as $d)
                        <option value="{{ $d->id }}" {{ old('dokter_id') == $d->id ? 'selected' : '' }}>
                            {{ $d->nama }} ({{ $d->spesialisasi }})
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>
