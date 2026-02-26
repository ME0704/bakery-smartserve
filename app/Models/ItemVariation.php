<?php

    namespace App\Models;

    use App\Enums\Status;
    use App\Libraries\AppLibrary;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;
    use Illuminate\Database\Eloquent\Relations\BelongsToMany;
    use Illuminate\Database\Eloquent\Relations\MorphMany;
    use Illuminate\Database\Eloquent\SoftDeletes;
    use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

    class ItemVariation extends Model
    {
        use HasFactory , SoftDeletes , HasRecursiveRelationships;

        protected $table   = "item_variations";
        protected $appends = [ 'convert_price' , 'currency_price' , 'flat_price' , 'over_all_cost_currency' ];

        protected $fillable = [
            'item_id' ,
            'item_attribute_id' ,
            'product_attribute_option_id' ,
            'name' ,
            'price' ,
            'caution' ,
            'status' ,
            'overall_cost'
        ];
        protected $casts    = [
            'id'                => 'integer' ,
            'item_id'           => 'integer' ,
            'item_attribute_id' => 'integer' ,
            'name'              => 'string' ,
            'price'             => 'integer' ,
            'caution'           => 'string' ,
            'status'            => 'integer' ,
        ];

        public function item()
        {
            return $this->belongsTo(Item::class);
        }

        public function product()
        {
            return $this->belongsTo(Item::class , 'item_id' , 'id');
        }

        public function stocks() : MorphMany
        {
            return $this->morphMany(Stock::class , 'item');
        }

        public function stockItems() : MorphMany
        {
            return $this->stocks()->where('status' , Status::ACTIVE);
        }

        public function getOverAllCostCurrencyAttribute()
        {
            return AppLibrary::currencyAmountFormat($this->overall_cost);
        }

        public function itemAttribute()
        {
            return $this->belongsTo(ItemAttribute::class);
        }

        public function getCurrencyPriceAttribute() : string
        {
            return AppLibrary::currencyAmountFormat($this->price);
        }

        public function getFlatPriceAttribute() : string
        {
            return AppLibrary::currencyAmountFormat($this->price);
        }

        public function getConvertPriceAttribute() : float
        {
            return AppLibrary::convertAmountFormat($this->price);
        }

        public function productAttribute() : BelongsTo
        {
            return $this->belongsTo(ItemAttribute::class , 'item_attribute_id' , 'id');
        }

        public function productAttributeOption() : BelongsTo
        {
            return $this->belongsTo(ProductAttributeOption::class);
        }

        public function ingredients() : BelongsToMany
        {
            return $this->belongsToMany(Ingredient::class , 'variation_ingredients' , 'variation_id' , 'ingredient_id')->withPivot('quantity' , 'buying_price' , 'total' , 'created_at' , 'updated_at');
        }
    }
