<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-center">
                    <h1 class="text-6xl font-bold text-red-500">403</h1>
                    <p class="text-xl mt-4">Akses Ditolak!</p>
                    <p class="text-gray-500 mt-2">Kamu tidak memiliki izin untuk mengakses halaman ini.</p>
                    <a href="{{ url('/dashboard') }}" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded">
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>