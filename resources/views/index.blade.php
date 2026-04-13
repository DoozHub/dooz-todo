@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">My Todos</h1>
        <a href="{{ route('dooz-todo.create') }}" class="inline-flex items-center px-4 py-2 bg-dooz-600 text-white text-sm font-medium rounded-md hover:bg-dooz-700">
            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            New Todo
        </a>
    </div>

    <div class="flex gap-4 mb-6">
        <a href="{{ route('dooz-todo.index') }}" class="px-3 py-1 text-sm rounded-full {{ request('status') ? 'bg-gray-100 text-gray-600' : 'bg-dooz-600 text-white' }}">All</a>
        <a href="{{ route('dooz-todo.index', ['status' => 'pending']) }}" class="px-3 py-1 text-sm rounded-full {{ request('status') === 'pending' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-600' }}">Pending ({{ $pendingCount }})</a>
        <a href="{{ route('dooz-todo.index', ['status' => 'completed']) }}" class="px-3 py-1 text-sm rounded-full {{ request('status') === 'completed' ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-600' }}">Completed ({{ $completedCount }})</a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-50 text-green-700 rounded-md text-sm">{{ session('success') }}</div>
    @endif

    @if($todos->count() > 0)
        <div class="bg-white shadow overflow-hidden rounded-lg">
            <ul class="divide-y divide-gray-200">
                @foreach($todos as $todo)
                    <li class="flex items-center justify-between px-6 py-4 hover:bg-gray-50">
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <form action="{{ route('dooz-todo.toggle', $todo->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="flex-shrink-0 h-5 w-5 rounded-full border-2 {{ $todo->status === 'completed' ? 'bg-green-500 border-green-500' : 'border-gray-300 hover:border-dooz-500' }}"></button>
                            </form>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 {{ $todo->status === 'completed' ? 'line-through text-gray-400' : '' }}">{{ $todo->title }}</p>
                                @if($todo->due_date)
                                    <p class="text-xs text-gray-500">Due: {{ $todo->due_date->format('M d, Y') }}</p>
                                @endif
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $todo->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($todo->status) }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2 ml-4">
                            <a href="{{ route('dooz-todo.edit', $todo->id) }}" class="text-gray-400 hover:text-gray-600 text-sm">Edit</a>
                            <form action="{{ route('dooz-todo.destroy', $todo->id) }}" method="POST" onsubmit="return confirm('Delete this todo?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 text-sm">Delete</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-4">{{ $todos->links() }}</div>
    @else
        <div class="text-center py-12 bg-white rounded-lg shadow">
            <p class="text-gray-500">No todos yet. Create your first one!</p>
        </div>
    @endif
</div>
@endsection
