<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GeneralLedgers;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function Index(){
        return view('admin.report.item_report');

    }

    public function List(Request $request)
{
    $dateFrom = $request->input('date_from');
    $dateTo = $request->input('date_to');
    $productId = $request->input('product_name'); // dropdown sends product_id ideally

    // Purchases
    $purchases = DB::table('purchase_items as pi')
        ->join('purchases as pur', 'pi.purchase_id', '=', 'pur.id')
        ->join('products as p', 'pi.product_id', '=', 'p.id')
        ->selectRaw("
            pi.product_id,
            p.code as product_code,
            p.name as item_name,
            pur.invoice_no as invoice_no,
            pur.purchase_date as date,
            pi.quantity as P_qty,
            0 as S_qty,
            'Purchase' as form_name,
            1 as sort_type
        ");

    // Apply filters for purchases
    if ($dateFrom) {
        $purchases->whereDate('pur.purchase_date', '>=', $dateFrom);
    }
    if ($dateTo) {
        $purchases->whereDate('pur.purchase_date', '<=', $dateTo);
    }
    if ($productId) {
        $purchases->where('pi.product_id', $productId);
    }

    // Sales
    $sales = DB::table('sale_items as si')
        ->join('sales as s', 'si.sale_id', '=', 's.id')
        ->join('products as p', 'si.product_id', '=', 'p.id')
        ->selectRaw("
            si.product_id,
            p.code as product_code,
            p.name as item_name,
            s.invoice_no as invoice_no,
            s.sale_date as date,
            0 as P_qty,
            si.quantity as S_qty,
            'Sale' as form_name,
            2 as sort_type
        ");

    // Apply filters for sales
    if ($dateFrom) {
        $sales->whereDate('s.sale_date', '>=', $dateFrom);
    }
    if ($dateTo) {
        $sales->whereDate('s.sale_date', '<=', $dateTo);
    }
    if ($productId) {
        $sales->where('si.product_id', $productId);
    }

    // Union Purchases & Sales
    $transactions = $purchases->unionAll($sales);

    // Order properly: first by product, then by date, then purchases before sales
    $transactions = DB::query()
        ->fromSub($transactions, 't')
        ->orderBy('product_id')
        ->orderBy('date')
        ->orderBy('sort_type')   // Purchase before Sale
        ->orderBy('invoice_no')
        ->get();

    // Running balance per product
    $report = [];
    $balances = [];
    $srno = 1;

    foreach ($transactions as $row) {
        if (!isset($balances[$row->product_id])) {
            $balances[$row->product_id] = 0;
        }

        // Running balance
        $balances[$row->product_id] += $row->P_qty;
        $balances[$row->product_id] -= $row->S_qty;

        $report[] = [
            'srno' => $srno++,
            'product_code' => $row->product_code,
            'item_name' => $row->item_name,
            'invoice_no' => $row->invoice_no,
            'date' => $row->date,
            'P_qty' => $row->P_qty,
            'S_qty' => $row->S_qty,
            'balance_stock' => $balances[$row->product_id],
        ];
    }

    return response()->json([
        'status' => true,
        'data' => $report
    ]);
}


}







