<?php

    namespace App\Services;

    use App\Enums\Ask;
    use App\Enums\ItemType;
    use App\Http\Requests\PaginateRequest;
    use App\Libraries\AppLibrary;
    use App\Models\Item;
    use App\Models\Order;
    use App\Models\ThemeSetting;
    use Exception;
    use Smartisan\Settings\Facades\Settings;
    use Spatie\Browsershot\Browsershot;

    class PdfExportService
    {
        public ItemService     $itemService;
        public PaginateRequest $request;

        public function __construct(ItemService $itemService , $request)
        {
            $this->itemService = $itemService;
            $this->request     = $request;
        }

        public function exportItemReport()
        {

            try {
                $html = $this->renderHtml();

                $pdfContent = Browsershot::html( $html )
                                         ->showBackground()
                                         ->margins( 10 , 10 , 10 , 10 )
                                         ->format( 'A4' );

                if ( ! config( 'app.dev' ) ) {
                    $pdfContent->setChromePath( config( 'app.chrome_path' ) );
                }

                $stream = TRUE;
                if ( $stream ) {
                    return response( $pdfContent->pdf() , 200 , [
                        'Content-Type'        => 'application/pdf' ,
                        'Content-Disposition' => "inline; filename=Item Report.pdf" ,
                    ] );
                }

                return response( $pdfContent->pdf() , 200 , [
                    'Content-Type'        => 'application/pdf' ,
                    'Content-Disposition' => "attachment; filename='Item Report.pdf'" ,
                ] );

            } catch ( Exception $exception ) {
                return response( [ 'status' => FALSE , 'message' => $exception->getMessage() ] , 422 );
            }
        }

        public function renderHtml() : string | null
        {
            try {
                $data              = [];
                $itemsReportsArray = $this->itemService->exportItemReport( $this->request );
                $total             = 0;
                $total_profit      = 0;
                $total_earnings    = 0;
                foreach ( $itemsReportsArray as $item ) {
                    $price          = $item->price;
                    $overall_cost   = $item->overall_cost;
                    $quantity       = array_sum( $item->orders->pluck( 'quantity' )->toArray() );
                    $total          += $quantity;
                    $earnings       = $quantity * $price;
                    $total_earnings += $earnings;
                    $totalCost      = $item->is_stockable == Ask::YES ? $quantity * $item->buying_price : $quantity * $overall_cost;
                    $profit         = $earnings - $totalCost;
                    $total_profit   += $profit;
                    $data[]         = [
                        'data' => [
                            'name'     => $item->name ,
                            'category' => optional( $item->category )->name ,
                            'type'     => $item->item_type == ItemType::FOOD ? 'Food' : 'Beverage' ,
                            'quantity' => number_format( $quantity ) ,
                            'earnings' => number_format( $earnings ) ,
                            'profit'   => number_format( $profit )
                        ]
                    ];
                }

                $overview = [
                    'total'          => number_format( $total ) ,
                    'total_earnings' => AppLibrary::currencyAmountFormat( $total_earnings ) ,
                    'total_profit'   => AppLibrary::currencyAmountFormat( $total_profit ) ,
                    'company'        => (object) Settings::group( 'company' )->all() ,
                    'items'          => Item::count() ,
                    'logo'           => ThemeSetting::where( [ 'key' => 'theme_logo' ] )->first()->logo ,
                ];
                if ( isset( $this->request[ 'from_date' ] ) && isset( $this->request[ 'to_date' ] ) ) {
                    $first_date = date( 'M j' , strtotime( $this->request[ 'from_date' ] ) );
                    $last_date  = date( 'M j, Y' , strtotime( $this->request[ 'to_date' ] ) );
                }
                else {
                    $first_date = Order::first()?->created_at?->format( 'M j' );
                    $last_date  = Order::latest()->first()?->created_at?->format( 'M j, Y' );
                }
                $overview[ 'from' ]     = $first_date;
                $overview[ 'to' ]       = $last_date;
                $overview[ 'currency' ] = Settings::group( 'site' )->get( 'site_default_currency_symbol' );
                return view( 'report' , [ 'overview' => $overview , 'data' => $data ] )->render();
            } catch ( Exception $exception ) {
                info( $exception->getMessage() );
                return NULL;
            } catch ( \Throwable $e ) {
                info( $e->getMessage() );
                return NULL;
            }
        }
    }
