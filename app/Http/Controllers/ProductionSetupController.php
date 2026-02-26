<?php

    namespace App\Http\Controllers;

    use App\Http\Requests\StoreProductionSetupRequest;
    use App\Http\Requests\UpdateProductionSetupRequest;
    use App\Http\Resources\ProductionSetupResource;
    use App\Models\ProductionSetup;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;

    class ProductionSetupController extends Controller
    {
        public function index(Request $request)
        {
            $method      = $request->get( 'paginate' , 0 ) == 1 ? 'paginate' : 'get';
            $methodValue = $request->get( 'paginate' , 0 ) == 1 ? $request->get( 'per_page' , 10 ) : '*';
            $orderColumn = $request->get( 'order_column' ) ?? 'id';
            $orderType   = $request->get( 'order_type' ) ?? 'desc';
            return ProductionSetupResource::collection( ProductionSetup::with( 'item.rawMaterials' )->orderBy( $orderColumn , $orderType )->$method(
                $methodValue
            ) );
        }

        public function store(StoreProductionSetupRequest $request)
        {
            try {
                DB::transaction( function () use ($request) {
                    $productionSetup = ProductionSetup::create( [
                        'item_id'      => $request->validated()[ 'item_id' ] ,
                        'name'         => $request->validated()[ 'name' ] ,
                        'overall_cost' => $request->validated()[ 'overall_cost' ] ,
                    ] );
                    activityLog( 'Created Production setup: ' . $productionSetup->name );
                    if ( $request->ingredients ) {
                        $syncData = [];
                        foreach ( $request->ingredients as $ingredient ) {
                            $syncData[ $ingredient[ 'ingredient_id' ] ] = [
                                'quantity'     => $ingredient[ 'quantity' ] ,
                                'buying_price' => $ingredient[ 'buying_price' ] ,
                                'total'        => $ingredient[ 'total' ] ,
                                'setup_id'     => $productionSetup->id ,
                            ];
                        }
                        $productionSetup->item->rawMaterials()->syncWithoutDetaching( $syncData );
                        activityLog( 'Created Ingredients for Production process: ' . $productionSetup->name );
                    }
                } , 5 );
                return response( [ 'status' => TRUE , 'message' => 'Production setup created successfully' ] );
            } catch ( \Exception $e ) {
                return response( [ 'status' => FALSE , 'message' => $e->getMessage() ] , $e->getCode() );
            }
        }

        public function update(UpdateProductionSetupRequest $request , ProductionSetup $productionSetup)
        {
            $productionSetup->update( [
                'item_id' => $request->validated()[ 'item_id' ] ,
                'name'    => $request->validated()[ 'name' ] ,
            ] );
            activityLog( 'Updated Production setup: ' . $productionSetup->name );
            if ( $request->ingredients ) {
                $syncData = [];
                foreach ( $request->ingredients as $ingredient ) {
                    $syncData[ $ingredient[ 'ingredient_id' ] ] = [
                        'quantity'     => $ingredient[ 'quantity' ] ,
                        'buying_price' => $ingredient[ 'buying_price' ] ,
                        'total'        => $ingredient[ 'total' ] ,
                        'setup_id'     => $productionSetup->id ,
                    ];
                }
                $productionSetup->item->rawMaterials()->syncWithoutDetaching( $syncData );
                activityLog( 'Created Ingredients for Production process: ' . $productionSetup->name );
            }
//            $productionSetup->item->rawMaterials()->sync( $request->validated()[ 'ingredients' ] );
            return response( [ 'status' => TRUE , 'message' => 'Production setup updated successfully' ] );
        }

        public function destroy(ProductionSetup $productionSetup)
        {
            $productionSetup->delete();
            activityLog( 'Deleted Production setup: ' . $productionSetup->name );
        }
    }
