<?php

// app/Http/Controllers/TodoController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TodoController extends Controller
{
    public function index()
    {
        // Eski kodundaki SELECT * FROM tasks ORDER BY created_at desc işlemine karşılık gelir.
        $tasks = Task::orderBy('created_at', 'desc')->get();

        // Sonucu Blade görünümüne (view) gönderir.
        return view('todos', compact('tasks'));
    }

    public function store(Request $request)
    {
        // Eski kodundaki INSERT INTO tasks (title) VALUES (?) işlemine karşılık gelir.
        $task = new Task();
        $task->title = $request->title;
        $task->save();

        // Kayıt yapıldıktan sonra anasayfaya yönlendirir.
        return redirect()->route('todos.index');
    }

    public function destroy($id)
    {
        // Eski kodundaki DELETE FROM tasks WHERE id = ? işlemine karşılık gelir.
        $task = Task::find($id);
        if ($task) {
            $task->delete();
        }

        return redirect()->route('todos.index');
    }
}