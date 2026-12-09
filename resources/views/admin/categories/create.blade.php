<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tambah Kategori Baru
            </h2>
            <p class="text-sm text-gray-500">Tambahkan klasifikasi baru untuk katalog produk Exotic Vault.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    @include('admin.categories._form', ['submitLabel' => 'Simpan Kategori'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
