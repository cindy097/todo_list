<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'todo_list_id',
        'title',
        'description',
        'status',
        'priority',
        'deadline',
        'position',
    ];

    // Relasi: task milik satu todolist
    public function todoList()
    {
        return $this->belongsTo(TodoList::class);
    }
}
