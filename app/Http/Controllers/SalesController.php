<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GeneralLedgers;
use App\Models\GroupMaster;
use App\Models\Sales;
use App\Models\SalesItems;
use App\Models\Sales as ModelsSales;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SalesController extends Controller
{
    public function Index(){
        $groups = GroupMaster::with('ledgers')->get();
        return view('admin.finance.sale.index',compact('groups'));
    }
    /**
     * Add a sale
     */
    public function Add(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'sale.company_id' => 'required|exists:company,id',
                'sale.invoice_no' => 'required|string|max:255|unique:sales,invoice_no',
                'sale.sale_date' => 'required|date',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|numeric|min:1',
                'items.*.price' => 'required|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json(['status'=>false,'message'=>$validator->errors()->first(),'errors'=>$validator->errors()], 422);
            }

            DB::beginTransaction();

            $sale = Sales::create($request->sale);

            foreach ($request->items as $item) {
                // dd($item['tax_percent']);
                SalesItems::create([
                    'sale_id' => $sale->id,
                    'product_id'  => $item['product_id'],
                    'code'        => $item['code'] ?? null,
                    'quantity'    => $item['quantity'],
                    'price'       => $item['price'],
                    'tax_percent' => $item['tax_percent'],
                    'discount_percent' => $item['discount_percent'] ?? 0,
                    'line_total'  => $item['line_total'] ?? 0,
                ]);
            }

            // Create General Ledger Entries from payments
            if(isset($request->payments)) {
                foreach($request->payments as $payment){
                    if(empty($payment['amount']) || $payment['amount'] <= 0) continue;

                    GeneralLedgers::create([
                        'serialNo'     => uniqid('GL-'),
                        'txn_date'     => $sale->sale_date,
                        'customer_id'  => $sale->company_id,
                        'customer_no'  => $sale->company_id,
                        'group_code'   => $payment['group_code'] ?? 'PAYMENTS',
                        'ledger_code'  => $payment['ledger_code'] ?? $payment['method'],
                        'form_name'    => 'Sale',
                        'reference_no' => $sale->id,
                        'txn_type'     => 'Dr', // adjust if CR needed
                        'txn_amount'   => $payment['amount'],
                        'entryMode'    => 'manual',
                        'narration'    => 'Payment via ' . $payment['method'] . ' for Invoice ' . $sale->invoice_no,
                        'updatedBy'    =>  1,
                        'financial_Id' => 1,
                        'branch_Id'    => 1,
                    ]);
                }
            }

            DB::commit();

            return response()->json(['status'=>true,'message'=>'Sale added successfully','data'=>$sale]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status'=>false,'message'=>$e->getMessage(),'errors'=>$e], 500);
        }
    }

    public function Edit(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'sale.id' => 'required|exists:sales,id',
                'sale.company_id' => 'required|exists:company,id',
                'sale.invoice_no' => 'required|string|max:255',
                'sale.sale_date' => 'required|date',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|numeric|min:1',
                'items.*.price' => 'required|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json(['status'=>false,'message'=>$validator->errors()->first(),'errors'=>$validator->errors()], 422);
            }

            DB::beginTransaction();

            $sale = ModelsSales::findOrFail($request->sale['id']);
            $sale->update($request->sale);

            SalesItems::where('sale_id', $sale->id)->delete();
            foreach ($request->items as $item) {
                SalesItems::create([
                    'sale_id' => $sale->id,
                    'product_id'  => $item['product_id'],
                    'code'        => $item['code'] ?? null,
                    'quantity'    => $item['quantity'],
                    'price'       => $item['price'],
                    'tax_percent' => $item['tax_percent'] ?? 0,
                    'discount_percent' => $item['discount_percent'] ?? 0,
                    'line_total'  => $item['line_total'] ?? 0,
                ]);
            }

            GeneralLedgers::where('reference_no', $sale->id)
                          ->where('form_name', 'Sale')
                          ->delete();

            if(isset($request->payments)) {
                foreach($request->payments as $payment){
                    if(empty($payment['amount']) || $payment['amount'] <= 0) continue;

                    GeneralLedgers::create([
                        'serialNo'     => uniqid('GL-'),
                        'txn_date'     => $sale->sale_date,
                        'customer_id'  => $sale->company_id,
                        'customer_no'  => $sale->company_id,
                        'group_code'   => $payment['group_code'] ?? 'PAYMENTS',
                        'ledger_code'  => $payment['ledger_code'] ?? $payment['method'],
                        'form_name'    => 'Sale',
                        'reference_no' => $sale->id,
                        'txn_type'     => 'Dr', // adjust if CR needed
                        'txn_amount'   => $payment['amount'],
                        'entryMode'    => 'manual',
                        'narration'    => 'Payment via ' . $payment['method'] . ' for Invoice ' . $sale->invoice_no,
                        'updatedBy'    =>  1,
                        'financial_Id' => 1,
                        'branch_Id'    => 1,
                    ]);
                }
            }

            DB::commit();

            return response()->json(['status'=>true,'message'=>'Sales updated successfully','data'=>$sale]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status'=>false,'message'=>$e->getMessage(),'errors'=>$e], 500);
        }
    }

    /**
     * Delete a purchase
     */
    public function Delete(Request $request)
    {
        try {
            $purchase = Sales::findOrFail($request->purchase['id']);
            DB::beginTransaction();
            $purchase->delete();

            GeneralLedgers::where('reference_no', $purchase->id)
                          ->where('form_name', 'Purchase')
                          ->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Purchase deleted successfully',
            ]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'errors' => $e,
            ], 500);
        }
    }

    /**
     * List all purchases
     */
    public function List()
    {
        try {
            $sales = Sales::with(['company', 'items','payments'])
                ->latest()
                ->get();

            $list = $sales->map(function($sale, $index) {

                $paid = $sale->payments->sum('txn_amount');

                return [
                    'sr_no'             => $index + 1,
                    'id'                => $sale->id,
                    'company_id'        => $sale->company_id,
                    'id'                => $sale->id,
                    'invoice_no'        => $sale->invoice_no,
                    'customer'          => $sale->company->name ?? 'N/A',
                    'branch'            => $sale->branch->name ?? 'N/A',
                    'updated_at'        => $sale->updated_at ?? 'N/A',
                    'tax_amount'        => $sale->tax_amount,
                    'subtotal'          => $sale->subtotal,
                    'paid_amount'       => (float) $paid,
                    'due_amount'        => $sale->due_amount,
                    'items'             => $sale->items,
                    'grand_total'       => $sale->grand_total,
                    'discount_amount'   => $sale->discount_amount,
                    'other_charges'     => $sale->other_charges,
                    'round_off'         => $sale->round_off,

                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Sales list fetched successfully',
                'data'    => $list
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
     public function performance()
    {
        $salesPerformance = Sales::with('company')
            ->select('id', 'invoice_no', 'sale_date', 'grand_total', 'paid_amount', 'due_amount', 'company_id')
            ->orderBy('sale_date', 'desc')
            ->get();

        return view('admin.finance.sale.performance', compact('salesPerformance'));
    }

    // Pending Payments
    public function pending()
    {
        $pendingPayments = Sales::with('company')
            ->where('due_amount', '>', 0)
            ->orderBy('sale_date', 'asc')
            ->get();

        return view('admin.finance.sale.pending', compact('pendingPayments'));
    }

}
