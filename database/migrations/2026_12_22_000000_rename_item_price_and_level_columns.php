<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->renameColumn('opening_price', 'purchase_price');
            $table->renameColumn('reorder_level', 'minimum_level');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->renameColumn('purchase_price', 'opening_price');
            $table->renameColumn('minimum_level', 'reorder_level');
        });
    }
};
