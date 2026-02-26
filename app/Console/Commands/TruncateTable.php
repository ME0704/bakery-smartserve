<?php

    namespace App\Console\Commands;

    use Illuminate\Console\Command;
    use Illuminate\Support\Facades\DB;

    class TruncateTable extends Command
    {
        protected $signature = 'table:truncate {table}';

        protected $description = 'Command description';

        public function handle()
        {
            $table = $this->argument('table');
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            // Truncate the specified table
            DB::table($table)->truncate();
            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            return 0;
        }
    }
