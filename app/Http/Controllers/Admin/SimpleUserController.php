<?php

    namespace App\Http\Controllers\Admin;

    use App\Enums\Role as EnumRole;
    use App\Enums\Status;
    use App\Http\Requests\PaginateRequest;
    use App\Http\Resources\SimpleUserResource;
    use App\Models\RoyaltyCustomer;
    use App\Models\User;
    use App\Services\SimpleUserService;
    use Exception;

    class SimpleUserController extends AdminController
    {
        /**
         * Display a listing of the resource.
         *
         * @return \Illuminate\Http\Response
         */

        private SimpleUserService $simpleUserService;

        public function __construct(SimpleUserService $simpleUserService)
        {
            parent::__construct();
            $this->simpleUserService = $simpleUserService;
        }

        public function index(PaginateRequest $request)
        {
            try {
                return SimpleUserResource::collection($this->simpleUserService->list($request));
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function pos()
        {
            try {
                $all_customers = RoyaltyCustomer::where('status' , Status::ACTIVE)->get();
                $all_users     = User::whereHas('roles' , function ($query) {
                    $query->where('role_id' , EnumRole::CUSTOMER);
                })->get();

                $users = $all_users->map(function ($user) use ($all_users) {
                    return [
                        'id'          => $user->id ,
                        'name'        => $user->name ,
                        'user_type'   => User::class ,
                        'customer_id' => $user->name ,
                    ];
                });

                $customers = $all_customers->map(function ($customer) use ($all_customers) {
                    return [
                        'id'          => $customer->id ,
                        'name'        => $customer->name ,
                        'user_type'   => RoyaltyCustomer::class ,
                        'customer_id' => $customer->customer_id ,
                    ];
                });

                return SimpleUserResource::collection(collect($users->merge($customers)));
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function allUsers()
        {
            return User::all();
        }
    }
