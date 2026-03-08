<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request)
    {
        $task = Task::create([
            'title' => $request->title,
            'column_id' => $request->column_id ?? 'backlog',
            'tag' => $request->tag ?? 'Tâche',
            'tag_color' => $request->tag_color ?? '#e8f2fb',
            'tag_text' => $request->tag_text ?? '#0a6fc2',
            'due' => $request->due ?? '—',
            'priority' => $request->priority ?? 'medium',
            'assignees' => $request->assignees ?? ['ML'],
        ]);

        return response()->json($task);
    }

    public function update(Request $request, Task $task)
    {
        $task->update($request->only([
            'title', 'column_id', 'tag', 'tag_color', 'tag_text', 'due', 'priority', 'assignees'
        ]));

        return response()->json($task);
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(['success' => true]);
    }
}
