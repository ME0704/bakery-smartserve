<?php

    namespace App\Services;

    use App\Http\Requests\ChangeImageRequest;
    use App\Http\Requests\ChangePasswordRequest;
    use App\Http\Requests\ProfileRequest;
    use App\Models\ActivityLog;
    use App\Models\User;
    use Exception;
    use Illuminate\Support\Facades\Log;

    class ProfileService
    {

        /**
         * @param ProfileRequest $request
         * @return \Illuminate\Contracts\Auth\Authenticatable|null
         * @throws Exception
         */
        public function update(ProfileRequest $request)
        {
            try {
                $user = User::find(auth()->user()->id);
                if ( ! blank($user) ) {
                    $user->name         = $request->first_name . ' ' . $request->last_name;
                    $user->phone        = $request->get('phone');
                    $user->email        = $request->get('email');
                    $user->country_code = $request->get('country_code');
                    $user->save();
                }
                ActivityLog::create([
                    'user_id'   => $user->id ,
                    'user_type' => User::class ,
                    'action'    => 'Updated Profile' ,
                ]);
                return $user;
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }

        /**
         * @param ChangePasswordRequest $request
         * @return \Illuminate\Contracts\Auth\Authenticatable|null
         * @throws Exception
         */
        public function changePassword(ChangePasswordRequest $request)
        {
            try {
                $user           = User::find(auth()->user()->id);
                $user->password = bcrypt($request->get('password'));
                $user->save();
                ActivityLog::create([
                    'user_id'   => $user->id ,
                    'user_type' => User::class ,
                    'action'    => 'Changed Password' ,
                ]);
                return $user;
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }

        public function changeImage(ChangeImageRequest $request)
        {
            try {
                $user = User::find(auth()->user()->id);
                if ( $request->image ) {
                    $user->clearMediaCollection('profile');
                    $user->addMediaFromRequest('image')->toMediaCollection('profile');
                }
                $user->save();
                ActivityLog::create([
                    'user_id'   => $user->id ,
                    'user_type' => User::class ,
                    'action'    => 'Changed Profile Image' ,
                ]);
                return $user;
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }
    }
