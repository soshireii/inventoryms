<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('product.index') }}" method="get">
                        <input type="text" name="search" class="px-2 w-full rounded-md mb-4 text-xs" placeholder="Search for product...">
                        <button type="submit" class="px-4 py-1 bg-blue-500 text-white hover:bg-blue-300 rounded-md mb-4">Search</button>
                    </form>
                    <a href="{{ route('product.create') }}" class="px-4 py-1 bg-green-500 text-white hover:bg-green-300 rounded-md">Add product</a>
                    <table class="border-none mt-4 w-full">
                        <thead class="text-center bg-gray-200">
                            <tr>
                                <th class="px-6 px-4 text-xs text-gray-600">Product Name</th>
                                <th class="px-6 px-4 text-xs text-gray-600">Category</th>
                                <th class="px-6 px-4 text-xs text-gray-600">Supplier Name</th>
                                <th class="px-6 px-4 text-xs text-gray-600">Stock</th>
                                <th class="px-6 px-4 text-xs text-gray-600">Price</th>
                                <td class="px-6 px-4 text-xs text-gray-600">Actions</td>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @forelse ($products as $product)
                            <tr>
                                <td class="px-6 px-4 text-xs text-gray-600">{{$product->product_name}}</td>
                                <td class="px-6 px-4 text-xs text-gray-600">{{$product->category}}</td>
                                <td class="px-6 px-4 text-xs text-gray-600">{{$product->supplier->fname}} {{$product->supplier->lname}}</td>
                                <td class="px-6 px-4 text-xs text-gray-600">{{$product->stock}}</td>
                                <td class="px-6 px-4 text-xs text-gray-600">{{$product->price}}</td>
                                <td>
                                    <a href="{{ route('product.edit', $product->id) }}" class="text-xs px-4 py-1.5 bg-green-500 text-white hover:bg-green-300 rounded-md">Edit</a>
                                    <form action="{{ route('product.delete', $product->id) }}" method="post" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs px-4 py-1 bg-red-500 text-white hover:bg-red-300 rounded-md" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-center text-gray-600 text-xs" colspan="6">No product found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>