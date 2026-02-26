<?php

    namespace App\Http\Controllers\Admin;


    use App\Http\Requests\PaginateRequest;
    use App\Http\Requests\ProductVariationRequest;
    use App\Http\Resources\ProductVariationResource;
    use App\Http\Resources\SimpleProductVariationResource;
    use App\Models\Item;
    use App\Models\ItemVariation;
    use App\Services\ProductVariationService;
    use Exception;
    use Illuminate\Contracts\Foundation\Application;
    use Illuminate\Contracts\Routing\ResponseFactory;
    use Illuminate\Http\Request;
    use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
    use Illuminate\Http\Response;

    class ProductVariationController extends AdminController
    {
        private ProductVariationService $productVariationService;

        public function __construct(ProductVariationService $productVariationService)
        {
            parent::__construct();
            $this->productVariationService = $productVariationService;
            $this->middleware([ 'permission:products_show' ])->only('store' , 'update' , 'destroy' , 'show');
        }

        public function tree(Request $request , Item $product) : Response | Application | ResponseFactory
        {
            return response([ 'data' => $this->productVariationService->tree($request , $product) ]);
        }

        public function singleTree(Item $product) : Response | Application | ResponseFactory
        {
            return response([ 'data' => $this->productVariationService->singleTree($product) ]);
        }

        public function treeWithSelected(Request $request , Item $product) : Response | Application | ResponseFactory
        {
            return response([ 'data' => $this->productVariationService->treeWithSelected($request , $product) ]);
        }

        public function index(PaginateRequest $request , Item $product) : Response | AnonymousResourceCollection | Application | ResponseFactory
        {
            try {
                return ProductVariationResource::collection($this->productVariationService->list($request , $product));
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function store(ProductVariationRequest $request , Item $product) : Response | AnonymousResourceCollection | Application | ResponseFactory
        {
            try {
                return ProductVariationResource::collection($this->productVariationService->store($request , $product));
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function update(ProductVariationRequest $request , Item $product , ItemVariation $productVariation) :
        \Illuminate\Foundation\Application | Response | AnonymousResourceCollection | Application | ResponseFactory {
            try {
                return ProductVariationResource::collection($this->productVariationService->update($request , $product , $productVariation));
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function destroy(Item $product , ItemVariation $productVariation) : Response | Application | ResponseFactory
        {
            try {
                $this->productVariationService->destroy($product , $productVariation);
                return response('' , 202);
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function show(Item $product , ItemVariation $productVariation) : Response | ProductVariationResource | Application | ResponseFactory
        {
            try {
                return new ProductVariationResource($this->productVariationService->show($product , $productVariation));
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function initialVariation(Item $product) : \Illuminate\Foundation\Application | Response | AnonymousResourceCollection | Application | ResponseFactory
        {
            try {
                return SimpleProductVariationResource::collection($this->productVariationService->initialVariation($product));
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function childrenVariation(ItemVariation $productVariation) : \Illuminate\Foundation\Application | Response | AnonymousResourceCollection | Application | ResponseFactory
        {
            try {
                return SimpleProductVariationResource::collection($this->productVariationService->childrenVariation($productVariation));
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function ancestorsToString(ItemVariation $productVariation) : \Illuminate\Foundation\Application | Response | Application | ResponseFactory
        {
            try {
                return response([ 'data' => $this->productVariationService->ancestorsToString($productVariation) ] , 200);
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function ancestorsAndSelfId(ItemVariation $productVariation) : \Illuminate\Foundation\Application | Response | Application | ResponseFactory
        {
            try {
                return response([ 'data' => $this->productVariationService->ancestorsAndSelfId($productVariation) ] , 200);
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }
    }
