<?php

namespace Dooz\Todo\Http\Controllers;

use App\Http\Controllers\Controller;
use Dooz\Todo\Models\TodoItem;
use Illuminate\Http\Request;

class TodoWebController extends Controller
{
    public function index(Request $request)
    {
        $query = TodoItem::where('user_id', auth()->id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $todos = $query->latest()->paginate(20);
        $pendingCount = TodoItem::where('user_id', auth()->id())->pending()->count();
        $completedCount = TodoItem::where('user_id', auth()->id())->completed()->count();

        return view('dooz-todo::index', compact('todos', 'pendingCount', 'completedCount'));
    }

    public function create()
    {
        return view('dooz-todo::create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        TodoItem::create([
            'tenant_id' => tenant()?->id,
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
        ]);

        return redirect()->route('dooz-todo.index')->with('success', 'Todo created successfully.');
    }

    public function edit($id)
    {
        $todo = TodoItem::where('user_id', auth()->id())->findOrFail($id);

        return view('dooz-todo::edit', compact('todo'));
    }

    public function update(Request $request, $id)
    {
        $todo = TodoItem::where('user_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'status' => 'nullable|in:pending,completed',
        ]);

        if (isset($validated['status']) && $validated['status'] === 'completed' && $todo->status !== 'completed') {
            $validated['completed_at'] = now();
        } elseif (isset($validated['status']) && $validated['status'] === 'pending') {
            $validated['completed_at'] = null;
        }

        $todo->update($validated);

        return redirect()->route('dooz-todo.index')->with('success', 'Todo updated successfully.');
    }

    public function destroy($id)
    {
        $todo = TodoItem::where('user_id', auth()->id())->findOrFail($id);
        $todo->delete();

        return redirect()->route('dooz-todo.index')->with('success', 'Todo deleted successfully.');
    }

    public function toggleComplete($id)
    {
        $todo = TodoItem::where('user_id', auth()->id())->findOrFail($id);

        if ($todo->status === 'completed') {
            $todo->markPending();
        } else {
            $todo->markComplete();
        }

        return redirect()->route('dooz-todo.index')->with('success', 'Todo status updated.');
    }
}
