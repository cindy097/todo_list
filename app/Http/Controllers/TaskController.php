<?php

namespace App\Http\Controllers;

use App\Models\TodoList;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Menampilkan semua task dalam 1 list.
     */
    public function index(Todolist $todolist)
    {
        if ($todolist->user_id !== auth()->id()) {
            abort(403);
        }

        $tasks = $todolist->tasks()->orderBy('position')->get();

        return view('tasks.index', compact('tasks', 'todolist'));
    }

    /**
     * Menyimpan task baru ke dalam sebuah list.
     */
    public function store(Request $request, TodoList $todolist)
    {
        if ($todolist->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|min:3|max:100',
            'description' => 'nullable|max:500',
            'priority' => 'required|in:low,medium,high',
            'deadline' => 'nullable|date'
        ]);

        Task::create([
            'todo_list_id' => $todolist->id,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'deadline' => $request->deadline,
            'status' => 'todo',
            'position' => $todolist->tasks()->count(),
        ]);

        return redirect()->back()->with('success', 'Tugas berhasil dibuat!');
    }

    /**
     * Mengupdate tugas.
     */
public function update(Request $request, TodoList $todolist, Task $task)
{
    $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
        'status'      => 'required|in:todo,in_progress,done',
        'priority'    => 'required|in:low,medium,high',
        'deadline'    => 'nullable|date',
    ]);

    $task->update([
        'title'        => $validated['title'],
        'description'  => $validated['description'] ?? null,
        'status'       => $validated['status'],
        'priority'     => $validated['priority'],
        'deadline'     => $validated['deadline'] ?? null,

        // ❗ PENTING: harus pakai string
        'todo_list_id' => $todolist->id,
    ]);

    return redirect()->route('todolists.tasks.index', $todolist->id)
        ->with('success', 'Task updated successfully');
}

    /**
     * Drag & drop.
     */

    public function reorder(Request $request, TodoList $todolist)
    {
        if ($todolist->user_id !== auth()->id()) {
            abort(403);
        }

        foreach ($request->order as $taskData) {
        Task::where('id', $taskData['id'])
            ->where('todo_list_id', $todolist->id)
            ->update(['position' => $taskData['position']]);
    }

    return response()->json(['status' => 'success']);
    }

    public function reorderStatus(Request $request, TodoList $todolist)
    {
        if ($todolist->user_id !== auth()->id()) {
            abort(403);
        }

        foreach ($request->order as $taskData) {
        Task::where('id', $taskData['id'])
            ->where('todo_list_id', $todolist->id)
            ->update([
                'status' => $taskData['status'],
                'position' => $taskData['position'],]);
        }

    return response()->json(['status' => 'ok']);
    }

    /**
     * Menghapus task dari sebuah list.
     */
    public function destroy(TodoList $todolist, Task $task)
    {
        if ($todolist->user_id !== auth()->id() || $task->todo_list_id !== $todolist->id) {
            abort(403);
        }

        $task->delete();

        return redirect()->back()->with('success', 'Tugas berhasil dihapus!');
    }
}
