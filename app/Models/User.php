<?php

    namespace App\Models;

    use App\Enums\Ask;
    use App\Enums\Status;
    use App\Models\Scopes\BranchScope;
    use App\Traits\MultiTenantModelTrait;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Relations\HasMany;
    use Illuminate\Database\Eloquent\SoftDeletes;
    use Illuminate\Foundation\Auth\User as Authenticatable;
    use Illuminate\Notifications\Notifiable;
    use Laravel\Sanctum\HasApiTokens;
    use Spatie\MediaLibrary\HasMedia;
    use Spatie\MediaLibrary\InteractsWithMedia;
    use Spatie\Permission\Models\Role;
    use Spatie\Permission\Traits\HasRoles;

    class User extends Authenticatable implements HasMedia
    {
        use InteractsWithMedia;
        use HasApiTokens;
        use HasFactory;
        use HasRoles;
        use MultiTenantModelTrait;
        use Notifiable;
        use SoftDeletes;

        protected $table    = "users";
        protected $dates    = [ 'deleted_at' ];
        protected $fillable = [
            'name' ,
            'email' ,
            'password' ,
            'username' ,
            'phone' ,
            'branch_id' ,
            'country_code' ,
            'is_guest' ,
            'status' ,
            'email_verified_at'
        ];

        protected $casts = [
            'id'                => 'integer' ,
            'name'              => 'string' ,
            'email'             => 'string' ,
            'password'          => 'string' ,
            'username'          => 'string' ,
            'phone'             => 'string' ,
            'branch_id'         => 'integer' ,
            'country_code'      => 'string' ,
            'is_guest'          => 'integer' ,
            'status'            => 'integer' ,
            'email_verified_at' => 'datetime' ,
        ];

        protected $hidden = [
            'password' ,
            'remember_token' ,
        ];


        protected $appends = [ 'myrole' ];

        protected static function boot()
        {
            parent::boot();
            static::addGlobalScope(new BranchScope());

            static::updating(function ($user) {
                if ( $user->id === 1 ) {
                    $user->status = Status::ACTIVE;
                }
            });
        }

        public function getMyRoleAttribute()
        {
            return $this->roles->pluck('id' , 'id')->first();
        }

        public function getrole() : \Illuminate\Database\Eloquent\Relations\HasOne
        {
            return $this->hasOne(Role::class , 'id' , 'myrole');
        }

        public function addresses() : HasMany
        {
            return $this->hasMany(Address::class);
        }

        public function getFirstNameAttribute() : string
        {
            $name = explode(' ' , $this->name , 2);
            return $name[0];
        }

        public function getLastNameAttribute() : string
        {
            $name = explode(' ' , $this->name , 2);
            return ! empty($name[1]) ? $name[1] : '';
        }

        public function getImageAttribute() : string
        {
            if ( ! empty($this->getFirstMediaUrl('profile')) ) {
                return asset($this->getFirstMediaUrl('profile'));
            }
            return asset('images/default/profile.png');
        }

//    public function orders(): HasMany
//    {
//        return $this->hasMany(Order::class, 'user_id', 'id');
//    }

        public function orders() : HasMany
        {
            return $this->hasMany(Order::class , 'user_id' , 'id')
                        ->where('user_type' , '=' , User::class);
        }

        public function messages() : HasMany
        {
            return $this->hasMany(MessageHistory::class , 'user_id' , 'id')->where('is_read' , Ask::NO);
        }
    }
