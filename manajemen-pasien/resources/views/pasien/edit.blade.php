<x-app-layout>
    <form action="{{ route('pasien.update', $pasien->id) }}" method="POST" class="bg-white shadow rounded p-6">
        @csrf
        @method('PUT')

        {{-- Nama --}}

        <input type="text" name="nama" value="{{ old('nama', $pasien->nama) }}">

        {{-- Tanggal Lahir --}}
        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}">

        {{-- Alamat --}}
        <input type="text" name="alamat" value="{{ old('alamat', $pasien->alamat) }}">

        {{-- No. Telepon --}}
        <input type="text" name="no_telp" value="{{ old('no_telp', $pasien->no_telp) }}">

        {{-- Jenis Kelamin --}}
        <select name="jenis_kelamin">
            <option value="">Pilih Jenis Kelamin</option>
            <option value="Laki-laki"
                {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                Laki-laki
            </option>
            <option value="Perempuan"
                {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                Perempuan
            </option>
        </select>

        {{-- Dokter --}}
        <select name="dokter_id">
            <option value="">Pilih Dokter</option>
            @foreach ($dokter as $d)
                <option value="{{ $d->id }}"
                    {{ old('dokter_id', $pasien->dokter_id) == $d->id ? 'selected' : '' }}>
                    {{ $d->nama }} ({{ $d->spesialisasi }})
                </option>
            @endforeach
        </select>

        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded w-full">
            Simpan
        </button>
    </form>

</x-app-layout>
