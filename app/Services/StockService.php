<?php

    namespace App\Services;

    use App\Enums\Ask;
    use App\Enums\Status;
    use App\Enums\StockStatus;
    use App\Http\Requests\PaginateRequest;
    use App\Models\Ingredient;
    use App\Models\Stock;
    use Exception;
    use Illuminate\Pagination\LengthAwarePaginator;
    use Illuminate\Pagination\Paginator;
    use Illuminate\Support\Collection;
    use Illuminate\Support\Facades\Log;
    use Illuminate\Support\Facades\URL;

    class StockService
    {
        public    $items;
        public    $links;
        protected $stockFilter = [
            'name' ,
            'status' ,
        ];

        public function list(PaginateRequest $request)
        {
            try {
                $requests    = $request->all();
                $method      = $request->get( 'paginate' , 0 ) == 1 ? 'paginate' : 'get';
                $methodValue = $request->get( 'paginate' , 0 ) == 1 ? $request->get( 'per_page' , 10 ) : '*';
                $orderColumn = $request->get( 'order_column' ) ?? 'id';
                $orderType   = $request->get( 'order_type' ) ?? 'desc';
                $stocks      = Stock::with( [ 'product.sellingUnits:id,code' , 'product.unit:id,code' ] )
                                    ->where( 'status' , Status::ACTIVE )
                                    ->where( function ($query) use ($requests) {
                                        $query->where( 'model_type' , '<>' , Ingredient::class );
                                        foreach ( $requests as $key => $request ) {
                                            if ( in_array( $key , $this->stockFilter ) ) {
                                                if ( $key == 'product_name' ) {
                                                    $query->whereHas( 'product' , function ($query) use ($request) {
                                                        $query->where( 'name' , 'like' , '%' . $request . '%' );
                                                    } )->get();
                                                }
                                                else {
                                                    $query->where( $key , 'like' , '%' . $request . '%' );
                                                }
                                            }
                                        }
                                    } )->orderBy( $orderColumn , $orderType )->get();
                if ( ! blank( $stocks ) ) {
                    $stocks->groupBy( 'product_id' )?->map( function ($product) {
                        $product->groupBy( 'item_id' )?->map( function ($item) {
                            if ( $item->first()[ 'product' ] ) {
                                $item_array = [
                                    'product_id'               => $item->first()[ 'product_id' ] ,
                                    'product_name'             => $item->first()[ 'product' ][ 'name' ] ,
                                    'unit'                     => $item->first()[ 'product' ][ 'unit' ] ,
                                    'other_unit'               => $item->first()->product->otherUnit ,
                                    'units_nature'             => $item->first()->product->units_nature ,
                                    'variation_names'          => $item->first()[ 'variation_names' ] ,
                                    'is_stockable'             => $item->first()[ 'product' ][ 'is_stockable' ] ,
                                    'status'                   => $item->first()[ 'product' ][ 'status' ] ,
                                    'warehouse_id'             => $item->first()[ 'warehouse_id' ] ,
                                    'reference'                => $item->first()[ 'reference' ] ,
                                    'delivery'                 => $item->first()[ 'delivery' ] ,
                                    'batch'                    => $item->first()[ 'batch' ] ,
                                    'source_warehouse_id'      => $item->first()[ 'source_warehouse_id' ] ,
                                    'total'                    => $item->first()[ 'total' ] ,
                                    'destination_warehouse_id' => $item->first()[ 'destination_warehouse_id' ] ,
                                    'created_at'               => $item->first()[ 'created_at' ] ,
                                    'description'              => $item->first()[ 'description' ] ,
                                    'stock'                    => $item->first()[ 'product' ][ 'can_purchasable' ] === Ask::NO ? 'N/C' : $item->sum( 'quantity' ) ,
                                    'other_stock'              => $item->first()[ 'product' ][ 'can_purchasable' ] === Ask::NO ? 'N/C' : $item->sum( 'other_quantity' ) ,
                                ];
                                if ( $item_array[ 'is_stockable' ] == Ask::YES ) {
                                    $this->items[] = $item_array;
                                }
                            }
                        } );
                    } );
                }
                else {
                    $this->items = [];
                }
                if ( $method == 'paginate' ) {
                    return $this->paginate( $this->items , $methodValue , NULL , URL::to( '/' ) . '/api/admin/stock' );
                }
                return $this->items;
            } catch ( Exception $exception ) {
                Log::info( $exception->getMessage() );
                throw new Exception( $exception->getMessage() , 422 );
            }
        }

        public function listIngredients(PaginateRequest $request)
        {
//        try {
            $requests    = $request->all();
            $method      = $request->get( 'paginate' , 0 ) == 1 ? 'paginate' : 'get';
            $methodValue = $request->get( 'paginate' , 0 ) == 1 ? $request->get( 'per_page' , 10 ) : '*';
            $orderColumn = $request->get( 'order_column' ) ?? 'id';
            $orderType   = $request->get( 'order_type' ) ?? 'desc';

            $stocks = Stock::with( 'ingredient' )->where( 'status' , Status::ACTIVE )->where( function ($query) use ($requests) {
                $query->where( 'model_type' , Ingredient::class );
                foreach ( $requests as $key => $request ) {
                    if ( in_array( $key , $this->stockFilter ) ) {
                        if ( $key == 'name' ) {
                            $query->whereHas( 'ingredient' , function ($query) use ($request) {
                                $query->where( 'name' , 'like' , '%' . $request . '%' );
                            } )->get();
                        }
                        else {
                            $query->where( $key , 'like' , '%' . $request . '%' );
                        }
                    }
                }
            } )->orderBy( $orderColumn , $orderType )->get();
            if ( ! blank( $stocks ) ) {
                $stocks->groupBy( 'item_id' )?->map( function ($item) {
                    $item->groupBy( 'item' )?->map( function ($item) {
                        $this->items[] = [
                            'item_id'        => $item->first()[ 'item_id' ] ,
                            'unit'           => $item->first()[ 'item' ][ 'unit' ] ,
                            'product_name'   => $item->first()[ 'item' ][ 'name' ] ,
                            'quantity_alert' => $item->first()[ 'item' ][ 'quantity_alert' ] ,
                            'status'         => $item->first()[ 'item' ][ 'status' ] ,
                            'quantity'       => $item->sum( 'quantity' ) ,
                        ];
                    } );
                } );
            }
            else {
                $this->items = [];
            }

            if ( $method == 'paginate' ) {
                return $this->paginate( $this->items , $methodValue , NULL , URL::to( '/' ) . '/api/admin/itemStock' );
            }

            info( $this->items );
//            return $this->items;
//        } catch (Exception $exception) {
//            Log::info($exception->getMessage());
//            throw new Exception($exception->getMessage(), 422);
//        }
        }

        public function paginate(
            $items ,
            $perPage = 15 ,
            $page = NULL ,
            $baseUrl = NULL ,
            $options = []
        )
        {
            $page = $page ?: ( Paginator::resolveCurrentPage() ?: 1 );

            $items = $items instanceof Collection ?
                $items : Collection::make( $items );

            $lap = new LengthAwarePaginator(
                $items->forPage( $page , $perPage ) ,
                $items->count() ,
                $perPage ,
                $page ,
                $options
            );

            if ( $baseUrl ) {
                $lap->setPath( $baseUrl );
            }
            return $lap;
        }
    }
