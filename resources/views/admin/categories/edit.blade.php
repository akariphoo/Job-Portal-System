@extends('admin.dashboard')

@section('title', 'Edit Category')

@section('content')
<div class="bg-white p-8 rounded-xl shadow max-w-md mx-auto">

    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Edit Category</h2>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-medium mb-1">Category Name</label>
            <input type="text" id="name" name="name" placeholder="Enter category name"
                   value="{{ old('name', $category->name) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
            @error('name')
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.categories.index') }}" class="px-5 py-2 rounded-lg border border-gray-300 hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Update Category
            </button>
        </div>
    </form>

</div>
@endsection
