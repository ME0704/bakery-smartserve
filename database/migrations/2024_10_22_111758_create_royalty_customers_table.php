<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        /**
         * Run the migrations.
         */
        public function up() : void
        {
            Schema::create('royalty_customers' , function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('points')->default(0);
                $table->unsignedBigInteger('visits')->default(0);
                $table->integer('customer_id')->default(0);
                $table->integer('package_id')->default(0);
                $table->date('dob')->nullable();
                $table->string('city')->nullable();
                $table->string('name')->nullable();
                $table->string('status')->nullable();
                $table->string('country')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->string('reward_location')->nullable();
                $table->string('contact_method')->nullable();
                $table->string('info_source')->nullable();
                $table->timestamps();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down() : void
        {
            Schema::dropIfExists('royalty_customers');
        }
    };
