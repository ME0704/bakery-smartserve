<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::create('birth_day_offers' , function (Blueprint $table) {
                $table->id();
                $table->integer('customer_id');
                $table->date('birth_day');
                $table->integer('used')->default(0);
                $table->timestamps();
            });
        }

        public function down() : void
        {
            Schema::dropIfExists('birth_day_offers');
        }
    };
