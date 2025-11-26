<?php

namespace App\Http\Controllers;

use App\Models\TodoList;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Mengecek apakah user pemilik list.
     */
    private function authorizeList(TodoList $todolist)
    {
        if ($todolist->user_id !== auth()->id()) {
            abort(403, 'Unauthorized.');
        }
    }

    /**
     * Mengecek apakah task benar milik list.
     */
    private function authorizeTask(TodoList $todolist, Task $task)
    {
        $this->authorizeList($todolist);

        if ($task->todo_list_id !== $todolist->id) {
            abort(403, 'Task does not belong to this list.');
        }
    }

    /**
     * Menampilkan semua task dalam list.
     */
    public function index(TodoList $todolist)
    {
        $this->authorizeList($todolist);

        $tasks = $todolist->tasks()
            ->orderBy('status')
            ->orderBy('position')
            ->get();

        return view('tasks.index', compact('tasks', 'todolist'));
    }

    /**
     * Menyimpan task baru.
     */
    public function store(Request $request, TodoList $todolist)
    {
        $this->authorizeList($todolist);

        $data = $request->validate([
            'title'       => 'required|min:3|max:100',
            'description' => 'nullable|max:500',
            'priority'    => 'required|in:low,medium,high',
            'deadline'    => 'nullable|date',
        ]);

        $data['todo_list_id'] = $todolist->id;
        $data['status'] = 'todo';
        $data['position'] = $todolist->tasks()->count();

        Task::create($data);

        return back()->with('success', 'Tugas berhasil dibuat!');
    }

    /**
     * Mengupdate task.
     */
    public function update(Request $request, TodoList $todolist, Task $task)
    {
        $this->authorizeTask($todolist, $task);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status'      => 'required|in:todo,in_progress,done',
            'priority'    => 'required|in:low,medium,high',
            'deadline'    => 'nullable|date',
        ]);

        $task->update($data);

        return redirect()->route('todolists.tasks.index', $todolist->id)
            ->with('success', 'Tugas berhasil diperbarui!');
    }

    /**
     * Reorder satu task (perpindahan kolom/status + posisi).
     */
    public function reorder(Request $request, TodoList $todolist, Task $task)
    {
        $this->authorizeTask($todolist, $task);

        $data = $request->validate([
            'status'   => 'required|in:todo,in_progress,done',
            'position' => 'required|integer|min:0',
        ]);

        $task->update($data);

        return response()->json(['success' => true]);
    }

    /**
     * Reorder massal drag & drop (semua task dalam kolom).
     */
    public function reorderStatus(Request $request, TodoList $todolist)
    {
        $this->authorizeList($todolist);

        $request->validate([
            'order' => 'required|array',
            'order.*.id'       => 'required|exists:tasks,id',
            'order.*.status'   => 'required|in:todo,in_progress,done',
            'order.*.position' => 'required|integer',
        ]);

        foreach ($request->order as $taskData) {
            Task::where('id', $taskData['id'])
                ->where('todo_list_id', $todolist->id)
                ->update([
                    'status'   => $taskData['status'],
                    'position' => $taskData['position'],
                ]);
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Menghapus task.
     */
    public function destroy(TodoList $todolist, Task $task)
    {
        $this->authorizeTask($todolist, $task);

        $task->delete();

        return back()->with('success', 'Tugas berhasil dihapus!');
    }
}
