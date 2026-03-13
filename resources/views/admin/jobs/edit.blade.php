@extends('admin.dashboard')

@section('title', 'Edit Job')

@section('content')
<div class="bg-white p-8 rounded-xl shadow max-w-xl mx-auto">

    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Edit Job</h2>

    <form action="{{ route('admin.jobs.update', $job->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div class="mb-4">
            <label for="title" class="block text-gray-700 font-medium mb-1">Job Title</label>
            <input type="text" id="title" name="title" placeholder="Job Title"
                   value="{{ old('title', $job->title) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
            @error('title')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label for="description" class="block text-gray-700 font-medium mb-1">Description</label>
            <textarea id="description" name="description" rows="4"
                      class="w-full border-gray-300 rounded-lg shadow-sm px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $job->description) }}</textarea>
            @error('description')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
        </div>

        <!-- Category -->
        <div class="mb-4">
            <label for="category_id" class="block text-gray-700 font-medium mb-1">Category</label>
            <select id="category_id" name="category_id"
                    class="w-full border-gray-300 rounded-lg shadow-sm px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $job->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
        </div>

        <!-- Location -->
        <div class="mb-4">
            <label for="location" class="block text-gray-700 font-medium mb-1">Location</label>
            <input type="text" id="location" name="location" placeholder="Job Location"
                   value="{{ old('location', $job->location) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
            @error('location')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
        </div>

        <!-- Status -->
        <div class="mb-4">
            <label for="status" class="block text-gray-700 font-medium mb-1">Job Status</label>
            <select id="status" name="status"
                    class="w-full border-gray-300 rounded-lg shadow-sm px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                <option value="active" {{ old('status', $job->status)=='active' ? 'selected' : '' }}>Active</option>
                <option value="expired" {{ old('status', $job->status)=='expired' ? 'selected' : '' }}>Expired</option>
                <option value="closed" {{ old('status', $job->status)=='closed' ? 'selected' : '' }}>Closed</option>
            </select>
            @error('status')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
        </div>

        <!-- Expiry Date -->
        <div class="mb-6">
            <label for="expires_at" class="block text-gray-700 font-medium mb-1">Expiry Date</label>
            <input type="date" id="expires_at" name="expires_at"
                   value="{{ old('expires_at', $job->expires_at) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
            @error('expires_at')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.jobs.index') }}" class="px-5 py-2 rounded-lg border border-gray-300 hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Update Job
            </button>
        </div>

    </form>
</div>
@endsection
