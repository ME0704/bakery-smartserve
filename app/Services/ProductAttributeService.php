<?php

    namespace App\Services;


    use App\Http\Requests\PaginateRequest;
    use App\Http\Requests\ProductAttributeRequest;
    use App\Libraries\QueryExceptionLibrary;
    use App\Models\ItemAttribute;
    use Exception;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Log;

    class ProductAttributeService
    {
        public object   $productAttribute;
        protected array $productAttributeFilter = [
            'name' ,
        ];

        /**
         * @throws Exception
         */
        public function list(PaginateRequest $request)
        {
            try {
                $requests    = $request->all();
                $method      = $request->get('paginate' , 0) == 1 ? 'paginate' : 'get';
                $methodValue = $request->get('paginate' , 0) == 1 ? $request->get('per_page' , 10) : '*';
                $orderColumn = $request->get('order_column') ?? 'id';
                $orderType   = $request->get('order_type') ?? 'desc';

                return ItemAttribute::with([ 'productAttributeOptions' ])->where(function ($query) use ($requests) {
                    foreach ( $requests as $key => $request ) {
                        if ( in_array($key , $this->productAttributeFilter) ) {
                            $query->where($key , 'like' , '%' . $request . '%');
                        }
                    }
                })->orderBy($orderColumn , $orderType)->$method(
                    $methodValue
                );
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }

        /**
         * @throws Exception
         */
        public function store(ProductAttributeRequest $request) : object
        {
            try {
                DB::transaction(function () use ($request) {
                    $this->productAttribute = ItemAttribute::create($request->validated());
                });
                return $this->productAttribute;
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                DB::rollBack();
                throw new Exception($exception->getMessage() , 422);
            }
        }

        /**
         * @throws Exception
         */
        public function update(ProductAttributeRequest $request , ItemAttribute $productAttribute) : ItemAttribute
        {
            try {
                DB::transaction(function () use ($request , $productAttribute) {
                    $productAttribute->update($request->validated());
                });
                return $productAttribute;
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                DB::rollBack();
                throw new Exception($exception->getMessage() , 422);
            }
        }

        /**
         * @throws Exception
         */
        public function destroy(ItemAttribute $productAttribute) : void
        {
            try {
                DB::transaction(function () use ($productAttribute) {
                    $productAttribute->delete();
                });
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                DB::rollBack();
                throw new Exception(QueryExceptionLibrary::message($exception) , 422);
            }
        }

        /**
         * @throws Exception
         */
        public function show(ItemAttribute $productAttribute) : ItemAttribute
        {
            try {
                return $productAttribute;
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }
    }
