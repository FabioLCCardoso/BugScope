<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 80);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->unique(['owner_id', 'name']);
        });
        Schema::create('project_user', function (Blueprint $table) {
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['project_id', 'user_id']);
            $table->index('user_id');
        });
        Schema::create('bugs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reporter_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 140);
            $table->text('description');
            $table->enum('severity', ['critical', 'high', 'medium', 'low']);
            $table->enum('priority', ['high', 'medium', 'low']);
            $table->enum('status', ['open', 'in_progress', 'review', 'resolved'])->default('open');
            $table->timestamps();
            $table->index(['project_id', 'status']);
            $table->index(['project_id', 'created_at']);
            $table->index('assignee_id');
        });
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bug_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->text('content');
            $table->timestamps();
            $table->index(['bug_id', 'created_at']);
        });
        Schema::create('status_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bug_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('previous')->nullable();
            $table->string('current');
            $table->timestamps();
            $table->index(['bug_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_changes');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('bugs');
        Schema::dropIfExists('project_user');
        Schema::dropIfExists('projects');
    }
};
