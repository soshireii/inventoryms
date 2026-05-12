<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Supplier') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('supplier.index') }}" class="underline text-gray-600">Back</a>
                    <form action="{{ route('supplier.update', $supplier->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label>Firstname:</label>
                            <input type="text" name="fname" class="w-full px-2 rounded-md" required value="{{ $supplier->fname }}">
                        </div>
                        <div class="mb-4">
                            <label>Lastname:</label>
                            <input type="text" name="lname" class="w-full px-2 rounded-md" required value="{{ $supplier->lname }}">
                        </div>
                        <div class="mb-4">
                            <label>Contact:</label>
                            <input type="text" name="contact" class="w-full px-2 rounded-md" required value="{{ $supplier->contact }}">
                        </div>
                        <div class="mb-4">
                            <label>Email:</label>
                            <input type="email" name="email" class="w-full px-2 rounded-md" required value="{{ $supplier->email }}">
                        </div>
                        <button type="submit" class="px-4 py-1 bg-green-500 text-white hover:bg-green-300 rounded-md">Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
