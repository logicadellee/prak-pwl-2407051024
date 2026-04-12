<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                User Management
            </h2>
            <a href="{{ route('user-management.create') }}" 
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah User
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Search & Filter --}}
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <form method="GET" action="{{ route('user-management.index') }}" class="flex gap-4 items-end">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                        <input type="text" name="search" 
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300" 
                            placeholder="Cari nama atau NPM..." 
                            value="{{ request('search') }}">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Filter Kelas</label>
                        <select name="kelas_filter" class="w-full border border-gray-300 rounded px-3 py-2">
                            <option value="">Semua Kelas</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ request('kelas_filter') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Filter
                        </button>
                        @if(request('search') || request('kelas_filter'))
                            <a href="{{ route('user-management.index') }}" 
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel --}}
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">UUID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">NPM</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">Kelas</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-white uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($users as $i => $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $users->firstItem() + $i }}</td>
                            <td class="px-6 py-4 text-xs text-gray-400 font-mono">
                                {{ Str::limit($user->id, 18) }}
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $user->npm }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">
                                    {{ $user->nama_kelas }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button type="button"
                                    onclick="document.getElementById('editModal{{ $user->id }}').classList.remove('hidden')"
                                    class="bg-blue-500 hover:bg-blue-700 text-white text-xs font-bold py-1 px-3 rounded mr-1">
                                    Edit
                                </button>
                                <form action="{{ route('user-management.destroy', $user->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Yakin ingin hapus {{ $user->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-red-500 hover:bg-red-700 text-white text-xs font-bold py-1 px-3 rounded">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                                Tidak ada data ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="px-6 py-4 bg-white border-t flex justify-between items-center">
                    <small class="text-gray-500">
                        Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} 
                        dari {{ $users->total() }} data
                    </small>
                    {{ $users->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Edit --}}
    @foreach($users as $user)
    <div id="editModal{{ $user->id }}" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
            <div class="flex justify-between items-center p-6 border-b">
                <h3 class="text-lg font-bold text-gray-900">Edit User</h3>
                <button onclick="document.getElementById('editModal{{ $user->id }}').classList.add('hidden')"
                        class="text-gray-400 hover:text-gray-600 text-2xl font-bold">
                    &times;
                </button>
            </div>
            <div class="p-6">
                <form action="{{ route('user-management.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                        <input type="text" class="w-full border border-gray-300 rounded px-3 py-2" 
                            name="name" value="{{ $user->name }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">NPM</label>
                        <input type="text" class="w-full border border-gray-300 rounded px-3 py-2" 
                            name="npm" value="{{ $user->npm }}" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                        <select class="w-full border border-gray-300 rounded px-3 py-2" name="kelas_id">
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ $k->id == $user->kelas_id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" 
                                onclick="document.getElementById('editModal{{ $user->id }}').classList.add('hidden')"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Batal
                        </button>
                        <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

</x-app-layout>