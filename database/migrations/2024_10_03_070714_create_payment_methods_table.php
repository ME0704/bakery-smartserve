<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::create('payment_methods' , function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('merchant_code')->nullable();
                $table->timestamps();
            });
            DB::table('payment_methods')->insert(
                [ 'name' => 'Points' , 'merchant_code' => '' ] ,
            );
        }

        public function down() : void
        {
            Schema::dropIfExists('payment_methods');
        }
    };
