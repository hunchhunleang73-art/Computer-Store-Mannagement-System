<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseDetails;
use App\Models\ProductSpecification;
use App\Models\ActivityLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PurchaseController extends Controller
{
    /**
     * ============================================================
     * PURCHASE LOG DATA
     * ============================================================
     */
    private function purchaseLogData(Purchase $purchase): array
    {
        return [
            'id' => $purchase->id,
            'purchase_no' => $purchase->purchase_no,
            'user_id' => $purchase->user_id,
            'supplier_id' => $purchase->supplier_id,
            'purchase_date' => $purchase->purchase_date,
            'subtotal' => $purchase->subtotal,
            'discount' => $purchase->discount,
            'total_amount' => $purchase->total_amount,
            'status' => $purchase->status,

            'details' => $purchase->purchaseDetails
                ? $purchase->purchaseDetails->map(function ($detail) {
                    return [
                        'id' => $detail->id,
                        'product_specification_id' =>
                            $detail->product_specification_id,
                        'qty' => $detail->qty,
                        'price' => $detail->price,
                        'subtotal' => $detail->subtotal,
                    ];
                })->values()->toArray()
                : [],
        ];
    }

    /**
     * Get all purchases
     */
    public function index()
    {
        try {

            $purchases = Purchase::with([
                'user',
                'supplier',
                'purchaseDetails.productSpecification.product',
                'purchaseDetails.productSpecification.cpu',
                'purchaseDetails.productSpecification.ram',
                'purchaseDetails.productSpecification.storage'
            ])
            ->latest()
            ->get();

            if ($purchases->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Purchase Not Found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'All Purchases Get Successfully',
                'data' => $purchases
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Create purchase
     */
    public function store(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [

                'supplier_id' =>
                    'required|exists:suppliers,id',

                'purchase_date' =>
                    'required|date',

                'discount' =>
                    'nullable|numeric|min:0|max:100',

                'status' =>
                    'sometimes|nullable|in:Pending,Received,Cancelled',

                'details' =>
                    'required|array|min:1',

                'details.*.product_specification_id' =>
                    'required|exists:product_specifications,id',

                'details.*.qty' =>
                    'required|integer|min:1',

                'details.*.price' =>
                    'required|numeric|min:0',

            ]);


            if ($validator->fails()) {

                return response()->json([
                    'status' => false,
                    'message' => 'Validation Failed',
                    'errors' => $validator->errors()
                ], 422);
            }


            $purchase = DB::transaction(function () use ($request) {

                /*
                |--------------------------------------------------------------------------
                | Calculate Subtotal
                |--------------------------------------------------------------------------
                */

                $subtotal = 0;

                foreach ($request->details as $item) {

                    $subtotal +=
                        $item['qty'] * $item['price'];
                }


                /*
                |--------------------------------------------------------------------------
                | Calculate Discount
                |--------------------------------------------------------------------------
                */

                $discountPercent =
                    $request->discount ?? 0;

                $discountAmount =
                    ($subtotal * $discountPercent) / 100;


                /*
                |--------------------------------------------------------------------------
                | Calculate Total
                |--------------------------------------------------------------------------
                */

                $totalAmount =
                    $subtotal - $discountAmount;


                /*
                |--------------------------------------------------------------------------
                | Generate Purchase Number
                |--------------------------------------------------------------------------
                */

                $purchaseNo =
                    'PUR-' . date('YmdHis') . '-' . rand(100, 999);


                /*
                |--------------------------------------------------------------------------
                | Create Purchase
                |--------------------------------------------------------------------------
                */

                $purchase = Purchase::create([

                    'user_id' =>
                        $request->user()->id,

                    'supplier_id' =>
                        $request->supplier_id,

                    'purchase_no' =>
                        $purchaseNo,

                    'purchase_date' =>
                        $request->purchase_date,

                    'subtotal' =>
                        $subtotal,

                    'discount' =>
                        $discountPercent,

                    'total_amount' =>
                        $totalAmount,

                    'status' =>
                        $request->status
                ]);


                /*
                |--------------------------------------------------------------------------
                | Create Purchase Details
                |--------------------------------------------------------------------------
                */

                foreach ($request->details as $item) {

                    $detailSubtotal =
                        $item['qty'] * $item['price'];


                    PurchaseDetails::create([

                        'purchase_id' =>
                            $purchase->id,

                        'product_specification_id' =>
                            $item['product_specification_id'],

                        'qty' =>
                            $item['qty'],

                        'price' =>
                            $item['price'],

                        'subtotal' =>
                            $detailSubtotal
                    ]);


                    /*
                    |--------------------------------------------------------------------------
                    | Add Stock Only When Received
                    |--------------------------------------------------------------------------
                    */

                    if ($request->status === 'Received') {

                        ProductSpecification::where(
                            'id',
                            $item['product_specification_id']
                        )->increment(
                            'qty',
                            $item['qty']
                        );
                    }
                }


                return $purchase;
            });


            /*
            |--------------------------------------------------------------------------
            | Load Relationships
            |--------------------------------------------------------------------------
            */

            $purchase->load([
                'user',
                'supplier',
                'purchaseDetails.productSpecification.product',
                'purchaseDetails.productSpecification.cpu',
                'purchaseDetails.productSpecification.ram',
                'purchaseDetails.productSpecification.storage'
            ]);


            /*
            |--------------------------------------------------------------------------
            | ACTIVITY LOG - CREATE
            |--------------------------------------------------------------------------
            */

            ActivityLog::log(
                'CREATE',
                'PURCHASE',
                'Created purchase: ' . $purchase->purchase_no,
                null,
                $this->purchaseLogData($purchase)
            );


            return response()->json([
                'status' => true,
                'message' => 'Purchase Created Successfully',
                'data' => $purchase
            ], 201);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Get single purchase
     */
    public function show(string $id)
    {
        try {

            $purchase = Purchase::with([
                'user',
                'supplier',
                'purchaseDetails.productSpecification.product',
                'purchaseDetails.productSpecification.cpu',
                'purchaseDetails.productSpecification.ram',
                'purchaseDetails.productSpecification.storage'
            ])->find($id);


            if (!$purchase) {

                return response()->json([
                    'status' => false,
                    'message' => 'Purchase Not Found'
                ], 404);
            }


            return response()->json([
                'status' => true,
                'message' => 'Purchase Get Successfully',
                'data' => $purchase
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Update purchase
     */
    public function update(Request $request, string $id)
    {
        try {

            $purchase = Purchase::with(
                'purchaseDetails'
            )->find($id);


            if (!$purchase) {

                return response()->json([
                    'status' => false,
                    'message' => 'Purchase Not Found'
                ], 404);
            }


            /*
            |--------------------------------------------------------------------------
            | Save OLD values before update
            |--------------------------------------------------------------------------
            */

            $oldValues = $this->purchaseLogData($purchase);


            /*
            |--------------------------------------------------------------------------
            | Validation
            |--------------------------------------------------------------------------
            */

            $validator = Validator::make($request->all(), [

                'supplier_id' =>
                    'sometimes|exists:suppliers,id',

                'purchase_date' =>
                    'sometimes|date',

                'discount' =>
                    'sometimes|nullable|numeric|min:0|max:100',

                'status' =>
                    'sometimes|in:Pending,Received,Cancelled',

                'details' =>
                    'sometimes|array|min:1',

                'details.*.product_specification_id' =>
                    'required_with:details|exists:product_specifications,id',

                'details.*.qty' =>
                    'required_with:details|integer|min:1',

                'details.*.price' =>
                    'required_with:details|numeric|min:0',

            ]);


            if ($validator->fails()) {

                return response()->json([
                    'status' => false,
                    'message' => 'Validation Failed',
                    'errors' => $validator->errors()
                ], 422);
            }


            DB::transaction(function () use (
                $request,
                $purchase
            ) {

                /*
                |--------------------------------------------------------------------------
                | Old and New Status
                |--------------------------------------------------------------------------
                */

                $oldStatus =
                    $purchase->status;

                $newStatus =
                    $request->status ?? $oldStatus;


                /*
                |--------------------------------------------------------------------------
                | Calculate Subtotal
                |--------------------------------------------------------------------------
                */

                if ($request->has('details')) {

                    $subtotal = 0;

                    foreach ($request->details as $item) {

                        $subtotal +=
                            $item['qty'] * $item['price'];
                    }

                } else {

                    $subtotal =
                        $purchase->subtotal;
                }


                /*
                |--------------------------------------------------------------------------
                | Stock Adjustment
                |--------------------------------------------------------------------------
                |
                | Remove the stock effect of the OLD purchase
                | if it was Received.
                |
                */

                if ($oldStatus === 'Received') {

                    foreach (
                        $purchase->purchaseDetails
                        as $oldDetail
                    ) {

                        ProductSpecification::where(
                            'id',
                            $oldDetail->product_specification_id
                        )->decrement(
                            'qty',
                            $oldDetail->qty
                        );
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | Update Details
                |--------------------------------------------------------------------------
                */

                if ($request->has('details')) {

                    /*
                    |--------------------------------------------------------------------------
                    | Delete Old Details
                    |--------------------------------------------------------------------------
                    */

                    $purchase
                        ->purchaseDetails()
                        ->delete();


                    /*
                    |--------------------------------------------------------------------------
                    | Create New Details
                    |--------------------------------------------------------------------------
                    */

                    foreach ($request->details as $item) {

                        $detailSubtotal =
                            $item['qty'] * $item['price'];


                        PurchaseDetails::create([

                            'purchase_id' =>
                                $purchase->id,

                            'product_specification_id' =>
                                $item['product_specification_id'],

                            'qty' =>
                                $item['qty'],

                            'price' =>
                                $item['price'],

                            'subtotal' =>
                                $detailSubtotal
                        ]);
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | Add New Stock If New Status Is Received
                |--------------------------------------------------------------------------
                */

                if ($newStatus === 'Received') {

                    if ($request->has('details')) {

                        foreach ($request->details as $item) {

                            ProductSpecification::where(
                                'id',
                                $item['product_specification_id']
                            )->increment(
                                'qty',
                                $item['qty']
                            );
                        }

                    } else {

                        /*
                        |--------------------------------------------------------------------------
                        | Details Were Not Changed
                        |--------------------------------------------------------------------------
                        */

                        foreach (
                            $purchase->purchaseDetails
                            as $detail
                        ) {

                            ProductSpecification::where(
                                'id',
                                $detail->product_specification_id
                            )->increment(
                                'qty',
                                $detail->qty
                            );
                        }
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | Calculate Discount
                |--------------------------------------------------------------------------
                */

                $discountPercent =
                    $request->has('discount')
                        ? ($request->discount ?? 0)
                        : $purchase->discount;


                $discountAmount =
                    ($subtotal * $discountPercent) / 100;


                $totalAmount =
                    $subtotal - $discountAmount;


                /*
                |--------------------------------------------------------------------------
                | Update Purchase
                |--------------------------------------------------------------------------
                */

                $purchase->update([

                    'supplier_id' =>
                        $request->supplier_id
                        ?? $purchase->supplier_id,

                    'purchase_date' =>
                        $request->purchase_date
                        ?? $purchase->purchase_date,

                    'subtotal' =>
                        $subtotal,

                    'discount' =>
                        $discountPercent,

                    'total_amount' =>
                        $totalAmount,

                    'status' =>
                        $newStatus
                ]);
            });


            /*
            |--------------------------------------------------------------------------
            | Reload Purchase
            |--------------------------------------------------------------------------
            */

            $purchase->refresh();

            $purchase->load([
                'user',
                'supplier',
                'purchaseDetails.productSpecification.product',
                'purchaseDetails.productSpecification.cpu',
                'purchaseDetails.productSpecification.ram',
                'purchaseDetails.productSpecification.storage'
            ]);


            /*
            |--------------------------------------------------------------------------
            | Save NEW values
            |--------------------------------------------------------------------------
            */

            $newValues = $this->purchaseLogData($purchase);


            /*
            |--------------------------------------------------------------------------
            | ACTIVITY LOG - UPDATE
            |--------------------------------------------------------------------------
            */

            ActivityLog::log(
                'UPDATE',
                'PURCHASE',
                'Updated purchase: ' . $purchase->purchase_no,
                $oldValues,
                $newValues
            );


            return response()->json([
                'status' => true,
                'message' => 'Purchase Updated Successfully',
                'data' => $purchase
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Delete purchase
     */
    public function destroy(string $id)
    {
        try {

            $purchase = Purchase::with(
                'purchaseDetails'
            )->find($id);


            if (!$purchase) {

                return response()->json([
                    'status' => false,
                    'message' => 'Purchase Not Found'
                ], 404);
            }


            /*
            |--------------------------------------------------------------------------
            | Save OLD values before delete
            |--------------------------------------------------------------------------
            */

            $oldValues = $this->purchaseLogData($purchase);


            DB::transaction(function () use ($purchase) {

                /*
                |--------------------------------------------------------------------------
                | Remove Stock If Purchase Was Received
                |--------------------------------------------------------------------------
                */

                if ($purchase->status === 'Received') {

                    foreach (
                        $purchase->purchaseDetails
                        as $detail
                    ) {

                        ProductSpecification::where(
                            'id',
                            $detail->product_specification_id
                        )->decrement(
                            'qty',
                            $detail->qty
                        );
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | Delete Purchase
                |--------------------------------------------------------------------------
                */

                $purchase->delete();
            });


            /*
            |--------------------------------------------------------------------------
            | ACTIVITY LOG - DELETE
            |--------------------------------------------------------------------------
            */

            ActivityLog::log(
                'DELETE',
                'PURCHASE',
                'Deleted purchase: ' . $oldValues['purchase_no'],
                $oldValues,
                null
            );


            return response()->json([
                'status' => true,
                'message' => 'Purchase Deleted Successfully'
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}