<?php

namespace App\Http\Controllers;

use App\Models\TodoList;
use Illuminate\Http\Request;

class TodoListController extends Controller
{
    /**
     * Menampilkan semua list milik user yang sedang login.
     */
    public function index()
    {
         $lists = TodoList::where('user_id', auth()->id())
        ->orderBy('position')
        ->get();

        return view('todolists.index', compact('lists'));
    }


    /**
     * Menyimpan list baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:100',
            'description' => 'nullable|max:500'
        ]);

        TodoList::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'active',
            'position' => TodoList::where('user_id', auth()->id())->count(),
        ]);

        return redirect()->back()->with('success', 'List berhasil dibuat!');
    }

    /**
     * Mengupdate judul/description/status list.
     */

public function update(Request $request, TodoList $todolist)
{
    $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
        'status' => 'required|in:active,archived',
    ]);

    $todolist->update([
        'title'       => $validated['title'],
        'description' => $validated['description'] ?? null,
        'status' => $validated['status'],
    ]);

    return redirect()->route('todolists.index')
        ->with('success', 'List updated successfully!');
}

    /**
     * Menghapus list (beserta tasks karena cascade delete).
     */
public function destroy(TodoList $todolist)
{
    if ($todolist->user_id !== auth()->id()) {
        abort(403);
    }

    $todolist->delete();

    return redirect()->route('todolists.index')
        ->with('success', 'List berhasil dihapus!');
}

}
