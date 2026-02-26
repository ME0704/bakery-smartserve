<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\MorphTo;

    class Charge extends Model
    {
        use HasFactory;

        protected $guarded = [];
        protected $casts   = [ 'charge' => 'integer' ];

        public function charge() : MorphTo
        {
            return $this->morphTo();
        }
    }
