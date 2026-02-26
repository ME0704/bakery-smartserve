<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('royalty_packages', function (Blueprint $table) {
            $table->unsignedInteger('minimum_points')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('royalty_packages', function (Blueprint $table) {
            $table->dropColumn('minimum_points');
        });
    }
};
