<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boms', function (Blueprint $table) {
            $table->string('bom_number', 64)->primary();
            $table->string('fg_name');
            $table->string('fg_model')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('project_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('bom_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->string('bom_number', 64);
            $table->decimal('consumption_per_unit', 12, 4);
            $table->timestamps();
            $table->foreign('bom_number')->references('bom_number')->on('boms')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->string('project_number', 64)->primary();
            $table->foreignId('customer_id')->constrained('parties')->restrictOnDelete();
            $table->string('bom_number', 64);
            $table->foreignId('project_group_id')->constrained('project_groups')->restrictOnDelete();
            $table->decimal('order_qty', 12, 2);
            $table->date('start_date')->nullable();
            $table->date('closed_date')->nullable();
            $table->string('status', 32)->default('Not Started');
            $table->timestamps();
            $table->foreign('bom_number')->references('bom_number')->on('boms')->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
        Schema::dropIfExists('bom_items');
        Schema::dropIfExists('project_groups');
        Schema::dropIfExists('boms');
    }
};
