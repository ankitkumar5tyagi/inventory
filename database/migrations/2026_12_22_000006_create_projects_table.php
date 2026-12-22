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
            $table->string('project_number', 64)->unique();
            $table->foreignId('customer_id')->constrained('parties')->restrictOnDelete();
            $table->foreignId('bom_id')->constrained('boms')->restrictOnDelete();
            $table->foreignId('project_group_id')->constrained('project_groups')->restrictOnDelete();
            $table->decimal('order_qty', 12, 2);
            $table->date('start_date')->nullable();
            $table->date('closed_date')->nullable();
            $table->string('status', 32)->default('Not Started');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
