<x-app-layout>
    <div class="py-6 px-8">
        <div class="flex justify-between mb-4">
            <h1 class="text-2xl font-bold">Daftar Pasien</h1>
            <a href="{{ route('pasien.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
                + Tambah Pasien
            </a>
        </div>
        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border-collapse bg-white shadow rounded">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">No</th>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Tanggal Lahir</th>
                    <th class="p-3 text-left">Alamat</th>
                    <th class="p-3 text-left">Nomor Telepon</th>
                    <th class="p-3 text-left">Jenis Kelamin</th>
                    <th class="p-3 text-left">Dokter</th>
                    <th class="p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pasien as $index => $p)
                    <tr class="border-t">
                        <td class="p-3">{{ $index + 1 }}</td>
                        <td class="p-3">{{ $p->nama }}</td>
                        <td class="p-3">{{ $p->tanggal_lahir }}</td>
                        <td class="p-3">{{ $p->alamat }}</td>
                        <td class="p-3">{{ $p->no_telp }}</td>
                        <td class="p-3">{{ $p->jenis_kelamin }}</td>
                        <td class="p-3">
                            {{ $p->dokter->nama ?? 'N/A' }}
                            @if ($p->dokter)
                                <span class="text-gray-400 text-sm">
                                    — {{ $p->dokter->spesialisasi }}
                                </span>
                            @endif
                        </td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('pasien.edit', $p->id) }}"
                                class="bg-yellow-400 text-white px-3 py-1 rounded">
                                Edit
                            </a>
                            <form action="{{ route('pasien.destroy', $p->id) }}" method="POST"
                                onsubmit="return confirm('Yakin hapus pasien ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-500 text-white px-3 py-1 rounded">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-3 text-center text-gray-400">
                            Belum ada data pasien
                        </td>
                    </tr>
                @endforelse
            </tbody>
    </div>
</x-app-layout>
