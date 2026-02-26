<?php

    namespace App\Http\Controllers\Admin;

    use App\Enums\PurchasePaymentStatus;
    use App\Enums\Status;
    use App\Enums\StockStatus;
    use App\Exports\StockExport;
    use App\Http\Requests\PaginateRequest;
    use App\Http\Requests\StoreIngredientStockRequest;
    use App\Http\Resources\IngredientStockResource;
    use App\Http\Resources\StockResource;
    use App\Models\Ingredient;
    use App\Models\Item;
    use App\Models\ItemVariation;
    use App\Models\Product;
    use App\Models\ProductVariation;
    use App\Models\Purchase;
    use App\Models\Stock;
    use App\Models\StockTax;
    use App\Models\Supplier;
    use App\Models\Tax;
    use App\Services\StockService;
    use Exception;
    use Illuminate\Contracts\Routing\ResponseFactory;
    use Illuminate\Foundation\Application;
    use Illuminate\Http\Response;
    use Maatwebsite\Excel\Facades\Excel;
    use Symfony\Component\HttpFoundation\BinaryFileResponse;

    class StockController extends AdminController
    {
        public StockService $stockService;

        public function __construct(StockService $stockService)
        {
            parent::__construct();
            $this->stockService = $stockService;
            $this->middleware([ 'permission:itemStock' ])->only('index' , 'export');
        }

        public function index(PaginateRequest $request)
        {
            try {
                return StockResource::collection($this->stockService->list($request));
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function indexIngredients(PaginateRequest $request)
        {
            try {
                return IngredientStockResource::collection($this->stockService->listIngredients($request));
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function storeIngredientStock(StoreIngredientStockRequest $request)
        {
            try {
                foreach ( $request->products as $product ) {
                    Stock::create([
                        'model_type' => Ingredient::class ,
                        'model_id'   => $product['item_id'] ,
                        'item_type'  => Ingredient::class ,
                        'item_id'    => $product['item_id'] ,
                        'product_id' => $product['product_id'] ,
                        'price'      => $product['buying_price'] ,
                        'quantity'   => $product['quantity'] ,
                        'discount'   => $product['total_discount'] ,
                        'tax'        => $product['total_tax'] ,
                        'subtotal'   => $product['subtotal'] ,
                        'total'      => $product['total'] ,
                        'status'     => Status::ACTIVE
                    ]);
                    activityLog('Created Stock for Ingredient');
//                    $stock = Stock::where('model_type' , Ingredient::class)
//                                  ->where('model_id' , $product['item_id'])
//                                  ->first();
//                    if ( $stock ) {
//                        return $stock->increment('quantity' , $product['quantity']);
//                    } else {
//                        $stock = Stock::create([
//                            'model_type' => Ingredient::class ,
//                            'model_id'   => $product['item_id'] ,
//                            'item_type'  => Ingredient::class ,
//                            'item_id'    => $product['item_id'] ,
//                            'price'      => $product['buying_price'] ,
//                            'quantity'   => $product['quantity'] ,
//                            'discount'   => $product['total_discount'] ,
//                            'tax'        => $product['total_tax'] ,
//                            'subtotal'   => $product['subtotal'] ,
//                            'total'      => $product['total'] ,
//                            'status'     => Status::ACTIVE
//                        ]);
//                        activityLog('Created Stock for Ingredient');
//                        return $stock;
//                    }
                }
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function storeItemStock(StoreIngredientStockRequest $request)
        {
            try {
//                $products = json_decode($request->products , true);
                $products = $request->products;
                if ( $products ) {
                    $this->purchase = Purchase::create([
                        'supplier_id'    => $request->supplier_id ?? ( Supplier::first() )->id ,
                        'date'           => $request->date ? date('Y-m-d H:i:s' , strtotime($request->date)) : now() ,
                        'reference_no'   => time() ,
                        'subtotal'       => 0 ,
                        'tax'            => 0 ,
                        'discount'       => 0 ,
                        'total'          => 0 ,
                        'type'           => 20 ,
                        'note'           => $request->note ? $request->note : '' ,
                        'status'         => 15 ,
                        'payment_status' => PurchasePaymentStatus::FULLY_PAID
                    ]);
                    $model_id       = $this->purchase->id;
                    $taxes          = Tax::all()->keyBy('id');

                    foreach ( $products as $product ) {
                        $this->stock = Stock::create([
                            'model_type'      => Purchase::class ,
                            'model_id'        => $model_id ,
                            'reference'       => 'S' . time() ,
                            'item_type'       => $product['is_variation'] ? ItemVariation::class : Item::class ,
                            'product_id'      => $product['product_id'] ,
                            'item_id'         => $product['item_id'] ,
                            'variation_names' => $product['variation_names'] ,
                            'price'           => $product['price'] ,
                            'quantity'        => $product['quantity'] ,
                            'discount'        => $product['total_discount'] ,
                            'tax'             => $product['total_tax'] ,
                            'subtotal'        => $product['subtotal'] ,
                            'total'           => $product['total'] ,
                            'status'          => Status::ACTIVE
                        ]);
                        $name        = $product['product_id'];
                        activityLog("Created Stock for $name");

                        if ( isset($taxes[$product['tax_id']]) ) {
                            $tax = $taxes[$product['tax_id']];
                            StockTax::create([
                                'stock_id'   => $this->stock->id ,
                                'item_id'    => $product['product_id'] ,
                                'tax_id'     => $tax->id ,
                                'name'       => $tax->name ,
                                'code'       => $tax->code ,
                                'tax_rate'   => $tax->tax_rate ,
                                'tax_amount' => ( $tax->tax_rate * ( $product['price'] * $product['quantity'] ) ) / 100 ,
                            ]);
                        }
                    }
                }
                return $this->stock;
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function export(PaginateRequest $request) : Application | Response | BinaryFileResponse | \Illuminate\Contracts\Foundation\Application | ResponseFactory
        {
            try {
                return Excel::download(new StockExport($this->stockService , $request) , 'Stock.xlsx');
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }
    }
