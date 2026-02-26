<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\HasOne;
    use Illuminate\Database\Eloquent\Relations\MorphOne;
    use Spatie\MediaLibrary\HasMedia;
    use Spatie\MediaLibrary\InteractsWithMedia;

    class Expense extends Model implements HasMedia
    {
        use HasFactory , InteractsWithMedia;

        protected $fillable = [ 'name' , 'amount' , 'date' , 'category' , 'note' , 'paymentMethod' , 'referenceNo' , 'attachment' , 'recurs' , 'isRecurring' , 'user_id' , 'repetitions' , 'paid' , 'paid_on' , 'repeats_on' , 'registerMediaConversionsUsingModelInstance' ];

        protected $casts = [
            'date'    => 'datetime' ,
            'paid_on' => 'datetime' ,
        ];

        public function expenseCategory() : HasOne
        {
            return $this->hasOne(ExpenseCategory::class , 'id' , 'category');
        }

        public function expensePaymentMethod() : HasOne
        {
            return $this->hasOne(PaymentMethod::class , 'id' , 'paymentMethod');
        }

        public function charge() : MorphOne
        {
            return $this->morphOne(Charge::class , 'chargeable');
        }

        public function getAttachmentAttribute($value)
        {
            return asset('storage/' . $value);
        }
    }
