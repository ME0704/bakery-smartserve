<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::table( 'branches' , function (Blueprint $table) {
                $table->string( 'phone2' )->nullable()->after( 'phone' );
                $table->integer( 'is_default' )->default( 0 )->after( 'name' );
            } );
        }

        public function down() : void
        {
            Schema::table( 'branches' , function (Blueprint $table) {
                $table->dropColumn( 'phone2' );
                $table->dropColumn( 'is_default' );
            } );
        }
    };
