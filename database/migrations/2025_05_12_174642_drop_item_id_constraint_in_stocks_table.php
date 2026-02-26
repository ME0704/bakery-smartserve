<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
//            $table->dropForeign(['item_id']);
            $foreignKeyExists = collect(DB::select("
        SELECT CONSTRAINT_NAME
        FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
        WHERE TABLE_SCHEMA = ?
          AND TABLE_NAME = 'stocks'
          AND COLUMN_NAME = 'item_id'
          AND REFERENCED_TABLE_NAME IS NOT NULL
    ", [DB::getDatabaseName()]))->isNotEmpty();

            if ($foreignKeyExists) {
                $table->dropForeign(['item_id']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->foreign('item_id')->references('id')->on('items');
        });
    }
};
