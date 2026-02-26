<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::create('royalty_points_logs' , function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('customer_id');
                $table->unsignedInteger('points');
                $table->unsignedInteger('redeemed_by')->nullable();
                $table->unsignedInteger('earned_by')->nullable();
                $table->string('type');
                $table->timestamps();
            });
        }

        public function down() : void
        {
            Schema::dropIfExists('royalty_points_logs');
        }
    };
