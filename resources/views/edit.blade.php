@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-2xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Todo</h1>
        <a href="{{ route('dooz-todo.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
    </div>

    <form action="{{ route('dooz-todo.update', $todo->id) }}" method="POST" class="bg-white shadow rounded-lg p-6">
        @csrf @method('PUT')
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
            <input type="text" name="title" id="title" value="{{ old('title', $todo->title) }}" required
                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-dooz-500 focus:border-dooz-500 @error('title') border-red-500 @enderror">
            @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" id="description" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-dooz-500 focus:border-dooz-500">{{ old('description', $todo->description) }}</textarea>
        </div>
        <div class="mb-4">
            <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
            <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $todo->due_date?->format('Y-m-d')) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-dooz-500 focus:border-dooz-500">
        </div>
        <div class="mb-6">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" id="status" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-dooz-500 focus:border-dooz-500">
                <option value="pending" {{ $todo->status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="completed" {{ $todo->status === 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-dooz-600 text-white text-sm font-medium rounded-md hover:bg-dooz-700">Update Todo</button>
    </form>
</div>
@endsection
