<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::create('royalty_referals' , function (Blueprint $table) {
                $table->id();
                $table->string('customer_id');
                $table->string('referral_id');
                $table->unsignedInteger('used')->default(0);
                $table->timestamps();
            });
        }

        public function down() : void
        {
            Schema::dropIfExists('royalty_referals');
        }
    };
