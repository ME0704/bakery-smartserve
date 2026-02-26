<?php

    namespace App\Console\Commands;

    use App\Models\Business;
    use App\Models\Subscription;
    use App\Models\Supplier;
    use Dipokhalder\EnvEditor\EnvEditor;
    use Illuminate\Console\Command;
    use Illuminate\Support\Facades\Schema;
    use Smartisan\Settings\Facades\Settings;

    class MenuPermissionSeed extends Command
    {
        protected $signature   = 'mp:seed';
        protected $description = 'Command description';

        public function handle() : void
        {
            $env_editor = new EnvEditor;
            if ( ! ( Schema::hasTable( 'menus' ) ) ) {
                $this->call( 'db:seed' );
            }
            $data                  = [];
            $data[ 'DEV' ]         = 'false';
            $data[ 'APP_ENV' ]     = 'production';
            $data[ 'MIX_APP_URL' ] = config( 'app.url' );
            $data[ 'CHROME_PATH' ] = '/usr/bin/google-chrome';
            $env_editor->addData( $data );
//            $this->call('table:truncate' , [ 'table' => 'menus' ]);
//            $this->call('db:seed' , [ '--class' => 'MenuTableSeeder' ]);
//            $this->call('table:truncate' , [ 'table' => 'permissions' ]);
//            $this->call('db:seed' , [ '--class' => 'PermissionTableSeeder' ]);
//            $permission = DB::table('permissions')->where('name' , 'settings')->first();
            $supplier = Supplier::first();
            Subscription::where( 'project_id' , config( 'app.project_id' ) )->update( [ 'business_id' => config( 'app.business_id' ) ] );
            $business = Business::firstOrCreate(
                [ 'project_id' => config( 'app.project_id' ) ] ,
                [
                    'business_id'   => config( 'app.business_id' ) ,
                    'business_name' => Settings::group( 'company' )->get( 'company_name' )
                ] );
            $business->update( [ 'phone_number' => phoneNumber() ] );
            if ( ! $supplier ) {
                Supplier::create( [
                    'company'      => 'Company' ,
                    'name'         => 'Supplier' ,
                    'country_code' => '+256' ,
                    'phone'        => '701234567'
                ] );
            }
//            if ( $permission ) {
//                if ( ! DB::table('role_has_permissions')->where('permission_id' , $permission->id)
//                         ->where('role_id' , 1)
//                         ->exists() ) {
//                    DB::table('role_has_permissions')->insert([
//                        'permission_id' => $permission->id ,
//                        'role_id'       => 1
//                    ]);
//                }
//            }
//            $adminRole = Role::find(EnumRole::ADMIN);
//            $adminRole?->givePermissionTo(Permission::all());
        }
    }
