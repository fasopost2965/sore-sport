<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('column_id')->default('backlog'); // backlog, todo, inprogress, review, done
            $table->string('tag')->default('Tâche');
            $table->string('tag_color')->default('#e8f2fb');
            $table->string('tag_text')->default('#0a6fc2');
            $table->string('due')->nullable();
            $table->string('priority')->default('medium'); // low, medium, high, urgent, done
            $table->json('assignees')->nullable(); // JSON array of initials, e.g. ["ML", "KM"]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
