<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Kategori: {{ $category->name }}
            </h2>
            <p class="text-sm text-gray-500">Perbarui nama kategori atau aturan pengiriman khusus.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.categories._form', ['submitLabel' => 'Simpan Perubahan'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
