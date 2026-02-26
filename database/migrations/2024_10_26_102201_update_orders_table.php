<?php

    use App\Models\Order;
    use App\Models\User;
    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        public function up() : void
        {
            Schema::table('orders' , function (Blueprint $table) {
                $table->string('user_type')->nullable()->after('user_id');
            });
            Order::where('user_type' , '=' , null)->update([ 'user_type' => User::class ]);
        }

        public function down() : void
        {
            Schema::table('orders' , function (Blueprint $table) {
                $table->dropColumn('user_type');
            });
        }
    };
