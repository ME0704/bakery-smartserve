<?php

    namespace App\Services;

    use App\Enums\Ask;
    use App\Enums\Constants;
    use App\Enums\OrderItemName;
    use App\Enums\OrderItemStatus;
    use App\Enums\OrderStatus;
    use App\Enums\OrderType;
    use App\Enums\PaymentStatus;
    use App\Enums\Status;
    use App\Enums\TaxType;
    use App\Events\SendOrderGotMail;
    use App\Events\SendOrderGotPush;
    use App\Events\SendOrderGotSms;
    use App\Http\Requests\OrderRequest;
    use App\Http\Requests\OrderStatusRequest;
    use App\Http\Requests\PaginateRequest;
    use App\Http\Requests\PaymentStatusRequest;
    use App\Http\Requests\PosOrderRequest;
    use App\Http\Requests\TableOrderRequest;
    use App\Http\Requests\TableOrderTokenRequest;
    use App\Libraries\AppLibrary;
    use App\Models\ActivityLog;
    use App\Models\Address;
    use App\Models\BirthDayOffer;
    use App\Models\DiningTable;
    use App\Models\FrontendOrder;
    use App\Models\Ingredient;
    use App\Models\Item;
    use App\Models\ItemVariation;
    use App\Models\Order;
    use App\Models\OrderAddress;
    use App\Models\OrderItem;
    use App\Models\PosPayment;
    use App\Models\Product;
    use App\Models\ProductVariation;
    use App\Models\RoyaltyCustomer;
    use App\Models\RoyaltyPointsExchageRate;
    use App\Models\RoyaltyPointsLog;
    use App\Models\RoyaltyReferal;
    use App\Models\SpecialDay;
    use App\Models\Stock;
    use App\Models\Tax;
    use App\Models\Token;
    use App\Models\User;
    use Carbon\Carbon;
    use Exception;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Log;
    use Illuminate\Support\Str;
    use ReflectionClass;
    use Smartisan\Settings\Facades\Settings;

    class OrderService
    {
        public object   $order;
        public array    $item_stock;
        protected array $orderFilter = [
            'order_serial_no' ,
            'user_id' ,
            'branch_id' ,
            'total' ,
            'order_type' ,
            'order_datetime' ,
            'payment_method' ,
            'payment_status' ,
            'status' ,
            'delivery_boy_id' ,
            'source' ,
            'dining_table_id'
        ];

        protected array $exceptFilter = [
            'excepts'
        ];

        /**
         * @throws Exception
         */
        public function list(PaginateRequest $request)
        {
            try {
                $requests    = $request->all();
                $method      = $request->get( 'paginate' , 0 ) == 1 ? 'paginate' : 'get';
                $methodValue = $request->get( 'paginate' , 0 ) == 1 ? $request->get( 'per_page' , 10 ) : '*';
                $orderColumn = $request->get( 'order_column' ) ?? 'id';
                $orderType   = $request->get( 'order_by' ) ?? 'desc';

                return Order::with( 'transaction' , 'orderItems.orderItem.variations' , 'orderItems.orderItem.extras' )
                            ->where( function ($query) use ($requests) {
                                if ( isset( $requests[ 'from_date' ] ) && isset( $requests[ 'to_date' ] ) ) {
                                    $first_date = Date( 'Y-m-d' , strtotime( $requests[ 'from_date' ] ) );
                                    $last_date  = Date( 'Y-m-d' , strtotime( $requests[ 'to_date' ] ) );
                                    $query->whereDate( 'order_datetime' , '>=' , $first_date )->whereDate(
                                        'order_datetime' ,
                                        '<=' ,
                                        $last_date
                                    );
                                }
                                foreach ( $requests as $key => $request ) {
                                    if ( in_array( $key , $this->orderFilter ) ) {
                                        if ( $key === "status" ) {
                                            $query->where( $key , (int) $request );
                                        }
                                        else {
                                            $query->where( $key , 'like' , '%' . $request . '%' );
                                        }
                                    }

                                    if ( in_array( $key , $this->exceptFilter ) ) {
                                        $explodes = explode( '|' , $request );
                                        if ( is_array( $explodes ) ) {
                                            foreach ( $explodes as $explode ) {
                                                $query->where( 'order_type' , '!=' , $explode );
                                            }
                                        }
                                    }
                                }
                            } )->orderBy( $orderColumn , $orderType )->$method(
                        $methodValue
                    );
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        public function userOrder(PaginateRequest $request , User $user)
        {
            try {
                $requests    = $request->all();
                $method      = $request->get( 'paginate' , 0 ) == 1 ? 'paginate' : 'get';
                $methodValue = $request->get( 'paginate' , 0 ) == 1 ? $request->get( 'per_page' , 10 ) : '*';
                $orderColumn = $request->get( 'order_column' ) ?? 'id';
                $orderType   = $request->get( 'order_by' ) ?? 'desc';

                return Order::where( function ($query) use ($requests , $user) {
                    $query->where( 'user_id' , $user->id );
                    foreach ( $requests as $key => $request ) {
                        if ( in_array( $key , $this->orderFilter ) ) {
                            $query->where( $key , 'like' , '%' . $request . '%' );
                        }
                        if ( in_array( $key , $this->exceptFilter ) ) {
                            $explodes = explode( '|' , $request );
                            if ( is_array( $explodes ) ) {
                                foreach ( $explodes as $explode ) {
                                    $query->where( 'status' , '!=' , $explode );
                                }
                            }
                        }
                    }
                } )->orderBy( $orderColumn , $orderType )->$method(
                    $methodValue
                );
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        public function chef(PaginateRequest $request)
        {
            try {
                $method      = $request->get( 'paginate' , 0 ) == 1 ? 'paginate' : 'get';
                $methodValue = $request->get( 'paginate' , 0 ) == 1 ? $request->get( 'per_page' , 10 ) : '*';
                $type        = $request->get( 'type' );

                return Order::with( 'transaction' , 'orderItems.orderItem.variations' , 'orderItems.orderItem.extras' )
                            ->where( function ($query) use ($request) {
                                if ( $request->order_type == OrderType::CHEF_BOARD ) {
//                                    $query->where('status' , $request->status)
//                                          ->orWhere('status' , OrderStatus::PROCESSING);
                                    $query->where( 'status' , '<>' , OrderStatus::PREPARED );
                                }
                                if ( $request->order_type == OrderType::COMPLETED ) {
                                    $query->Where( 'status' , OrderStatus::PREPARED );
                                }
                            } )
                            ->orderBy( 'id' )->get();
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        public function userOrders(PaginateRequest $request , User $user)
        {
            try {
                $requests    = $request->all();
                $method      = $request->get( 'paginate' , 0 ) == 1 ? 'paginate' : 'get';
                $methodValue = $request->get( 'paginate' , 0 ) == 1 ? $request->get( 'per_page' , 10 ) : '*';
                $orderColumn = $request->get( 'order_column' ) ?? 'id';
                $orderType   = $request->get( 'order_by' ) ?? 'desc';

//                return Order::where('order_type' , "!=" , OrderType::POS)->where(function ($query) use ($requests , $user) {
                return Order::where( function ($query) use ($requests , $user) {
                    $query->where( 'user_id' , $user->id )
                          ->where( 'user_type' , '=' , User::class );
                    foreach ( $requests as $key => $request ) {
                        if ( in_array( $key , $this->orderFilter ) ) {
                            $query->where( $key , 'like' , '%' . $request . '%' );
                        }
                        if ( in_array( $key , $this->exceptFilter ) ) {
                            $explodes = explode( '|' , $request );
                            if ( is_array( $explodes ) ) {
                                foreach ( $explodes as $explode ) {
                                    $query->where( 'status' , '!=' , $explode );
                                }
                            }
                        }
                    }
                } )->orderBy( $orderColumn , $orderType )->$method(
                    $methodValue
                );
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        /**
         * @throws Exception
         */
        public function deliveredOrder(PaginateRequest $request , User $user)
        {
            try {
                $requests    = $request->all();
                $method      = $request->get( 'paginate' , 0 ) == 1 ? 'paginate' : 'get';
                $methodValue = $request->get( 'paginate' , 0 ) == 1 ? $request->get( 'per_page' , 10 ) : '*';
                $orderColumn = $request->get( 'order_column' ) ?? 'id';
                $orderType   = $request->get( 'order_by' ) ?? 'desc';

                return Order::where( 'delivery_boy_id' , $user->id )->where( 'order_type' , "!=" , OrderType::POS )->where(
                    function ($query) use ($requests) {
                        foreach ( $requests as $key => $request ) {
                            if ( in_array( $key , $this->orderFilter ) ) {
                                $query->where( $key , 'like' , '%' . $request . '%' );
                            }
                            if ( in_array( $key , $this->exceptFilter ) ) {
                                $explodes = explode( '|' , $request );
                                if ( is_array( $explodes ) ) {
                                    foreach ( $explodes as $explode ) {
                                        $query->where( 'status' , '!=' , $explode );
                                    }
                                }
                            }
                        }
                    }
                )->orderBy( $orderColumn , $orderType )->$method(
                    $methodValue
                );
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        /**
         * @throws Exception
         */
        public function myOrderStore(OrderRequest $request) : object
        {
            try {
                DB::transaction( function () use ($request) {
                    $this->order = Order::create(
                        $request->validated() + [
                            'user_id'          => Auth::user()->id ,
                            'status'           => OrderStatus::PENDING ,
                            'order_datetime'   => date( 'Y-m-d H:i:s' ) ,
                            'preparation_time' => Settings::group( 'site' )->get( 'site_food_preparation_time' )
                        ]
                    );

                    $i            = 0;
                    $totalTax     = 0;
                    $itemsArray   = [];
                    $requestItems = json_decode( $request->items );
                    $items        = Item::get()->pluck( 'tax_id' , 'id' );
                    $taxes        = AppLibrary::pluck( Tax::get() , 'obj' , 'id' );

                    if ( ! blank( $requestItems ) ) {
                        foreach ( $requestItems as $item ) {
                            $taxId            = isset( $items[ $item->item_id ] ) ? $items[ $item->item_id ] : 0;
                            $taxName          = isset( $taxes[ $taxId ] ) ? $taxes[ $taxId ]->name : NULL;
                            $taxRate          = isset( $taxes[ $taxId ] ) ? $taxes[ $taxId ]->tax_rate : 0;
                            $taxType          = isset( $taxes[ $taxId ] ) ? $taxes[ $taxId ]->type : TaxType::FIXED;
                            $taxPrice         = $taxType === TaxType::FIXED ? $taxRate : ( $item->total_price * $taxRate ) / 100;
                            $itemsArray[ $i ] = [
                                'order_id'             => $this->order->id ,
                                'branch_id'            => $item->branch_id ,
                                'item_id'              => $item->item_id ,
                                'quantity'             => $item->quantity ,
                                'discount'             => (float) $item->discount ,
                                'tax_name'             => $taxName ,
                                'tax_rate'             => $taxRate ,
                                'tax_type'             => $taxType ,
                                'tax_amount'           => $taxPrice ,
                                'price'                => $item->item_price ,
                                'item_variations'      => json_encode( $item->item_variations ) ,
                                'item_extras'          => json_encode( $item->item_extras ) ,
                                'instruction'          => $item->instruction ,
                                'item_variation_total' => $item->item_variation_total ,
                                'item_extra_total'     => $item->item_extra_total ,
                                'total_price'          => $item->total_price ,
                            ];
                            $totalTax         = $totalTax + $taxPrice;
                            $i++;
                        }
                    }

                    if ( ! blank( $itemsArray ) ) {
                        OrderItem::insert( $itemsArray );
                    }

                    $this->order->order_serial_no = date( 'dmy' ) . $this->order->id;
                    $this->order->total_tax       = $totalTax;
                    $this->order->save();

                    if ( $request->address_id ) {
                        $address = Address::find( $request->address_id );
                        if ( $address ) {
                            OrderAddress::create( [
                                'order_id'  => $this->order->id ,
                                'user_id'   => Auth::user()->id ,
                                'label'     => $address->label ,
                                'address'   => $address->address ,
                                'apartment' => $address->apartment ,
                                'latitude'  => $address->latitude ,
                                'longitude' => $address->longitude
                            ] );
                        }
                    }
                } );
                return $this->order;
            } catch ( Exception $exception ) {
                DB::rollBack();
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        public function posOrderStore(PosOrderRequest $request) : object
        {
            try {
                DB::transaction( function () use ($request) {
                    $dining_table = DiningTable::find( $request->dining_table_id );
                    if ( $dining_table ) {
                        if ( $dining_table->size <= $dining_table->orders ) {
                            throw new Exception( 'This table is occupied' , 422 );
                        }
                        $dining_table->increment( 'orders' );
                    }
                    $requestItems = json_decode( $request->items );

                    $this->order = Order::create(
                        $request->validated() + [
                            'user_id'          => $request->customer_id ,
                            'user_type'        => $request->customer_type ,
                            'payment_method'   => $request->pos_payment_method ,
                            'status'           => OrderStatus::ACCEPT ,
                            'creator_id'       => $request->user()->id ,
                            'payment_status'   => PaymentStatus::UNPAID ,
                            'order_datetime'   => date( 'Y-m-d H:i:s' ) ,
                            'preparation_time' => Settings::group( 'order_setup' )->get( 'order_setup_food_preparation_time' )
                        ]
                    );
                    $token       = Token::create( [ 'order_id' => $this->order->id ] );
                    $this->order->update( [ 'token' => $token->id ] );
                    if ( $request->paid ) {
                        $this->order->update( [
                            'paid'   => $request->paid ,
                            'change' => $request->change
                        ] );
                        PosPayment::create( [
                            'order_id'       => $this->order->id ,
                            'date'           => date( 'Y-m-d H:i:s' , strtotime( $request->date ) ) ,
                            'reference_no'   => $request->reference_no ,
                            'amount'         => $request->total ,
                            'payment_method' => $request->pos_payment_method ,
                        ] );

                        if ( $request->paid >= $this->order->total ) {
                            $this->order->payment_status = PaymentStatus::PAID;
                            $this->order->status         = OrderStatus::COMPLETED;
                        }
                    }
                    if ( $this->order && $dining_table ) {
                        if ( $dining_table->size == $dining_table->orders ) {
                            $dining_table->update( [ 'status' => Status::OCCUPIED ] );
                        }
                    }

                    $i          = 0;
                    $totalTax   = 0;
                    $itemsArray = [];

                    $items = Item::get()->pluck( 'tax_id' , 'id' );
                    $taxes = AppLibrary::pluck( Tax::get() , 'obj' , 'id' );

                    if ( ! blank( $requestItems ) ) {
                        foreach ( $requestItems as $item ) {
                            $taxId      = isset( $items[ $item->item_id ] ) ? $items[ $item->item_id ] : 0;
                            $taxName    = isset( $taxes[ $taxId ] ) ? $taxes[ $taxId ]->name : NULL;
                            $taxRate    = isset( $taxes[ $taxId ] ) ? $taxes[ $taxId ]->tax_rate : 0;
                            $taxType    = isset( $taxes[ $taxId ] ) ? $taxes[ $taxId ]->type : TaxType::FIXED;
                            $taxPrice   = $taxType === TaxType::FIXED ? $taxRate : ( $item->total_price * $taxRate ) / 100;
                            $_item      = Item::find( $item->item_id );
                            $variations = $item->item_variations ?? [];

                            $availableStock = Stock::where( [
                                'item_type' => $variations ? ItemVariation::class : Item::class ,
                                'item_id'   => $item->item_id ,
                            ] )->sum( 'quantity' );

                            $original_item           = Item::find( $item->item_id );
                            $original_item_variation = $variations ? ItemVariation::find( $variations[ 0 ]->id ) : NULL;

                            if ( $availableStock < $item->quantity && $original_item->is_stockable == Ask::YES ) {
                                $name = $original_item->name;
                                if ( $variations ) {
                                    $variation_name = $original_item_variation?->name;
                                    $name           = "$name ($variation_name)";
                                }
                                $formatted_available = number_format( $availableStock );
                                throw new Exception( "Only $formatted_available $name available" , 422 );
                            }

                            if ( $variations && count( $variations ) > 0 ) {
                                foreach ( $variations as $variation ) {
                                    $item_variation = ItemVariation::find( $variation->id );
                                    $ingredients    = $item_variation->ingredients ?? NULL;
                                    if ( $ingredients ) {
                                        foreach ( $ingredients as $ingredient ) {
                                            $stock    = Stock::where( [ 'model_type' => Ingredient::class , 'item_id' => $ingredient->id ] )->first();
                                            $quantity = $stock->quantity ?? NULL;
                                            if ( $quantity && $quantity < ( $ingredient->pivot->quantity * $item->quantity ) ) {
                                                throw new Exception( "$_item->name $ingredient->name ingredient stock not enough" , 422 );
                                            }
                                        }
                                    }
                                }
                            }
                            else {
                                if ( property_exists( $_item , 'ingredients' ) ) {
                                    $ingredients = $_item->ingredients ?? NULL;
                                    if ( $ingredients ) {
                                        foreach ( $_item->ingredients as $ingredient ) {
                                            $stock = Stock::where( [ 'model_type' => Ingredient::class , 'item_id' => $ingredient->id ] )->first();
                                            if ( $stock->quantity < ( $ingredient->pivot->quantity * $item->quantity ) ) {
                                                throw new Exception( "$_item->name $ingredient->name ingredients not enough" , 422 );
                                            }
                                        }
                                    }
                                }
                            }
                            if ( $_item->is_stockable == Ask::YES ) {
                                $stock    = Stock::where( [ 'model_type' => Item::class , 'item_id' => $item->item_id ] )->first();
                                $quantity = $stock->quantity ?? NULL;
                                if ( $quantity && $quantity < $item->quantity ) {
                                    throw new Exception( "$_item->name stock not enough" , 422 );
                                }
                            }
                            $itemsArray[ $i ] = [
                                'order_id'             => $this->order->id ,
                                'branch_id'            => $item->branch_id ,
                                'item_id'              => $item->item_id ,
                                'quantity'             => $item->quantity ,
                                'discount'             => (float) $item->discount ,
                                'status'               => $_item->name == OrderItemName::ADULTS || $_item->name == OrderItemName::FIVE_TO_NINE ||
                                $_item->name == OrderItemName::BELOW_5 ?
                                    OrderItemStatus::COMPLETED : OrderItemStatus::PENDDING ,
                                'tax_name'             => $taxName ,
                                'tax_rate'             => $taxRate ,
                                'tax_type'             => $taxType ,
                                'tax_amount'           => $taxPrice ,
                                'price'                => $item->item_price ,
                                'item_variations'      => json_encode( $item->item_variations ) ,
                                'item_extras'          => json_encode( $item->item_extras ) ,
                                'instruction'          => $item->instruction ,
                                'item_variation_total' => $item->item_variation_total ,
                                'item_extra_total'     => $item->item_extra_total ,
                                'total_price'          => $item->total_price ,
                            ];
                            $totalTax         = $totalTax + $taxPrice;

                            $is_variation = count( $item->item_variations ) > 0;

                            if ( $_item->is_stockable == Ask::YES ) {
                                Stock::create( [
                                    'product_id'      => $item->item_id ,
                                    'model_type'      => Order::class ,
                                    'model_id'        => $this->order->id ,
                                    'item_type'       => $is_variation ? ItemVariation::class : Item::class ,
                                    'item_id'         => $is_variation ? $item->item_variations[ 0 ]?->id : $item->item_id ,
                                    'variation_names' => $is_variation ? $item->item_variations[ 0 ]?->variation_name : "" ,
                                    'price'           => $item->item_price ,
                                    'quantity'        => $item->quantity * -1 ,
                                    'discount'        => clean_amount( $item->discount ) ,
//                                    'delivery'        => $item->delivery ?? 0 ,
                                    'subtotal'        => $item->total_price ,
                                    'total'           => $item->total_price ,
                                    'status'          => Status::ACTIVE ,
                                ] );
                            }
                            $i++;
                        }
                    }
                    $now = Carbon::now();
                    if ( ! blank( $itemsArray ) ) {
                        OrderItem::insert( $itemsArray );
                    }
                    $customer       = $this->order->user;
                    $special_days   = SpecialDay::all();
                    $is_special_day = FALSE;

                    if ( $customer instanceof RoyaltyCustomer && $customer->status == Status::ACTIVE ) {
                        $year             = now()->year;
                        $orders           = $customer->orders()->whereYear( 'order_datetime' , $year )->count();
                        $benefit_discount = $customer->royaltyPackage->benefits()->orderBy( 'discount' , 'desc' )->skip( 1 )->take( 1 )->value( 'discount' ) / 100;
                        $is_birth_day     = Carbon::parse( $customer->dob )->isBirthday();
                        $current_package  = $customer->royaltyPackage->name;
                        if ( $is_birth_day ) {
                            $birth_day       = now()->format( 'Y-m-d' );
                            $birth_day_offer = BirthDayOffer::where( [
                                'customer_id' => $customer->id ,
                                'birth_day'   => $birth_day ,
                                'used'        => 1
                            ] )->first();
                            if ( ! $birth_day_offer ) {
                                $discount              = $this->order->total * 1;
                                $this->order->discount = $discount;
                                $this->order->total    = $this->order->total - $discount;
                                BirthDayOffer::create( [
                                    'customer_id' => $customer->id ,
                                    'birth_day'   => $birth_day ,
                                    'used'        => 1
                                ] );
                            }
                        }
                        if ( Str::contains( $current_package , 'Bronze' , TRUE ) && $orders == 2 ) {
                            if ( ! $is_birth_day ) {
                                $discount              = $this->order->total * $benefit_discount;
                                $this->order->discount = $discount;
                                $this->order->total    = $this->order->total - $discount;
                            }
                        }
                        if ( Str::contains( $current_package , 'Silver' , TRUE ) ) {
                            if ( ! $is_birth_day ) {
                                $discount              = $this->order->total * $benefit_discount;
                                $this->order->discount = $discount;
                                $this->order->total    = $this->order->total - $discount;
                            }
                        }
                        if ( Str::contains( $current_package , 'Gold' , TRUE ) ) {
                            if ( ! $is_birth_day ) {
                                $discount              = $this->order->total * $benefit_discount;
                                $this->order->discount = $discount;
                                $this->order->total    = $this->order->total - $discount;
                            }
                        }
                        if ( Str::contains( $current_package , 'Platinum' , TRUE ) ) {
                            if ( ! $is_birth_day ) {
                                $discount              = $this->order->total * $benefit_discount;
                                $this->order->discount = $discount;
                                $this->order->total    = $this->order->total - $discount;
                            }
                        }
                        foreach ( $special_days as $special_day ) {
                            $date = Carbon::parse( $special_day->date );
                            if ( $date->day == $now->day && $date->month == $now->month ) {
                                $is_special_day = TRUE;
                                break;
                            }
                        }
                        $day           = now()->dayOfWeek;
                        $double_points = FALSE;
                        $triple_points = FALSE;
                        if ( ( $day == 2 ) && Str::contains( $current_package , 'Silver' , TRUE ) ) {
                            $double_points = TRUE;
                        }
                        if ( ( $day == 3 ) && Str::contains( $current_package , 'Gold' , TRUE ) ) {
                            $triple_points = TRUE;
                        }
                        $exchange_rate = RoyaltyPointsExchageRate::first();
                        $points_value  = Constants::ROYALTY_POINTS_DEFAULT_VALUE;
                        if ( $exchange_rate ) {
                            $points_value = $exchange_rate->value / $exchange_rate->points;
                        }

                        $points = ( $this->order->total / $points_value );
                        if ( $is_special_day || $double_points ) {
                            $points = ( $this->order->total / $points_value ) * 2;
                        }
                        if ( $triple_points ) {
                            $points = ( $this->order->total / $points_value ) * 3;
                        }
                        $customer->increment( 'points' , $points );
                        RoyaltyPointsLog::create( [
                            'customer_id' => $customer->id ,
                            'points'      => $points ,
                            'earned_by'   => auth()->id() ,
                            'type'        => 'Earned Points'
                        ] );
                        if ( $customer->referal ) {
                            $royalty_referral = RoyaltyReferal::where( [
                                'customer_id' => $customer->customer_id ,
                                'referral_id' => $customer->referal->customer_id ,
                                'used'        => 0
                            ] )->first();
                            if ( $royalty_referral ) {
                                RoyaltyCustomer::where( 'customer_id' , $customer->referal->customer_id )->increment( 'points' , 100 );
                                RoyaltyPointsLog::create( [
                                    'customer_id' => $customer->referal->id ,
                                    'points'      => $points ,
                                    'earned_by'   => auth()->id() ,
                                    'type'        => 'Earned Points from referral'
                                ] );
                                $royalty_referral->update( [ 'used' => 1 ] );
                            }
                        }
                    }

                    $this->order->order_serial_no = date( 'dmy' ) . $this->order->id;
                    $this->order->total_tax       = $totalTax;
                    $this->order->save();
                } );
                $serial = $this->order->order_serial_no;
                activityLog( "Created order $serial" );
                return $this->order;
            } catch ( Exception $exception ) {
                DB::rollBack();
                Log::info( $exception->getMessage() );
                Log::info( $exception->getTraceAsString() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        /**
         * @throws Exception
         */
        public function tableOrderStore(TableOrderRequest $request) : object
        {
            try {
                DB::transaction( function () use ($request) {
                    $this->order = FrontendOrder::create(
                        $request->validated() + [
                            'user_id'          => $request->customer_id ,
                            'user_type'        => User::class ,
                            'status'           => OrderStatus::ACCEPT ,
                            'payment_status'   => PaymentStatus::UNPAID ,
                            'order_datetime'   => date( 'Y-m-d H:i:s' ) ,
                            'preparation_time' => Settings::group( 'site' )->get( 'site_food_preparation_time' )
                        ]
                    );

                    $i            = 0;
                    $totalTax     = 0;
                    $itemsArray   = [];
                    $requestItems = json_decode( $request->items );
                    $items        = Item::get()->pluck( 'tax_id' , 'id' );
                    $taxes        = AppLibrary::pluck( Tax::get() , 'obj' , 'id' );

                    if ( ! blank( $requestItems ) ) {
                        foreach ( $requestItems as $item ) {
                            $taxId            = isset( $items[ $item->item_id ] ) ? $items[ $item->item_id ] : 0;
                            $taxName          = isset( $taxes[ $taxId ] ) ? $taxes[ $taxId ]->name : NULL;
                            $taxRate          = isset( $taxes[ $taxId ] ) ? $taxes[ $taxId ]->tax_rate : 0;
                            $taxType          = isset( $taxes[ $taxId ] ) ? $taxes[ $taxId ]->type : TaxType::FIXED;
                            $taxPrice         = $taxType === TaxType::FIXED ? $taxRate : ( $item->total_price * $taxRate ) / 100;
                            $itemsArray[ $i ] = [
                                'order_id'             => $this->order->id ,
                                'branch_id'            => $item->branch_id ,
                                'item_id'              => $item->item_id ,
                                'quantity'             => $item->quantity ,
                                'discount'             => (float) $item->discount ,
                                'tax_name'             => $taxName ,
                                'tax_rate'             => $taxRate ,
                                'tax_type'             => $taxType ,
                                'tax_amount'           => $taxPrice ,
                                'price'                => $item->item_price ,
                                'item_variations'      => json_encode( $item->item_variations ) ,
                                'item_extras'          => json_encode( $item->item_extras ) ,
                                'instruction'          => $item->instruction ,
                                'item_variation_total' => $item->item_variation_total ,
                                'item_extra_total'     => $item->item_extra_total ,
                                'total_price'          => $item->total_price ,
                            ];
                            $totalTax         = $totalTax + $taxPrice;
                            $i++;
                        }
                    }

                    if ( ! blank( $itemsArray ) ) {
                        OrderItem::insert( $itemsArray );
                    }

                    $this->order->order_serial_no = date( 'dmy' ) . $this->order->id;
                    $this->order->total_tax       = $totalTax;
                    $this->order->save();
                    SendOrderGotMail::dispatch( [ 'order_id' => $this->order->id ] );
                    SendOrderGotSms::dispatch( [ 'order_id' => $this->order->id ] );
                    SendOrderGotPush::dispatch( [ 'order_id' => $this->order->id ] );
                } );
                $serial = $this->order->order_serial_no;
                activityLog( "Created table order $serial" );
                return $this->order;
            } catch ( Exception $exception ) {
                DB::rollBack();
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        /**
         * @throws Exception
         */
        public function show(Order $order , $auth = FALSE) : Order | array
        {
            try {
                if ( $auth ) {
                    if ( $order->user_id == Auth::user()->id ) {
                        return $order;
                    }
                    else {
                        return [];
                    }
                }
                else {
                    return $order;
                }
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        /**
         * @throws Exception
         */
        public function orderDetails(User $user , Order $order) : Order | array
        {
            try {
                if ( $order->user_id == $user->id ) {
                    return $order;
                }
                else {
                    return [];
                }
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        public function changeStatus(Order $order , $auth = FALSE , OrderStatusRequest $request) : Order | array
        {
            try {
                if ( $auth ) {
                    if ( $order->user_id == Auth::user()->id ) {
                        if ( $request->reason ) {
                            $order->reason = $request->reason;
                        }
                        if ( $request->status == OrderStatus::REJECTED || $request->status == OrderStatus::CANCELED ) {
                            if ( $order->transaction ) {
                                app( PaymentService::class )->cashBack(
                                    $order ,
                                    'credit' ,
                                    rand( 111111111111111 , 99999999999999 )
                                );
                            }
                        }
                        $order->status = $request->status;
                        $order->save();
                    }
                }
                else {
                    if ( $request->status == OrderStatus::REJECTED || $request->status == OrderStatus::CANCELED ) {
                        $request->validate( [
                            'reason' => 'required|max:700' ,
                        ] );

                        if ( $request->reason ) {
                            $order->reason = $request->reason;
                        }

                        if ( $order->transaction ) {
                            app( PaymentService::class )->cashBack(
                                $order ,
                                'credit' ,
                                rand( 111111111111111 , 99999999999999 )
                            );
                        }
                    }

                    if ( $request->status == OrderStatus::PROCESSING || $request->status == OrderStatus::DELIVERED ) {
                        if ( $request->orderItemID ) {
//                            $order_item = OrderItem::find($request->orderItemID);
//                            $order_item->update([ 'status' => $request->orderItemStatus ]);

                            OrderItem::find( $request->orderItemID )->update( [ 'status' => $request->orderItemStatus ] );
                        }
                        $order->status = $request->status;
                        $order->save();
                    }
                    if ( $request->status == OrderStatus::PREPARED ) {
                        foreach ( $order->items as $item ) {
//                            $item_variations = json_decode($order_item->item_variations);
                            $item_variations = $item->variations;
                            if ( $item_variations ) {
                                foreach ( $item_variations as $item_variation ) {
                                    foreach ( ItemVariation::find( $item_variation->id )->ingredients as $ingredient ) {
                                        $stock = Stock::where( [ 'model_type' => Ingredient::class , 'item_id' => $ingredient->id ] )->first();
                                        if ( $stock->quantity > $ingredient->pivot->quantity ) {
                                            $stock->decrement( 'quantity' , $ingredient->pivot->quantity );
                                        }
                                    }
                                }
                            }

                            if ( ! $item_variations ) {
                                if ( $item->is_stockable == Ask::NO && $item->ingredients ) {
                                    foreach ( $item->ingredients as $ingredient ) {
                                        Stock::where( [ 'model_type' => Ingredient::class , 'item_id' => $ingredient->id ] )->decrement( 'quantity' , $ingredient->pivot->quantity );
                                    }
                                }
                            }
                        }
                        foreach ( $order->orderItems as $orderItem ) {
                            $item = $orderItem->orderItem;
                            if ( $item->is_stockable == Ask::YES ) {
                                Stock::where( [ 'model_type' => Item::class , 'item_id' => $item->id ] )->decrement( 'quantity' , $orderItem->quantity );
                            }
                        }

                        $order->status = $request->status;
                        $order->save();
                    }
                    if ( $request->status == OrderStatus::ACCEPT ) {
                        if ( $request->orderItemID ) {
                            OrderItem::find( $request->orderItemID )->update( [ 'status' => $request->orderItemStatus ] );
                        }
                        $order->status = $request->status;
                        $order->save();
                    }
                }
                $order_status = $this->orderStatus( $request->status );
                ActivityLog::create( [
                    'user_id'   => Auth::user()->id ,
                    'user_type' => User::class ,
                    'action'    => "Changed Order $order->order_serial_no status to $order_status reason $request->reason" ,
                ] );
                return $order;
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        public function orderStatus($value) : int | string | null
        {
            $constants = ( new ReflectionClass( OrderStatus::class ) )->getConstants();
            $key       = array_search( $value , $constants , TRUE );
            return $key !== FALSE ? $key : NULL;
        }

        public function paymentStatus($value) : int | string | null
        {
            $constants = ( new ReflectionClass( PaymentStatus::class ) )->getConstants();
            $key       = array_search( $value , $constants , TRUE );
            return $key !== FALSE ? $key : NULL;
        }

        /**
         * @throws Exception
         */
        public function changePaymentStatus(Order $order , $auth = FALSE , PaymentStatusRequest $request) : Order | array
        {
            try {
                if ( $auth ) {
                    if ( $order->user_id == Auth::user()->id ) {
                        $order->payment_status = $request->payment_status;
                        $order->save();
                        return $order;
                    }
                    else {
                        return [];
                    }
                }
                else {
                    $order->payment_status = $request->payment_status;
                    $order->save();
                    $status = $this->paymentStatus( $request->payment_status );
                    activityLog( "Changed Order $order->order_serial_no payment status to  $status" );
                    return $order;
                }
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }


        public function tokenCreate(Order $order , $auth = FALSE , TableOrderTokenRequest $request) : Order | array
        {
            try {
                if ( $auth ) {
                    if ( $order->user_id == Auth::user()->id ) {
                        $order->token = $request->token;
                        $order->save();
                        return $order;
                    }
                    else {
                        return [];
                    }
                }
                else {
                    $order->token = $request->token;
                    $order->save();
                    return $order;
                }
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        /**
         * @throws Exception
         */
        public function destroy(Order $order)
        {
            try {
                DB::transaction( function () use ($order) {
                    $order->address()?->delete();
                    $order->orderItems()?->delete();
                    $order->delete();
                    activityLog( "Deleted Order $order->order_serial_no" );
                } );
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                DB::rollBack();
                throw new Exception( $exception->getMessage() , 422 );
            }
        }
    }
