<?php

    namespace App\Http\Controllers;

    use App\Enums\ProductionProcessStatus;
    use App\Enums\Status;
    use App\Http\Requests\StoreProductionProcessRequest;
    use App\Http\Requests\UpdateProductionProcessRequest;
    use App\Http\Resources\ProductionProcessResource;
    use App\Http\Resources\ProductionReportResource;
    use App\Models\Ingredient;
    use App\Models\Item;
    use App\Models\ProductionProcess;
    use App\Models\ProductionSetup;
    use App\Models\Stock;
    use Exception;
    use Illuminate\Http\Request;

    class ProductionProcessController extends Controller
    {
        public function index(Request $request)
        {
            $method      = $request->get( 'paginate' , 0 ) == 1 ? 'paginate' : 'get';
            $methodValue = $request->get( 'paginate' , 0 ) == 1 ? $request->get( 'per_page' , 10 ) : '*';
            $orderColumn = $request->get( 'order_column' ) ?? 'id';
            $orderType   = $request->get( 'order_type' ) ?? 'desc';
            return ProductionProcessResource::collection( ProductionProcess::with( 'setup' )->orderBy( $orderColumn , $orderType )->$method(
                $methodValue
            ) );
        }

        public function report()
        {
//            return ProductionReportResource::collection(ProductionProcess::with('setup')->where('status' , ProductionProcessStatus::COMPLETED)->get());
            return ProductionReportResource::collection( ProductionProcess::with( 'setup' )->get() );
        }

        public function completed(Request $request)
        {
            $method      = $request->get( 'paginate' , 0 ) == 1 ? 'paginate' : 'get';
            $methodValue = $request->get( 'paginate' , 0 ) == 1 ? $request->get( 'per_page' , 10 ) : '*';
            $orderColumn = $request->get( 'order_column' ) ?? 'id';
            $orderType   = $request->get( 'order_type' ) ?? 'desc';

            return ProductionProcessResource::collection( ProductionProcess::with( 'setup' )
                                                                           ->where( 'status' , ProductionProcessStatus::COMPLETED )
                                                                           ->orderBy( $orderColumn , $orderType )->$method(
                    $methodValue
                ) );
        }

        /**
         * @throws Exception
         */
        public function store(StoreProductionProcessRequest $request)
        {
            $validated = $request->validated();

            $setup = ProductionSetup::with('item.rawMaterials')
                                    ->findOrFail($validated['setup_id']);

            $requested_quantity = $validated['quantity'];
            $limits = [];

            foreach ($setup->item->rawMaterials as $material) {

                $required_quantity = (float) $material->pivot->quantity;

                if ($required_quantity <= 0) {
                    return response()->json([
                        'status'  => false,
                        'message' => 'Invalid raw material quantity for ' . $material->name
                    ]);
                }

                $available_stock = (float) Stock::where('item_type', Ingredient::class)
                                                ->where('model_type', Ingredient::class)
                                                ->where('item_id', $material->id)
                                                ->sum('quantity');

                $limits[] = (int) floor($available_stock / $required_quantity);
            }

            if (empty($limits)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'No raw materials configured for this production setup.'
                ] );
            }

            $max_producible = min($limits);

            if ($requested_quantity > $max_producible) {
                return response()->json([
                    'status'  => false,
                    'message' => sprintf(
                        'Cannot produce %s. Maximum possible is %s based on available raw materials.',
                        number_format($requested_quantity),
                        number_format($max_producible)
                    ),
                ]);
            }

            $production_process = ProductionProcess::create($validated);

            activityLog('Created Production process for: ' . $production_process->setup->name);

            return response()->json([
                'status'  => true,
                'message' => 'Production process created successfully.'
            ]);
        }


        public function store1(StoreProductionProcessRequest $request)
        {
            $validated = $request->validated();
            $setup     = ProductionSetup::with( 'item.rawMaterials' )
                                        ->findOrFail( $validated[ 'setup_id' ] );

            $requested_quantity = $validated[ 'quantity' ];
            $limits             = [];

            foreach ( $setup->item->rawMaterials as $material ) {
                $required_quantity = $material->pivot->quantity;
                // Guard against invalid BOM data
                if ( $required_quantity <= 0 ) {
                    return response()->json( [
                        'status'  => FALSE ,
                        'message' => 'Invalid raw material quantity detected for ' . $material->name .
                            '. Please review the production setup.'
                    ] , 422 );
                }

                $available_stock = Stock::where( 'item_type' , Ingredient::class )
                                        ->where( 'model_type' , Ingredient::class )
                                        ->where( 'item_id' , $material->id )
                                        ->sum( 'quantity' );

                $limits[] = intdiv( $available_stock , $required_quantity );
            }

            if ( empty( $limits ) ) {
                return response()->json( [
                    'status'  => FALSE ,
                    'message' => 'No valid raw materials found for this production setup.'
                ] , 422 );
            }

            $max_producible = min( $limits );

            if ( $requested_quantity > $max_producible ) {
                return response()->json( [
                    'status'  => FALSE ,
                    'message' => sprintf(
                        'Cannot produce %s. Maximum possible is %s based on available raw materials.' ,
                        number_format( $requested_quantity ) ,
                        number_format( $max_producible )
                    ) ,
                ] , 422 );
            }

            $production_process = ProductionProcess::create( $validated );

            activityLog( 'Created Production process for: ' . $production_process->setup->name );

            return response()->json( [
                'status'  => TRUE ,
                'message' => 'Production process created successfully.'
            ] );
        }


        public function show(ProductionProcess $productionProcess)
        {
            return new ProductionProcessResource( $productionProcess );
        }

        public function update(UpdateProductionProcessRequest $request, ProductionProcess $productionProcess)
        {
            $validated = $request->validated();
            $productionProcess->update($validated + ['end_date' => now()]);
            if ($request->status != ProductionProcessStatus::COMPLETED) {
                activityLog('Updated Production process for : ' . $productionProcess->setup->name);
                return response()->json([
                    'status'  => true,
                    'message' => 'Production process updated successfully.'
                ]);
            }
            $raw_materials   = $productionProcess->setup->item->rawMaterials;
            $actual_quantity = (float) $productionProcess->actual_quantity;
            foreach ($raw_materials as $material) {
                $required_per_unit = (float) $material->pivot->quantity;
                if ($required_per_unit <= 0) {
                    return response()->json([
                        'status'  => false,
                        'message' => 'Invalid raw material quantity for ' . $material->name
                    ]);
                }
                $available_stock = (float) Stock::where('item_type', Ingredient::class)
                                                ->where('model_type', Ingredient::class)
                                                ->where('item_id', $material->id)
                                                ->sum('quantity');
                $total_required = $required_per_unit * $actual_quantity;
                if ($available_stock < $total_required) {
                    return response()->json([
                        'status'  => false,
                        'message' => sprintf(
                            'Insufficient stock for %s. Required: %s, Available: %s',
                            $material->name,
                            number_format($total_required),
                            number_format($available_stock)
                        )
                    ]);
                }
            }
            Stock::create([
                'model_type' => Item::class,
                'model_id'   => $productionProcess->setup->item->id,
                'item_type'  => Item::class,
                'item_id'    => $productionProcess->setup->item->id,
                'price'      => $productionProcess->setup->item->price,
                'quantity'   => $actual_quantity,
                'discount'   => 0,
                'tax'        => 0,
                'subtotal'   => 0,
                'total'      => $productionProcess->setup->item->price * $actual_quantity,
                'status'     => Status::ACTIVE
            ]);

            activityLog('Created Stock for Item : ' . $productionProcess->setup->item->name);
            $total_cost = $productionProcess->setup->item->rawMaterials()->sum('total');

            Item::where('id', $productionProcess->setup->item->id)
                ->update(['buying_price' => $total_cost]);
            foreach ($raw_materials as $ingredient) {
                $deduct_qty = (float) $ingredient->pivot->quantity * $actual_quantity;
                Stock::where('item_type', Ingredient::class)
                     ->where('model_type', Ingredient::class)
                     ->where('item_id', $ingredient->id)
                     ->decrement('quantity', $deduct_qty);
            }
            activityLog('Completed Production process for : ' . $productionProcess->setup->name);

            return response()->json([
                'status'  => true,
                'message' => 'Production completed successfully.'
            ]);
        }


        public function update1(UpdateProductionProcessRequest $request , ProductionProcess $productionProcess)
        {
            $productionProcess->update( $request->validated() + [ 'end_date' => now() ] );
            if ( $request->status == ProductionProcessStatus::COMPLETED ) {
                $raw_materials   = $productionProcess->setup->item->rawMaterials;
                $actual_quantity = $productionProcess->actual_quantity;

                foreach ( $raw_materials as $material ) {

                    $available_stock = Stock::where( 'item_type' , Ingredient::class )
                                            ->where( 'model_type' , Ingredient::class )
                                            ->where( 'item_id' , $material->id )
                                            ->sum( 'quantity' );

                    $required_per_unit = $material->pivot->quantity;
                    $total_required    = $required_per_unit * $actual_quantity;

                    if ( $available_stock < $total_required ) {
                        throw new \Exception(
                            'Insufficient stock for ingredient: ' . $material->name .
                            '. Required: ' . $total_required .
                            ', Available: ' . $available_stock ,
                            422
                        );
                    }

                    $stock      = Stock::create( [
                        'model_type' => Item::class ,
                        'model_id'   => $productionProcess->setup->item->id ,
                        'item_type'  => Item::class ,
                        'item_id'    => $productionProcess->setup->item->id ,
                        'price'      => $productionProcess->setup->item->price ,
                        'quantity'   => $actual_quantity ,
                        'discount'   => 0 ,
                        'tax'        => 0 ,
                        'subtotal'   => 0 ,
                        'total'      => $productionProcess->setup->item->price * $actual_quantity ,
                        'status'     => Status::ACTIVE
                    ] );
                    $total_cost = $productionProcess->setup->item->rawMaterials()->sum( 'total' );
                    Item::find( $productionProcess->setup->item->id )
                        ->update( [ 'buying_price' => $total_cost ] );

                    if ( $stock ) {
                        activityLog( 'Created Stock for Item : ' . $productionProcess->setup->item->name );
                    }
                    foreach ( $raw_materials as $ingredient ) {
                        $deduct_qty = $ingredient->pivot->quantity * $actual_quantity;

                        $stock = Stock::where( 'item_type' , Ingredient::class )
                                      ->where( 'model_type' , Ingredient::class )
                                      ->where( 'item_id' , $ingredient->id )
                                      ->first();

                        $stock?->decrement( 'quantity' , $deduct_qty );
                    }
                }
            }
            else {
                $productionProcess->update( $request->validated() );
                activityLog( 'Updated Production process for : ' . $productionProcess->setup->name );
            }
        }

        public function cancel(ProductionProcess $process)
        {
            $process->update( [ 'status' => ProductionProcessStatus::CANCELLED ] );
            activityLog( 'Cancelled Production process for : ' . $process->setup->name );
        }

        public function destroy(ProductionProcess $productionProcess)
        {
            $productionProcess->delete();
            activityLog( 'Deleted Production process for : ' . $productionProcess->setup->name );
        }
    }
