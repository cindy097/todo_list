<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TodoList extends Model
{
    use HasFactory;

    protected $table = 'todo_lists';

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'position',
    ];

    // Relasi: satu list dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: satu list punya banyak task
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
