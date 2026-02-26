<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class Branch extends Model
    {
        use HasFactory;

        protected $table    = "branches";
        protected $fillable = [ 'name' , 'email' , 'phone' , 'phone2' ,'is_default' , 'latitude' , 'longitude' , 'city' , 'state' , 'zip_code' , 'address' , 'status' ];
        protected $casts    = [
            'id'         => 'integer' ,
            'name'       => 'string' ,
            'email'      => 'string' ,
            'phone'      => 'string' ,
            'phone2'     => 'string' ,
            'latitude'   => 'string' ,
            'longitude'  => 'string' ,
            'city'       => 'string' ,
            'state'      => 'string' ,
            'zip_code'   => 'string' ,
            'address'    => 'string' ,
            'status'     => 'integer' ,
            'is_default' => 'integer' ,
        ];
    }
