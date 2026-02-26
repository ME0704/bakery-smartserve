<?php

    namespace App\Http\Controllers;

    use App\Exports\ExcelFileExport;
    use App\Http\Resources\ProductCategoryDepthTreeResource;
    use App\Models\ActivityLog;
    use App\Models\Expense;
    use App\Models\ExpenseCategory;
    use App\Models\User;
    use App\Traits\ApiResponse;
    use App\Traits\AuthUser;
    use Exception;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Log;
    use Illuminate\Support\Facades\Validator;
    use Maatwebsite\Excel\Facades\Excel;

    class ExpenseCategoryController extends Controller
    {
        use ApiResponse , AuthUser;

        public function index(Request $request)
        {
            $name = $request->name;
            $data = ExpenseCategory::tree()->depthFirst()->when($name , function ($query) use ($name) {
                $query->where('name' , 'like' , "%$name%");
            })->with('parent_category')
//              ->where('user_id' , $this->id())
                                   ->get();
            return $this->response(true , 'success' , data: $data);
        }

        public function depthTree()
        {
            try {
                return ProductCategoryDepthTreeResource::collection(ExpenseCategory::tree()->depthFirst()->with('parent_category')->where('user_id' , $this->id())->get());
            } catch ( Exception $exception ) {
                Log::info($exception->getMessage());
                throw new Exception($exception->getMessage() , 422);
            }
        }

        public function export()
        {
            try {
                $data = ExpenseCategory::where('user_id' , $this->id())->get('name');
                ActivityLog::create([
                    'user_id'   => Auth::user()->id ,
                    'user_type' => User::class ,
                    'action'    => "Exported Expense Categories to Excel" ,
                ]);
                return Excel::download(new ExcelFileExport($data , [ 'name' ]) , 'Expense_categories.xlsx');
            } catch ( Exception $exception ) {
                return $this->response(message: $exception->getMessage());
            }
        }

        public function expenseExport()
        {
//            try {
            $columns = [ 'name' , 'amount' , 'date' , 'category' , 'note' , 'paymentMethod' , 'paid' , 'paid_on' , 'referenceNo' ];
//                $data = Expense::with('category' , 'paymentMethod')->get($columns);
            $data = Expense::get($columns)->load([ 'expenseCategory' , 'expensePaymentMethod' ]);
            ActivityLog::create([
                'user_id'   => Auth::user()->id ,
                'user_type' => User::class ,
                'action'    => "Exported Expense to Excel" ,
            ]);
            return Excel::download(new ExcelFileExport($data->map(function (Expense $expense) {
                return [
                    'name'          => $expense->name ,
                    'amount'        => $expense->amount ,
                    'date'          => $expense->date ,
                    'category'      => isset($expense->expenseCategory) ? $expense->expenseCategory->name : '' ,
                    'note'          => $expense->note ?? '' ,
                    'paymentMethod' => isset($expense->expensePaymentMethod) ? $expense->expensePaymentMethod->name : '' ,
                    'paid'          => $expense->paid ,
                    'paid_on'       => $expense->paid_on ?? '' ,
                    'referenceNo'   => $expense->referenceNo ?? '' ,
                ];
            }) , $columns) , 'Expenses.xlsx');

//            } catch ( Exception $exception ) {
//                return $this->response(message: $exception->getMessage());
//            }
        }

        public function store(Request $request)
        {
            $request->merge([ 'user_id' => $this->id() , 'parent_id' => $request->parent_id == 'NULL' ? NULL : $request->parent_id ]);
            $validator = Validator::make($request->all() , [ 'name' => 'required' , 'user_id' => 'integer' ]);
            if ( $validator->fails() ) {
                return $this->response(message: $validator->errors()->first() , data: [ $validator->errors()->keys()[0] => $validator->errors()->first() ]);
            }
            $expense_category = ExpenseCategory::create($request->all());
            ActivityLog::create([
                'user_id'   => Auth::user()->id ,
                'user_type' => User::class ,
                'action'    => "Created $expense_category->name  Expense Category" ,
            ]);
            return $this->response(success: true , message: 'success' , data: $expense_category);
        }


        public function update(Request $request , ExpenseCategory $expenseCategory)
        {
            $validation = Validator::make($request->all() , [ 'name' => 'required' ]);
            if ( $validation->fails() ) {
                return $this->response(message: $validation->errors()->first());
            }
            $updated = $expenseCategory->update($validation->validated());
            if ( $updated ) {
                ActivityLog::create([
                    'user_id'   => Auth::user()->id ,
                    'user_type' => User::class ,
                    'action'    => "Updated $expenseCategory->name  Expense Category" ,
                ]);
                return $this->response(success: true , message: 'success' , data: $updated);
            } else {
                return $this->response(message: 'Updated failed');
            }
        }

        public function destroy(ExpenseCategory $expenseCategory)
        {
            $deleted = $expenseCategory->delete();
            if ( $deleted ) {
                ActivityLog::create([
                    'user_id'   => Auth::user()->id ,
                    'user_type' => User::class ,
                    'action'    => "Deleted $expenseCategory->name Expense Category" ,
                ]);
                return $this->response(success: true , message: 'success' , data: $deleted);
            } else {
                return $this->response(message: 'failed');
            }
        }
    }
