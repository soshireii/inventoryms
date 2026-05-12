<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('product.index') }}" class="underline text-gray-600">Back</a>
                    <form action="{{ route('product.update', $product->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label>Product Name:</label>
                            <input type="text" name="product_name" class="w-full px-2 rounded-md" required value="{{ $product->product_name }}">
                        </div>
                        <div class="mb-4">
                            <label>Category:</label>
                            <input type="text" name="category" class="w-full px-2 rounded-md" required value="{{ $product->category }}">
                        </div>
                        <div class="mb-4">
                            <label>product:</label>
                            <select name="supplier_id" class="w-full px-2 rounded-md" required>
                                @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ $product->supplier_id == $supplier->id ? 'selected' : ''}}>{{$supplier->fname}} {{$supplier->lname}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label>Stock:</label>
                            <input type="number" name="stock" class="w-full px-2 rounded-md" required value="{{ $product->stock }}">
                        </div>
                        <div class="mb-4">
                            <label>Price:</label>
                            <input type="number" name="price" class="w-full px-2 rounded-md" required value="{{ $product->price }}">
                        </div>
                        <button type="submit" class="px-4 py-1 bg-green-500 text-white hover:bg-green-300 rounded-md">Add</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>