<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('todo_lists', function (Blueprint $table) {
        $table->id();

        // Relasi ke user
        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        // Kolom utama
        $table->string('title');
        $table->text('description')->nullable();

        // Status list: active / archived
        $table->enum('status', ['active', 'archived'])->default('active');

        // Position untuk drag & drop
        $table->integer('position')->default(0);

        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('todo_lists');
}

};
