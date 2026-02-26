<?php

    use App\Enums\Activity;
    use App\Enums\Ask;
    use App\Enums\Constants;
    use App\Enums\Status;
    use App\Models\ActivityLog;
    use App\Models\Item;
    use App\Models\ItemVariation;
    use App\Models\RoyaltyPointsExchageRate;
    use App\Models\Stock;
    use App\Models\User;
    use App\Services\CountryCodeService;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Log;
    use Smartisan\Settings\Facades\Settings;

    function project()
    {
        return Settings::group( 'site' )->get( 'project' );
    }

    function phoneNumber() : string
    {
        $phone                = substr( Settings::group( 'company' )->get( 'company_phone' ) , -9 );
        $country_service      = new CountryCodeService();
        $company_country_code = Settings::group( 'company' )->get( 'company_country_code' );
        $code                 = collect( $country_service->getCountriesList() )->firstWhere( 'country_code' , $company_country_code )[ 'calling_code' ] ?? '+256';
        return "$code$phone";
    }

    function isEnabled($setting) : bool
    {
        return Settings::group( 'site' )->get( $setting ) == Activity::ENABLE;
    }

    function activityLog(string $action) : void
    {
        ActivityLog::create( [
            'user_id'   => Auth::user()->id ,
            'user_type' => User::class ,
            'action'    => $action ,
        ] );
    }

    function royaltyPointsExchangeRate() : float | int
    {
        $exchange_rate = RoyaltyPointsExchageRate::first();
        $points_value  = Constants::ROYALTY_POINTS_DEFAULT_VALUE;
        if ( $exchange_rate ) {
            $points_value = $exchange_rate->value / $exchange_rate->points;
        }
        return $points_value;
    }

    function clean_amount(string $value) : int
    {
        return (int) preg_replace( '/\D/' , '' , $value );
    }

    function stock(int $item_id)
    {
        try {
            $items  = [];
            $stocks = Stock::with( [ 'product' ] )
                           ->where( 'status' , Status::ACTIVE )->get();
            if ( ! blank( $stocks ) ) {
                $stocks->groupBy( 'product_id' )?->map( function ($product) {
                    $product->groupBy( 'item_id' )?->map( function ($item) {
                        if ( $item->first()[ 'product' ] ) {
                            $item_array = [
                                'product_id'      => $item->first()[ 'product_id' ] ,
                                'product_name'    => $item->first()[ 'product' ][ 'name' ] ,
                                'variation_names' => $item->first()[ 'variation_names' ] ,
                                'is_stockable'    => $item->first()[ 'product' ][ 'is_stockable' ] ,
                                'stock'           => $item->first()[ 'product' ][ 'can_purchasable' ] === Ask::NO ? 'N/C' : $item->sum( 'quantity' ) ,
                            ];
                            if ( $item_array[ 'is_stockable' ] == Ask::YES ) {
                                $items[] = $item_array;
                            }
                        }
                    } );
                } );
            }
            return $items;
        } catch ( Exception $exception ) {
            Log::info( $exception->getMessage() );
            throw new Exception( $exception->getMessage() , 422 );
        }
    }

    function itemStock(int $item_id , string $item_type)
    {
        $variations = $item->item_variations ?? [];

        $availableStock = Stock::where( [
            'item_type' => $variations ? ItemVariation::class : Item::class ,
            'item_id'   => $item->item_id ,
        ] )->sum( 'quantity' );
        return Stock::where( [ 'item_id' => $item_id , 'item_type' => $item_type ] )->sum( 'quantity' );
    }

