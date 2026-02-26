<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Casts\Attribute;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use IlluminateAgnostic\Str\Support\Str;

    class Token extends Model
    {
        use HasFactory;

        protected $guarded = [];

        protected function id() : Attribute
        {
            return Attribute::make(
                get: fn(string $value) => Str::padLeft($value , 3 , 0) ,
            );
        }
    }
