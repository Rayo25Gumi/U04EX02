<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Categoria;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('user_id', Auth::id())->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $categories = Categoria::orderBy('name')->get();
        return view('tasks.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:150',
            'categoria_id' => 'nullable|exists:categorias,id',
        ]);

        Task::create([
            'name' => $request->name,
            'comment' => $request->comment,
            'categoria_id' => $request->categoria_id,
            'user_id' => Auth::id()
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tasca creada correctament');
    }
    public function edit(Task $task)
    {
        $this->checkOwner($task);
        $categories = Categoria::orderBy('name')->get();
        return view('tasks.edit', compact('task', 'categories'));
    }

    public function update(Request $request, Task $task)
    {
        $this->checkOwner($task);

        $request->validate([
            'name' => 'required|max:150',
            'categoria_id' => 'nullable|exists:categorias,id',
        ]);

        $task->update($request->only('name', 'comment', 'categoria_id'));

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tasca actualitzada');
    }

    public function destroy(Task $task)
    {
        $this->checkOwner($task);
        $task->delete();
        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tasca eliminada');
    }

    private function checkOwner(Task $task)
    {
        if ($task->user_id != Auth::id()) {
            abort(403);
        }
    }
}
