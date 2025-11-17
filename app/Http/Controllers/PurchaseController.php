<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\PurchaseItems;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\GeneralLedgers;
use App\Models\GroupMaster;
use Exception;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function Index(){
        $groups = GroupMaster::with('ledgers')->get();
        return view('admin.finance.purchase.index',compact('groups'));
    }
    /**
     * Add a purchase
     */
    public function Add(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'purchase.company_id' => 'required|exists:company,id',
                'purchase.invoice_no' => 'required|string|max:255|unique:purchases,invoice_no',
                'purchase.purchase_date' => 'required|date',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|numeric|min:1',
                'items.*.price' => 'required|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json(['status'=>false,'message'=>$validator->errors()->first(),'errors'=>$validator->errors()], 422);
            }

            DB::beginTransaction();

            $purchase = Purchase::create($request->purchase);

            foreach ($request->items as $item) {
                // dd($item['tax_percent']);
                PurchaseItems::create([
                    'purchase_id' => $purchase->id,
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
                        'txn_date'     => $purchase->purchase_date,
                        'customer_id'  => $purchase->company_id,
                        'customer_no'  => $purchase->company_id,
                        'group_code'   => $payment['group_code'] ?? 'PAYMENTS',
                        'ledger_code'  => $payment['ledger_code'] ?? $payment['method'],
                        'form_name'    => 'Purchase',
                        'reference_no' => $purchase->id,
                        'txn_type'     => 'Dr', // adjust if CR needed
                        'txn_amount'   => $payment['amount'],
                        'entryMode'    => 'manual',
                        'narration'    => 'Payment via ' . $payment['method'] . ' for Invoice ' . $purchase->invoice_no,
                        'updatedBy'    =>  1,
                        'financial_Id' => 1,
                        'branch_Id'    => 1,
                    ]);
                }
            }

            DB::commit();

            return response()->json(['status'=>true,'message'=>'Purchase added successfully','data'=>$purchase]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status'=>false,'message'=>$e->getMessage(),'errors'=>$e], 500);
        }
    }

    public function Edit(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'purchase.id' => 'required|exists:purchases,id',
                'purchase.company_id' => 'required|exists:company,id',
                'purchase.invoice_no' => 'required|string|max:255',
                'purchase.purchase_date' => 'required|date',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|numeric|min:1',
                'items.*.price' => 'required|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json(['status'=>false,'message'=>$validator->errors()->first(),'errors'=>$validator->errors()], 422);
            }

            DB::beginTransaction();

            $purchase = Purchase::findOrFail($request->purchase['id']);
            $purchase->update($request->purchase);

            PurchaseItems::where('purchase_id', $purchase->id)->delete();
            foreach ($request->items as $item) {
                PurchaseItems::create([
                    'purchase_id' => $purchase->id,
                    'product_id'  => $item['product_id'],
                    'code'        => $item['code'] ?? null,
                    'quantity'    => $item['quantity'],
                    'price'       => $item['price'],
                    'tax_percent' => $item['tax_percent'] ?? 0,
                    'discount_percent' => $item['discount_percent'] ?? 0,
                    'line_total'  => $item['line_total'] ?? 0,
                ]);
            }

            GeneralLedgers::where('reference_no', $purchase->id)
                          ->where('form_name', 'Purchase')
                          ->delete();

            if(isset($request->payments)) {
                foreach($request->payments as $payment){
                    if(empty($payment['amount']) || $payment['amount'] <= 0) continue;

                    GeneralLedgers::create([
                        'serialNo'     => uniqid('GL-'),
                        'txn_date'     => $purchase->purchase_date,
                        'customer_id'  => $purchase->company_id,
                        'customer_no'  => $purchase->company_id,
                        'group_code'   => $payment['group_code'] ?? 'PAYMENTS',
                        'ledger_code'  => $payment['ledger_code'] ?? $payment['method'],
                        'form_name'    => 'Purchase',
                        'reference_no' => $purchase->id,
                        'txn_type'     => 'Dr', // adjust if CR needed
                        'txn_amount'   => $payment['amount'],
                        'entryMode'    => 'manual',
                        'narration'    => 'Payment via ' . $payment['method'] . ' for Invoice ' . $purchase->invoice_no,
                        'updatedBy'    =>  1,
                        'financial_Id' => 1,
                        'branch_Id'    => 1,
                    ]);
                }
            }

            DB::commit();

            return response()->json(['status'=>true,'message'=>'Purchase updated successfully','data'=>$purchase]);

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
            $purchase = Purchase::findOrFail($request->purchase['id']);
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
            $purchases = Purchase::with(['company', 'items','payments'])
                ->latest()
                ->get();

            $list = $purchases->map(function($purchase, $index) {

                $paid = $purchase->payments->sum('txn_amount');

                return [
                    'sr_no'        => $index + 1,
                    'id'           => $purchase->id,
                    'company_id'   => $purchase->company_id,
                    'id'           => $purchase->id,
                    'invoice_no'   => $purchase->invoice_no,
                    'customer'     => $purchase->company->name ?? 'N/A',
                    'branch'       => $purchase->branch->name ?? 'N/A',
                    'updated_at'   => $purchase->updated_at ?? 'N/A',
                    'tax_amount'   => $purchase->tax_amount,
                    'subtotal'     => $purchase->subtotal,
                    'paid_amount'  => (float) $paid,
                    'due_amount'   => $purchase->due_amount,
                    'items'        => $purchase->items,
                    'grand_total'   => $purchase->grand_total,
                    'discount_amount'   => $purchase->discount_amount,
                    'other_charges'   => $purchase->other_charges,
                    'round_off'   => $purchase->round_off,

                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Purchase list fetched successfully',
                'data'    => $list
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
     public function pending()
    {
        $pendingPayments = Purchase::with('company')
            ->where('due_amount', '>', 0)
            ->orderBy('purchase_date', 'asc')
            ->get();

        return view('admin.finance.purchase.pending', compact('pendingPayments'));
    }




}
