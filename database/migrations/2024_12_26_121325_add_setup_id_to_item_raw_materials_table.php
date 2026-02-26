<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('item_raw_materials', function (Blueprint $table) {
            $table->unsignedBigInteger('setup_id')->nullable();
            $table->foreign('setup_id')->references('id')->on('production_setups')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('item_raw_materials', function (Blueprint $table) {
            $table->dropForeign([ 'setup_id' ]);
            $table->dropColumn('setup_id');
        });
    }
};
