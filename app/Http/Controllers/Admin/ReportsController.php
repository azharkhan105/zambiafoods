<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PDF;
use App\Models\OrderModel;
use App\Models\OrderDetailsModel;
use App\Models\CustomerModel;
use App\Models\ProductModel;
use App\Models\PackingModel;
use Illuminate\Support\Facades\DB;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Illuminate\Support\Facades\Response;


class ReportsController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle   = 'All Reports';
        $customer_id = [];
        $final_data  = [];
        $customer_order_data=[];
        $customer_data = [];
        $from_date = '';
        $to_date  = '';
        if(!empty($request->submitButton) && $request->submitButton=='submit'){
            $from_date = $request->from_date;
            $search_date = date('Y-m-d', strtotime($from_date . ' -1 day'));
            $to_date = $request->to_date;
            $data = ProductModel::select('products.*','packing.id as packing_id','packing.size','customers.name as customer_name', 'customers.id as customer_id', 'order_details.quantity')
                ->leftJoin('product_packing', 'products.id', '=', 'product_packing.product_id')
                ->leftJoin('packing', 'packing.id', '=', 'product_packing.packing_id')
                /*->leftJoin("order_details",function($join) use ($from_date, $to_date) {
                    $join->on('order_details.product_id', '=', 'products.id')
                    ->on('order_details.packing_id', '=', DB::raw('packing.id'));
                })*/
                ->leftJoin("order_details",function($join) use ($search_date) {
                    $join->on('order_details.product_id', '=', 'products.id')
                    ->on('order_details.packing_id', '=', DB::raw('packing.id'))
                    ->whereBetween(DB::raw("DATE(order_details.created_at)"), [$search_date, $search_date]);
                })
                // ->leftJoin('orders', 'orders.id', '=', 'order_details.order_id')
                ->leftJoin('orders', function ($join) use ($search_date) {
                    $join->on('orders.id', '=', 'order_details.order_id')
                    ->whereBetween(DB::raw("DATE(orders.created_at)"), [$search_date, $search_date]);
                })
                ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
                /*->where(function($query) use ($from_date) {
                    $query->whereBetween('orders.order_date', [$from_date, $from_date])
                          ->orWhereNull('orders.order_date'); // allows products with no orders
                })*/
                ->orderBy('products.id','ASC')
                ->get()->toArray();
            //echo '<pre>'; print_r($customer_id); exit;
            if(count($data)>0){

                foreach($data as $d){ 
                    $final_data[$d['id']]['product_id']=$d['id'];
                    $final_data[$d['id']]['name']=$d['name'];
                    $final_data[$d['id']]['size']=$d['size'];
                    $final_data[$d['id']]['quantity']=isset($final_data[$d['id']]['quantity'])?$final_data[$d['id']]['quantity']+$d['quantity']:$d['quantity'];
                }

                foreach($data as $d){ 
                    $customer_data[$d['customer_id']]['id']   = $d['customer_id'];
                    $customer_data[$d['customer_id']]['name'] = $d['customer_name'];
                    $customer_data[$d['customer_id']]['products'][$d['id']]['quantity'][] = $d['quantity'];
                    $customer_data[$d['customer_id']]['products'][$d['id']]['name'] = $d['name'];
                }
                //echo '<pre>'; print_r($customer_data); exit;
            }
            // echo '<pre>'; print_r($final_data);
            // echo '<pre>'; print_r($customer_data); exit;
            // dd($final_data, $customer_order_data);
        }
        return view('admin.report.list', compact('pageTitle', 'final_data', 'customer_data', 'from_date', 'to_date'));
    }

    /*public function reportsGenerate(Request $request){
        $pageTitle   = 'All Reports';
        $customer_id = [];
        $final_data  = [];
        $customer_order_data=[];
        $customer_data = [];
        if(!empty($request->from_date) && !empty($request->to_date)){
            $from_date = $request->from_date;
            $to_date = $request->to_date;
            $data = ProductModel::select('products.*','packing.id as packing_id','packing.size','customers.name as customer_name', 'customers.id as customer_id', 'order_details.quantity')
                ->leftJoin('product_packing', 'products.id', '=', 'product_packing.product_id')
                ->leftJoin('packing', 'packing.id', '=', 'product_packing.packing_id')
                ->leftJoin("order_details",function($join) use ($from_date, $to_date) {
                    $join->on('order_details.product_id', '=', 'products.id')
                    ->on('order_details.packing_id', '=', DB::raw('packing.id'))
                    ->whereBetween(DB::raw("DATE(order_details.created_at)"), [$from_date, $to_date]);
                })
                // ->leftJoin('orders', 'orders.id', '=', 'order_details.order_id')
                ->leftJoin('orders', function ($join) use ($from_date, $to_date) {
                    $join->on('orders.id', '=', 'order_details.order_id')
                    ->whereBetween(DB::raw("DATE(orders.created_at)"), [$from_date, $to_date]);
                })
                ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
                ->orderBy('products.id','ASC')
                ->get()->toArray();
            if(count($data)>0){

                foreach($data as $d){ 
                    $final_data[$d['id']]['product_id']=$d['id'];
                    $final_data[$d['id']]['name']=$d['name'];
                    $final_data[$d['id']]['quantity']=isset($final_data[$d['id']]['quantity'])?$final_data[$d['id']]['quantity']+$d['quantity']:$d['quantity'];
                }

                foreach($data as $d){ 
                    $customer_data[$d['customer_id']]['id']         = $d['customer_id'];
                    $customer_data[$d['customer_id']]['name'] = $d['customer_name'];
                    $customer_data[$d['customer_id']]['products'][$d['id']]['quantity'][] = $d['quantity'];
                    $customer_data[$d['customer_id']]['products'][$d['id']]['name'] = $d['name'];
                }
            }
        }
        //return view('admin.report.generate', compact('pageTitle', 'final_data', 'customer_data'));
        $pdf = PDF::loadView('admin.report.generate', compact('pageTitle', 'final_data', 'customer_data'));
        // (Optional) Setup the paper size and orientation
        $pdf->set_option('isRemoteEnabled', TRUE);
        // $pdf->setPaper('A4', 'landscape');
        $pdf->setPaper('A4', 'portrait');
        // Render the HTML as PDF
        $pdf->render();
        return $pdf->download('order_report.pdf');
    }*/

    public function reportsGenerate(Request $request){
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $spreadsheet->getDefaultStyle()->getFont()->setSize(7);
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        
        $pageTitle   = 'All Reports';
        $customer_id = [];
        $final_data  = [];
        $customer_order_data=[];
        $customer_data = [];
        $from_date = '';
        $to_date  = '';
        if(!empty($request->from_date)){
            $from_date = $request->from_date;
            $page = $request->page;
            $search_date = date('Y-m-d', strtotime($from_date . ' -1 day'));
            // $to_date = $request->to_date;
            $data = ProductModel::select('products.*','packing.id as packing_id','packing.size','customers.name as customer_name', 'customers.id as customer_id', 'order_details.quantity')
                ->leftJoin('product_packing', 'products.id', '=', 'product_packing.product_id')
                ->leftJoin('packing', 'packing.id', '=', 'product_packing.packing_id')
                ->leftJoin("order_details",function($join) use ($search_date) {
                    $join->on('order_details.product_id', '=', 'products.id')
                    ->on('order_details.packing_id', '=', DB::raw('packing.id'))
                    ->whereBetween(DB::raw("DATE(order_details.created_at)"), [$search_date, $search_date]);
                })
                /*->leftJoin("order_details",function($join) use ($from_date) {
                    $join->on('order_details.product_id', '=', 'products.id')
                    ->on('order_details.packing_id', '=', DB::raw('packing.id'));
                })*/
                // ->leftJoin('orders', 'orders.id', '=', 'order_details.order_id')
                ->leftJoin('orders', function ($join) use ($search_date) {
                    $join->on('orders.id', '=', 'order_details.order_id')
                    ->whereBetween(DB::raw("DATE(orders.created_at)"), [$search_date, $search_date]);
                })
                ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
                
                /*->where(function($query) use ($from_date, $to_date) {
                    $query->whereBetween('orders.order_date', [$from_date, $to_date])
                          ->orWhereNull('orders.order_date'); // allows products with no orders
                })*/
                ->orderBy('products.id','ASC')
                ->get()->toArray();
        

            if(count($data)>0){
                foreach($data as $d){ 
                    $final_data[$d['id']]['product_id']=$d['id'];
                    $final_data[$d['id']]['name']=$d['name'];
                    $final_data[$d['id']]['size']=$d['size'];
                    $final_data[$d['id']]['quantity']=isset($final_data[$d['id']]['quantity'])?$final_data[$d['id']]['quantity']+$d['quantity']:$d['quantity'];
                }
                
                //echo "<pre>";print_r($final_data);

                foreach($data as $d){ 
                    $customer_data[$d['customer_id']]['id']         = $d['customer_id'];
                    $customer_data[$d['customer_id']]['name'] = $d['customer_name'];
                    $customer_data[$d['customer_id']]['products'][$d['id']]['quantity'][] = $d['quantity'];
                    $customer_data[$d['customer_id']]['products'][$d['id']]['name'] = $d['name'];
                }
                
                //echo "<pre>";print_r($customer_data);
            
                $header = ['ZAMBIA FOODS'];
                $product_name = array_column($final_data, 'name');
                //$header_product = array_merge($header, $product_name);
                $final_data_keys = array_keys($final_data);
                
                if ($page == 1) {
                    $sliced_products = array_slice($product_name, 0, 30); // First 30 products
                    $sliced_keys = array_slice($final_data_keys, 0, 30);
                } else {
                    $sliced_products = array_slice($product_name, 30); // Remaining products
                    $sliced_keys = array_slice($final_data_keys, 30);
                }
                
                // Add space before product names
                $sliced_products = array_map(function($name) {
                    return ' ' . $name;
                }, $sliced_products);

                $header_product = array_merge($header, $sliced_products);
                //echo "<pre>";print_r($header_product); exit;
                
                // Set header row
                $sheet->getRowDimension(1)->setRowHeight(100);
                $sheet->fromArray($header_product, null, 'A1');
                $column = 'A';
                $sheet->getColumnDimension('A')->setAutoSize(true);
                foreach ($header_product as $value) {
                    if($column!='A'){
                        $sheet->getStyle("{$column}1")->getAlignment()
                            ->setTextRotation(90) // Rotate text 90 degrees (bottom to top)
                            ->setVertical(Alignment::VERTICAL_BOTTOM)
                            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                            
                            $sheet->getColumnDimension($column)->setWidth(4);
                    }
                    $column++;
                }

                $data_array = [];
                $order_date = [$from_date];
                $product_size = [];
                //$product_size = array_column($final_data, 'size');
                //$data_array[] = array_merge($order_date, $product_size);
                
                // foreach ($sliced_keys as $key) {
                //     $product_size[] = $final_data[$key]['size'];
                // }
                
                $startColumn = 'B'; // assuming first value goes to B2
                $startRow = 2;
                foreach ($sliced_keys as $index => $key) {
                    $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 2); // +2 since A is column 1
                    $cell = $column . $startRow;
                
                    $sheet->setCellValue($cell, $final_data[$key]['size']);
                
                    // Reduce font size for this cell
                    $sheet->getStyle($cell)->getFont()->setSize(6); // adjust as needed
                }

                $data_array[] = array_merge($order_date, $product_size);

                $rowIndex = 3;
                foreach($customer_data as $customer){
                    $row_data = [];
                    if($customer['name']!=''){
                        $row_data[] = $customer['name'];    
                        // foreach($final_data as $key => $product){
                        //     $row_data[] = isset($customer['products'][$key])?array_sum($customer['products'][$key]['quantity']):'0';
                        // }
                        
                        $itemTotal=0;
                        foreach ($sliced_keys as $key) {
                            $count = isset($customer['products'][$key]) ? array_sum($customer['products'][$key]['quantity']): '';
                            $row_data[] = $count;
                            //$itemTotal = $itemTotal+$count;
                            $itemTotal += $count ? $count : 0;
                        }
                        
                        $row_data[]=$itemTotal;
                        $data_array[] = $row_data;
                        
                        // Get the column letter of the last value (itemTotal)
                        $lastColIndex = count($row_data);
                        $lastColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($lastColIndex);
                        
                        // Reduce column width
                        $sheet->getColumnDimension($lastColLetter)->setWidth(4); // Adjust width as needed
                        
                        // $sheet->getStyle('A' . $rowIndex)->getFont()->setSize(6);
                        $rowIndex++;
                    }
                }
                

                $total_data[] = 'Total';
                // foreach($final_data as $product){
                //     $total_data[] = !empty($product['quantity'])?$product['quantity']:'0';
                // }
                
                foreach ($sliced_keys as $key) {
                    $total_data[] = !empty($final_data[$key]['quantity'])? $final_data[$key]['quantity']: '0';
                }

                $data_array[] = $total_data;

                // Fill data starting from row 2
                $sheet->fromArray($data_array, null, 'A2');
            }
        }

        // Define border style
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];

        // Apply the style to a cell range
        //$sheet->getStyle('A1:KG2')->applyFromArray($styleArray);
        
        $lastColumn = $sheet->getHighestColumn();
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A1:{$lastColumn}{$lastRow}")->applyFromArray($styleArray);


        // Create writer
        $writer = new Xlsx($spreadsheet);
        $sheet->rangeToArray('1:1', null, true, true, true)[1];
        $filename = 'order_export.xlsx';

        // Save to a temporary file
        $temp_file = tempnam(sys_get_temp_dir(), $filename);
        $writer->save($temp_file);

        return response()->download($temp_file, $filename)->deleteFileAfterSend(true);
    }
    
    public function reportsGenerateOld(Request $request){
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $pageTitle   = 'All Reports';
        $customer_id = [];
        $final_data  = [];
        $customer_order_data=[];
        $customer_data = [];
        $from_date = '';
        $to_date  = '';
        if(!empty($request->from_date)){
            $from_date = $request->from_date;
            $search_date = date('Y-m-d', strtotime($from_date . ' -1 day'));
            // $to_date = $request->to_date;
            $data = ProductModel::select('products.*','packing.id as packing_id','packing.size','customers.name as customer_name', 'customers.id as customer_id', 'order_details.quantity')
                ->leftJoin('product_packing', 'products.id', '=', 'product_packing.product_id')
                ->leftJoin('packing', 'packing.id', '=', 'product_packing.packing_id')
                ->leftJoin("order_details",function($join) use ($search_date) {
                    $join->on('order_details.product_id', '=', 'products.id')
                    ->on('order_details.packing_id', '=', DB::raw('packing.id'))
                    ->whereBetween(DB::raw("DATE(order_details.created_at)"), [$search_date, $search_date]);
                })
                /*->leftJoin("order_details",function($join) use ($from_date) {
                    $join->on('order_details.product_id', '=', 'products.id')
                    ->on('order_details.packing_id', '=', DB::raw('packing.id'));
                })*/
                // ->leftJoin('orders', 'orders.id', '=', 'order_details.order_id')
                ->leftJoin('orders', function ($join) use ($search_date) {
                    $join->on('orders.id', '=', 'order_details.order_id')
                    ->whereBetween(DB::raw("DATE(orders.created_at)"), [$search_date, $search_date]);
                })
                ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
                
                /*->where(function($query) use ($from_date, $to_date) {
                    $query->whereBetween('orders.order_date', [$from_date, $to_date])
                          ->orWhereNull('orders.order_date'); // allows products with no orders
                })*/
                ->orderBy('products.id','ASC')
                ->get()->toArray();
        

            if(count($data)>0){
                foreach($data as $d){ 
                    $final_data[$d['id']]['product_id']=$d['id'];
                    $final_data[$d['id']]['name']=$d['name'];
                    $final_data[$d['id']]['size']=$d['size'];
                    $final_data[$d['id']]['quantity']=isset($final_data[$d['id']]['quantity'])?$final_data[$d['id']]['quantity']+$d['quantity']:$d['quantity'];
                }

                foreach($data as $d){ 
                    $customer_data[$d['customer_id']]['id']         = $d['customer_id'];
                    $customer_data[$d['customer_id']]['name'] = $d['customer_name'];
                    $customer_data[$d['customer_id']]['products'][$d['id']]['quantity'][] = $d['quantity'];
                    $customer_data[$d['customer_id']]['products'][$d['id']]['name'] = $d['name'];
                }
            
                $header = ['ZAMBIA FOODS'];
                $product_name = array_column($final_data, 'name');
                $header_product = array_merge($header, $product_name);

                // Set header row
                $sheet->fromArray($header_product, null, 'A1');
                $column = 'A';
                foreach ($header_product as $value) {
                    if($column!='A'){
                        $sheet->getStyle("{$column}1")->getAlignment()
                            ->setTextRotation(90) // Rotate text 90 degrees (bottom to top)
                            ->setVertical(Alignment::VERTICAL_BOTTOM)
                            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                            
                            $sheet->getColumnDimension($column)->setWidth(3);
                    }
                    $column++;
                }

                $data_array = [];
                
                $order_date = [$from_date];
                $product_size = array_column($final_data, 'size');
                $data_array[] = array_merge($order_date, $product_size);


                foreach($customer_data as $customer){
                    $row_data = [];
                    if($customer['name']!=''){
                        $row_data[] = $customer['name'];    
                        foreach($final_data as $key => $product){
                            $row_data[] = isset($customer['products'][$key])?array_sum($customer['products'][$key]['quantity']):'0';
                        }
                        $data_array[] = $row_data;
                    }
                }

                $total_data[] = 'Total';
                foreach($final_data as $product){
                    $total_data[] = !empty($product['quantity'])?$product['quantity']:'0';
                }
                $data_array[] = $total_data;

                // Fill data starting from row 2
                $sheet->fromArray($data_array, null, 'A2');
            }
        }

        // Define border style
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];

        // Apply the style to a cell range
        $sheet->getStyle('A1:KG2')->applyFromArray($styleArray);


        // Create writer
        $writer = new Xlsx($spreadsheet);
        $sheet->rangeToArray('1:1', null, true, true, true)[1];
        $filename = 'order_export.xlsx';

        // Save to a temporary file
        $temp_file = tempnam(sys_get_temp_dir(), $filename);
        $writer->save($temp_file);

        return response()->download($temp_file, $filename)->deleteFileAfterSend(true);
    }
}
