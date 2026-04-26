<x-app-layout>
    <div class="py-6 px-8">

        {{-- Tombol tambah --}}
        <div class="flex justify-between mb-4">
            <h1 class="text-2xl font-bold">Daftar Dokter</h1>
            <a href="{{ route('dokter.create') }}"
               class="bg-blue-500 text-white px-4 py-2 rounded">
                + Tambah Dokter
            </a>
        </div>

        {{-- Notifikasi sukses --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabel --}}
        <table class="w-full border-collapse bg-white shadow rounded">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">No</th>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Spesialisasi</th>
                    <th class="p-3 text-left">No. Telp</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokter as $index => $d)
                <tr class="border-t">
                    <td class="p-3">{{ $index + 1 }}</td>
                    <td class="p-3">{{ $d->nama }}</td>
                    <td class="p-3">{{ $d->spesialisasi }}</td>
                    <td class="p-3">{{ $d->no_telp }}</td>
                    <td class="p-3">{{ $d->email }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('dokter.edit', $d->id) }}"
                           class="bg-yellow-400 text-white px-3 py-1 rounded">
                            Edit
                        </a>
                        <form action="{{ route('dokter.destroy', $d->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus dokter ini?')">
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
                    <td colspan="6" class="p-3 text-center text-gray-400">
                        Belum ada data dokter
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
