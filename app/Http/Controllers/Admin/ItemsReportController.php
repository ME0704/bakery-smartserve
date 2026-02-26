<?php

    namespace App\Http\Controllers\Admin;

    use App\Exports\ItemsReportExport;
    use App\Http\Requests\PaginateRequest;
    use App\Http\Resources\ItemResource;
    use App\Services\ItemService;
    use App\Services\PdfExportService;
    use Exception;
    use Illuminate\Contracts\Foundation\Application;
    use Illuminate\Contracts\Routing\ResponseFactory;
    use Illuminate\Http\Request;
    use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
    use Illuminate\Http\Response;
    use Maatwebsite\Excel\Facades\Excel;
    use Symfony\Component\HttpFoundation\BinaryFileResponse;

    class ItemsReportController extends AdminController
    {

        private ItemService $itemService;

        public function __construct(ItemService $itemService)
        {
            parent::__construct();
            $this->itemService = $itemService;
            $this->middleware([ 'permission:items-report' ])->only('index' , 'export');
        }

        public function index(PaginateRequest $request) : Response | AnonymousResourceCollection | Application | ResponseFactory
        {
            try {
                return ItemResource::collection($this->itemService->itemReport($request));
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }

        public function exportItemReport(PaginateRequest $request)
        {
            $pdfExportService = new PdfExportService($this->itemService , $request);
            return $pdfExportService->exportItemReport();
        }

        public function export(PaginateRequest $request) : Response | BinaryFileResponse | Application | ResponseFactory
        {
            try {
                return Excel::download(new ItemsReportExport($this->itemService , $request) , 'Item-Report.xlsx');
            } catch ( Exception $exception ) {
                return response([ 'status' => false , 'message' => $exception->getMessage() ] , 422);
            }
        }
    }
