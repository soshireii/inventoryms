<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Suppliers') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('supplier.index') }}" method="get">
                        <input type="text" name="search" class="px-2 w-full rounded-md mb-4 text-xs" placeholder="Search for supplier...">
                        <button type="submit" class="px-4 py-1 bg-blue-500 text-white hover:bg-blue-300 rounded-md mb-4">Search</button>
                    </form>
                    <a href="{{ route('supplier.create') }}" class="px-4 py-1 bg-green-500 text-white hover:bg-green-300 rounded-md">Add Supplier</a>
                    <table class="border-none mt-4 w-full">
                        <thead class="text-center bg-gray-200">
                            <tr>
                                <th class="px-6 px-4 text-xs text-gray-600">Name</th>
                                <th class="px-6 px-4 text-xs text-gray-600">Contact</th>
                                <th class="px-6 px-4 text-xs text-gray-600">Email</th>
                                <td class="px-6 px-4 text-xs text-gray-600">Actions</td>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @forelse ($suppliers as $supplier)
                            <tr>
                                <td class="px-6 px-4 text-xs text-gray-600">{{$supplier->fname}} {{$supplier->lname}}</td>
                                <td class="px-6 px-4 text-xs text-gray-600">{{$supplier->contact}}</td>
                                <td class="px-6 px-4 text-xs text-gray-600">{{$supplier->email}}</td>
                                <td>
                                    <a href="{{ route('supplier.edit', $supplier->id) }}" class="text-xs px-4 py-1.5 bg-green-500 text-white hover:bg-green-300 rounded-md">Edit</a>
                                    <form action="{{ route('supplier.delete', $supplier->id) }}" method="post" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs px-4 py-1 bg-red-500 text-white hover:bg-red-300 rounded-md" onclick="return confirm('Are you sure you want to delete this supplier?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-center text-gray-600 text-xs" colspan="4">No supplier found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>