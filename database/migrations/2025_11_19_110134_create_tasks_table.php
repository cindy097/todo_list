<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();

        // Relasi ke todolist
        $table->foreignId('todo_list_id')->constrained('todo_lists')->onDelete('cascade');

        // Kolom utama
        $table->string('title');
        $table->text('description')->nullable();

        // Status task: todo / in_progress / done
        $table->enum('status', ['todo', 'in_progress', 'done'])->default('todo');

        // Prioritas: low / medium / high
        $table->enum('priority', ['low', 'medium', 'high'])->default('medium');

        // Deadline tugas
        $table->date('deadline')->nullable();

        // Position untuk drag & drop
        $table->integer('position')->default(0);

        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('tasks');
}

};
