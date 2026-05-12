<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Sales') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('sales.index') }}" class="underline text-gray-600">Back</a>
                    <form action="{{ route('sales.update', $sales->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label>Product:</label>
                            <select name="product_id" class="w-full px-2 rounded-md" required>
                                @foreach ($products as $product)
                                <option value="{{ $product->id }}" {{$sales->product_id == $product->id ? 'selected' : ''}}>{{$product->product_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label>Supplier:</label>
                            <select name="supplier_id" class="w-full px-2 rounded-md" required>
                                @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{$sales->supplier_id == $supplier->id ? 'selected' : ''}}>{{$supplier->fname}} {{$supplier->lname}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label>Quantity:</label>
                            <input type="number" name="quantity" class="w-full px-2 rounded-md" required value="{{$sales->quantity}}">
                        </div>
                        <button type="submit" class="px-4 py-1 bg-green-500 text-white hover:bg-green-300 rounded-md">Add</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>