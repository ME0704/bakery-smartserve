<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\MorphOne;

    class Shipping extends Model
    {
        use HasFactory;

        public function charge() : MorphOne
        {
            return $this->morphOne(Charge::class , 'chargeable');
        }
    }
