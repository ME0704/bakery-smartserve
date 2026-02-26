<?php

    namespace App\Exports;

    use App\Enums\Ask;
    use App\Http\Requests\PaginateRequest;
    use App\Libraries\AppLibrary;
    use App\Services\ItemService;
    use Illuminate\Support\Collection;
    use Maatwebsite\Excel\Concerns\FromCollection;
    use Maatwebsite\Excel\Concerns\ShouldAutoSize;
    use Maatwebsite\Excel\Concerns\WithHeadings;
    use Maatwebsite\Excel\Concerns\WithStyles;
    use PhpOffice\PhpSpreadsheet\Style\Border;
    use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

    class ItemsReportExport implements FromCollection , WithHeadings , ShouldAutoSize , WithStyles
    {

        public ItemService     $itemService;
        public PaginateRequest $request;

        public function __construct(ItemService $itemService , $request)
        {
            $this->itemService = $itemService;
            $this->request     = $request;
        }

        public function collection() : Collection
        {
            $itemsReportArray  = [];
            $itemsReportsArray = $this->itemService->list($this->request);
            $total             = 0;
            $total_profit      = 0;
            $total_earnings    = 0;
            foreach ( $itemsReportsArray as $item ) {
                $price              = $item->price;
                $overall_cost       = $item->overall_cost;
                $quantity           = array_sum($item->orders->pluck('quantity')->toArray());
                $total              += $quantity;
                $earnings           = $quantity * $price;
                $total_earnings     += $earnings;
                $totalCost          = $item->is_stockable == Ask::YES ? $quantity * $item->buying_price : $quantity * $overall_cost;
                $profit             = $earnings - $totalCost;
                $total_profit       += $profit;
                $itemsReportArray[] = [
                    $item->name ,
                    optional($item->category)->name ,
                    trans('itemType.' . $item->item_type) ,
                    number_format($quantity) , number_format($earnings) , number_format($profit)
                ];
            }
            $itemsReportArray[] = [
                trans('all.label.total') ,
                '' ,
                '' ,
                number_format($total) , AppLibrary::currencyAmountFormat($total_earnings) , AppLibrary::currencyAmountFormat($total_profit)
            ];
            return collect($itemsReportArray);
        }

        public function headings() : array
        {
            return [
                trans('all.label.name') ,
                trans('all.label.item_category_id') ,
                trans('all.label.item_type') ,
                'Quantity Sold' ,
                'Earnings' ,
                'Profit'
            ];
        }

        public function styles(Worksheet $sheet)
        {
            $highestColumn = $sheet->getHighestColumn();
            $highestRow    = $sheet->getHighestRow();
            $range         = "A1:{$highestColumn}{$highestRow}";

            $sheet->getStyle($range)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN ,
                        'color'       => [ 'argb' => '000000' ] ,
                    ] ,
                ] ,
            ]);

            $sheet->getStyle("A1:{$highestColumn}1")->applyFromArray([
                'font' => [ 'bold' => true , 'size' => 14 , ] ,
            ]);
            $sheet->getStyle("A{$highestRow}:${highestColumn}${highestRow}")->applyFromArray([
                'font' => [ 'bold' => true , 'size' => 14 , ] ,
            ]);
        }
    }
