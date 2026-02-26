<?php

    namespace App\Services;


    use App\Http\Requests\CompanyRequest;
    use App\Models\ActivityLog;
    use App\Models\Branch;
    use App\Models\Business;
    use App\Models\User;
    use Dipokhalder\EnvEditor\EnvEditor;
    use Exception;
    use Illuminate\Support\Facades\Artisan;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Log;
    use Smartisan\Settings\Facades\Settings;

    class CompanyService
    {

        public $envService;

        public function __construct()
        {
            $this->envService = new EnvEditor();
        }

        /**
         * @throws Exception
         */
        public function list()
        {
            try {
                return Settings::group( 'company' )->all();
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        /**
         * @throws Exception
         */
        public function update(CompanyRequest $request)
        {
            try {
                Settings::group( 'company' )->set( $request->validated() );
                $this->envService->addData( [ 'APP_NAME' => $request->company_name ] );
                Business::where( [ 'project_id' => config( 'app.project_id' ) ] )
                        ->update( [
                            'business_name' => Settings::group( 'company' )->get( 'company_name' ) ,
                            'phone_number'  => phoneNumber()
                        ] );

                $default_branch = Settings::group( 'site' )->get( 'site_default_branch' );

                Branch::find( $default_branch )->update( [
                    'name'     => Settings::group( 'company' )->get( 'company_name' ) ,
                    'email'    => Settings::group( 'company' )->get( 'company_email' ) ,
                    'phone'    => Settings::group( 'company' )->get( 'company_phone' ) ,
                    'phone2'   => Settings::group( 'company' )->get( 'company_phone2' ) ,
                    'city'     => Settings::group( 'company' )->get( 'company_city' ) ,
                    'state'    => Settings::group( 'company' )->get( 'company_state' ) ,
                    'zip_code' => Settings::group( 'company' )->get( 'company_zip_code' ) ,
                    'address'  => Settings::group( 'company' )->get( 'company_address' ) ,
                ] );

                Artisan::call( 'optimize:clear' );
                ActivityLog::create( [
                    'user_id'   => Auth::user()->id ,
                    'user_type' => User::class ,
                    'action'    => 'Updated Company Settings' ,
                ] );
                return $this->list();
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }
    }
