<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceDetails;
use App\Models\Customer;
use App\Models\ProductSpecification;
use App\Models\ActivityLog;
use App\Models\InvoiceNotification;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class InvoiceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | COMMON RELATIONS
    |--------------------------------------------------------------------------
    */

    private function invoiceRelations(): array
    {
        return [

            'user',

            'customer.customerType',

            'invoiceDetails.productSpecification.product',

            'invoiceDetails.productSpecification.cpu',

            'invoiceDetails.productSpecification.ram',

            'invoiceDetails.productSpecification.storage',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | ACTIVITY LOG DATA
    |--------------------------------------------------------------------------
    */

    private function invoiceLogData(Invoice $invoice): array
    {
        return [
            'id' => $invoice->id,
            'invoice_no' => $invoice->invoice_no,
            'user_id' => $invoice->user_id,
            'customer_id' => $invoice->customer_id,
            'invoice_date' => $invoice->invoice_date,
            'subtotal' => $invoice->subtotal,
            'discount_percent' => $invoice->discount_percent,
            'discount_amount' => $invoice->discount_amount,
            'total_amount' => $invoice->total_amount,
            'status' => $invoice->status,
            'payment_method' => $invoice->payment_method,
            'payment_currency' => $invoice->payment_currency,
            'payment_amount' => $invoice->payment_amount,
            'payment_reference' => $invoice->payment_reference,
            'payment_transaction_id' => $invoice->payment_transaction_id,
            'paid_at' => $invoice->paid_at,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        try {

            $invoices = Invoice::with(
                $this->invoiceRelations()
            )
                ->latest()
                ->get();

            if ($invoices->isEmpty()) {

                return response()->json([
                    'status' => false,
                    'message' => 'Invoices Not Found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'All Invoices Get Successfully',
                'data' => $invoices
            ], 200);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        try {

            /*
            |--------------------------------------------------------------------------
            | VALIDATION
            |--------------------------------------------------------------------------
            */

            $validator = Validator::make(
                $request->all(),
                [

                    'customer_id' =>
                        'required|exists:customers,id',

                    'status' =>
                        'sometimes|in:Pending,Paid,Cancelled',

                    'payment_method' =>
                        'required|in:KHQR,CASH',

                    'payment_currency' =>
                        'required|in:KHR,USD',

                    'details' =>
                        'required|array|min:1',

                    'details.*.product_specification_id' =>
                        'required|exists:product_specifications,id',

                    'details.*.qty' =>
                        'required|integer|min:1',
                ]
            );


            /*
            |--------------------------------------------------------------------------
            | VALIDATION FAILED
            |--------------------------------------------------------------------------
            */

            if ($validator->fails()) {

                return response()->json([
                    'status' => false,
                    'message' => 'Validation Failed',
                    'errors' => $validator->errors(),
                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | CUSTOMER
            |--------------------------------------------------------------------------
            */

            $customer = Customer::with('customerType')
                ->find($request->customer_id);


            if (!$customer) {

                return response()->json([
                    'status' => false,
                    'message' => 'Customer Not Found',
                ], 404);
            }


            /*
            |--------------------------------------------------------------------------
            | CUSTOMER TYPE
            |--------------------------------------------------------------------------
            */

            if (!$customer->customerType) {

                return response()->json([
                    'status' => false,
                    'message' => 'Customer Type Not Found',
                ], 404);
            }


            /*
            |--------------------------------------------------------------------------
            | DISCOUNT
            |--------------------------------------------------------------------------
            */

            $discountPercent =
                (float) (
                    $customer->customerType->discount ?? 0
                );


            /*
            |--------------------------------------------------------------------------
            | PAYMENT
            |--------------------------------------------------------------------------
            */

            $paymentMethod =
                $request->payment_method;

            $paymentCurrency =
                $request->payment_currency;


            /*
            |--------------------------------------------------------------------------
            | INITIAL STATUS
            |--------------------------------------------------------------------------
            */

            $status = 'Pending';


            /*
            |--------------------------------------------------------------------------
            | DATABASE TRANSACTION
            |--------------------------------------------------------------------------
            */

            $invoice = DB::transaction(
                function () use (
                    $request,
                    $discountPercent,
                    $status,
                    $paymentMethod,
                    $paymentCurrency
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | CURRENT DATE/TIME
                    |--------------------------------------------------------------------------
                    */

                    $now = now();


                    /*
                    |--------------------------------------------------------------------------
                    | SUBTOTAL
                    |--------------------------------------------------------------------------
                    */

                    $subtotal = 0;


                    /*
                    |--------------------------------------------------------------------------
                    | INVOICE DETAILS
                    |--------------------------------------------------------------------------
                    */

                    $invoiceDetails = [];


                    /*
                    |--------------------------------------------------------------------------
                    | PROCESS EACH PRODUCT
                    |--------------------------------------------------------------------------
                    */

                    foreach ($request->details as $item) {

                        /*
                        |--------------------------------------------------------------------------
                        | LOCK PRODUCT SPECIFICATION
                        |--------------------------------------------------------------------------
                        */

                        $productSpecification =
                            ProductSpecification::where(
                                'id',
                                $item['product_specification_id']
                            )
                            ->lockForUpdate()
                            ->first();


                        /*
                        |--------------------------------------------------------------------------
                        | PRODUCT SPECIFICATION NOT FOUND
                        |--------------------------------------------------------------------------
                        */

                        if (!$productSpecification) {

                            throw new Exception(
                                'Product Specification Not Found: ' .
                                $item['product_specification_id']
                            );
                        }


                        /*
                        |--------------------------------------------------------------------------
                        | QUANTITY
                        |--------------------------------------------------------------------------
                        */

                        $quantity =
                            (int) $item['qty'];


                        /*
                        |--------------------------------------------------------------------------
                        | PRICE
                        |--------------------------------------------------------------------------
                        */

                        $price =
                            (float) $productSpecification->price;


                        /*
                        |--------------------------------------------------------------------------
                        | AVAILABLE STOCK
                        |--------------------------------------------------------------------------
                        */

                        $availableStock =
                            (int) $productSpecification->qty;


                        /*
                        |--------------------------------------------------------------------------
                        | CHECK STOCK
                        |--------------------------------------------------------------------------
                        */

                        if (
                            $availableStock <
                            $quantity
                        ) {

                            throw new Exception(
                                'Not Enough Stock for Product Specification ID: ' .
                                $item['product_specification_id'] .
                                '. Available Stock: ' .
                                $availableStock
                            );
                        }


                        /*
                        |--------------------------------------------------------------------------
                        | DETAIL SUBTOTAL
                        |--------------------------------------------------------------------------
                        */

                        $detailSubtotal =
                            $quantity * $price;


                        /*
                        |--------------------------------------------------------------------------
                        | ADD TO INVOICE SUBTOTAL
                        |--------------------------------------------------------------------------
                        */

                        $subtotal +=
                            $detailSubtotal;


                        /*
                        |--------------------------------------------------------------------------
                        | STORE DETAIL DATA TEMPORARILY
                        |--------------------------------------------------------------------------
                        */

                        $invoiceDetails[] = [

                            'product_specification_id' =>
                                $productSpecification->id,

                            'qty' =>
                                $quantity,

                            'price' =>
                                $price,

                            'subtotal' =>
                                $detailSubtotal,

                            'product_specification' =>
                                $productSpecification,
                        ];
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | ROUND SUBTOTAL
                    |--------------------------------------------------------------------------
                    */

                    $subtotal =
                        round(
                            $subtotal,
                            2
                        );


                    /*
                    |--------------------------------------------------------------------------
                    | DISCOUNT AMOUNT
                    |--------------------------------------------------------------------------
                    */

                    $discountAmount =
                        $subtotal *
                        (
                            $discountPercent /
                            100
                        );


                    /*
                    |--------------------------------------------------------------------------
                    | ROUND DISCOUNT
                    |--------------------------------------------------------------------------
                    */

                    $discountAmount =
                        round(
                            $discountAmount,
                            2
                        );


                    /*
                    |--------------------------------------------------------------------------
                    | TOTAL AMOUNT
                    |--------------------------------------------------------------------------
                    */

                    $totalAmount =
                        $subtotal -
                        $discountAmount;


                    /*
                    |--------------------------------------------------------------------------
                    | ROUND TOTAL
                    |--------------------------------------------------------------------------
                    */

                    $totalAmount =
                        round(
                            $totalAmount,
                            2
                        );


                    /*
                    |--------------------------------------------------------------------------
                    | PAYMENT REFERENCE
                    |--------------------------------------------------------------------------
                    */

                    $paymentReference =
                        'PAY-' .
                        $now->format('YmdHis') .
                        '-' .
                        strtoupper(
                            substr(
                                bin2hex(
                                    random_bytes(4)
                                ),
                                0,
                                8
                            )
                        );


                    /*
                    |--------------------------------------------------------------------------
                    | INVOICE NUMBER
                    |--------------------------------------------------------------------------
                    */

                    $invoiceNo =
                        'INV-' .
                        $now->format('YmdHis') .
                        '-' .
                        random_int(
                            100,
                            999
                        );


                    /*
                    |--------------------------------------------------------------------------
                    | CREATE INVOICE
                    |--------------------------------------------------------------------------
                    */

                    $invoice = Invoice::create([

                        'invoice_no' =>
                            $invoiceNo,

                        'user_id' =>
                            $request->user()->id,

                        'customer_id' =>
                            $request->customer_id,

                        'invoice_date' =>
                            $now,

                        'subtotal' =>
                            $subtotal,

                        'discount_percent' =>
                            round(
                                $discountPercent,
                                2
                            ),

                        'discount_amount' =>
                            $discountAmount,

                        'total_amount' =>
                            $totalAmount,

                        'status' =>
                            $status,

                        'payment_method' =>
                            $paymentMethod,

                        'payment_currency' =>
                            $paymentCurrency,

                        'payment_amount' =>
                            $totalAmount,

                        'payment_reference' =>
                            $paymentReference,
                    ]);


                    InvoiceNotification::create([

                        'invoice_id' =>
                            $invoice->id,

                    ]);


                    /*
                    |--------------------------------------------------------------------------
                    | CREATE INVOICE DETAILS
                    |--------------------------------------------------------------------------
                    */

                    foreach (
                        $invoiceDetails
                        as $detail
                    ) {

                        InvoiceDetails::create([

                            'invoice_id' =>
                                $invoice->id,

                            'product_specification_id' =>
                                $detail[
                                    'product_specification_id'
                                ],

                            'qty' =>
                                $detail['qty'],

                            'price' =>
                                round(
                                    (float)
                                        $detail['price'],
                                    2
                                ),

                            'subtotal' =>
                                round(
                                    (float)
                                        $detail['subtotal'],
                                    2
                                ),
                        ]);


                        /*
                        |--------------------------------------------------------------------------
                        | REDUCE STOCK
                        |--------------------------------------------------------------------------
                        */

                        $detail[
                            'product_specification'
                        ]->decrement(
                            'qty',
                            $detail['qty']
                        );
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | RETURN INVOICE
                    |--------------------------------------------------------------------------
                    */

                    return $invoice;
                }
            );


            /*
            |--------------------------------------------------------------------------
            | LOAD RELATIONS
            |--------------------------------------------------------------------------
            */

            $invoice->load(
                $this->invoiceRelations()
            );


            /*
            |--------------------------------------------------------------------------
            | ACTIVITY LOG - CREATE
            |--------------------------------------------------------------------------
            */

            ActivityLog::log(
                'CREATE',
                'INVOICE',
                'Created invoice: ' . $invoice->invoice_no,
                null,
                $this->invoiceLogData($invoice)
            );


            /*
            |--------------------------------------------------------------------------
            | SUCCESS RESPONSE
            |--------------------------------------------------------------------------
            */

            return response()->json([

                'status' =>
                    true,

                'message' =>
                    'Invoice Created Successfully',

                'data' =>
                    $invoice,

            ], 201);


        } catch (Exception $e) {

            return response()->json([

                'status' =>
                    false,

                'message' =>
                    $e->getMessage(),

            ], 500);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        try {

            $invoice = Invoice::with(
                $this->invoiceRelations()
            )->find($id);


            if (!$invoice) {

                return response()->json([
                    'status' => false,
                    'message' => 'Invoice Not Found'
                ], 404);
            }


            return response()->json([

                'status' =>
                    true,

                'message' =>
                    'Invoice Get Successfully',

                'data' =>
                    $invoice,

            ], 200);


        } catch (Exception $e) {

            return response()->json([

                'status' =>
                    false,

                'message' =>
                    $e->getMessage(),

            ], 500);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        try {

            /*
            |--------------------------------------------------------------------------
            | VALIDATION
            |--------------------------------------------------------------------------
            */

            $validator = Validator::make($request->all(), [
                'status' => 'required|in:Pending,Paid,Cancelled'
            ]);


            if ($validator->fails()) {

                return response()->json([
                    'status' => false,
                    'message' => 'Validation Failed',
                    'errors' => $validator->errors()
                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | FIND INVOICE
            |--------------------------------------------------------------------------
            */

            $invoice = Invoice::with(
                'invoiceDetails'
            )->find($id);


            if (!$invoice) {

                return response()->json([
                    'status' => false,
                    'message' => 'Invoice Not Found'
                ], 404);
            }


            /*
            |--------------------------------------------------------------------------
            | OLD VALUES
            |--------------------------------------------------------------------------
            */

            $oldValues =
                $this->invoiceLogData($invoice);


            $oldStatus =
                $invoice->status;


            /*
            |--------------------------------------------------------------------------
            | DATABASE TRANSACTION
            |--------------------------------------------------------------------------
            */

            DB::transaction(function () use (
                $invoice,
                $request,
                $oldStatus
            ) {

                /*
                |--------------------------------------------------------------------------
                | CANCEL INVOICE
                |--------------------------------------------------------------------------
                */

                if (
                    $request->status === 'Cancelled' &&
                    $oldStatus !== 'Cancelled'
                ) {

                    foreach (
                        $invoice->invoiceDetails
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


                /*
                |--------------------------------------------------------------------------
                | RESTORE CANCELLED INVOICE
                |--------------------------------------------------------------------------
                */

                if (
                    $oldStatus === 'Cancelled' &&
                    $request->status !== 'Cancelled'
                ) {

                    foreach (
                        $invoice->invoiceDetails
                        as $detail
                    ) {

                        $product =
                            ProductSpecification::find(
                                $detail->product_specification_id
                            );


                        if (!$product) {

                            throw new Exception(
                                'Product Specification Not Found'
                            );
                        }


                        if (
                            $product->qty <
                            $detail->qty
                        ) {

                            throw new Exception(
                                'Not enough stock for Product ID: ' .
                                $product->id
                            );
                        }


                        $product->decrement(
                            'qty',
                            $detail->qty
                        );
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | UPDATE STATUS
                |--------------------------------------------------------------------------
                */

                $invoice->status =
                    $request->status;


                /*
                |--------------------------------------------------------------------------
                | PAID AT
                |--------------------------------------------------------------------------
                */

                if (
                    $request->status === 'Paid'
                ) {

                    if (
                        $oldStatus !== 'Paid' ||
                        !$invoice->paid_at
                    ) {

                        $invoice->paid_at =
                            now();
                    }

                } else {

                    $invoice->paid_at =
                        null;
                }


                /*
                |--------------------------------------------------------------------------
                | SAVE
                |--------------------------------------------------------------------------
                */

                $invoice->save();
            });


            /*
            |--------------------------------------------------------------------------
            | FRESH INVOICE
            |--------------------------------------------------------------------------
            */

            $invoice =
                $invoice->fresh();


            /*
            |--------------------------------------------------------------------------
            | NEW VALUES
            |--------------------------------------------------------------------------
            */

            $newValues =
                $this->invoiceLogData($invoice);


            /*
            |--------------------------------------------------------------------------
            | ACTIVITY LOG - UPDATE
            |--------------------------------------------------------------------------
            */

            ActivityLog::log(
                'UPDATE',
                'INVOICE',
                'Updated invoice status: ' .
                $invoice->invoice_no .
                ' from ' .
                $oldStatus .
                ' to ' .
                $invoice->status,
                $oldValues,
                $newValues
            );


            /*
            |--------------------------------------------------------------------------
            | RESPONSE
            |--------------------------------------------------------------------------
            */

            return response()->json([

                'status' =>
                    true,

                'message' =>
                    'Invoice Status Updated Successfully',

                'data' =>
                    $invoice,

            ], 200);


        } catch (Exception $e) {

            return response()->json([

                'status' =>
                    false,

                'message' =>
                    $e->getMessage(),

            ], 500);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | PAYMENT STATUS
    |--------------------------------------------------------------------------
    */

    public function paymentStatus(
        string $id
    ) {

        try {

            $invoice =
                Invoice::find($id);


            if (!$invoice) {

                return response()->json([
                    'status' => false,
                    'message' => 'Invoice Not Found'
                ], 404);
            }


            return response()->json([

                'status' =>
                    true,

                'data' => [

                    'invoice_id' =>
                        $invoice->id,

                    'invoice_no' =>
                        $invoice->invoice_no,

                    'invoice_status' =>
                        $invoice->status,

                    'payment_method' =>
                        $invoice->payment_method,

                    'payment_currency' =>
                        $invoice->payment_currency,

                    'payment_amount' =>
                        $invoice->payment_amount,

                    'payment_reference' =>
                        $invoice->payment_reference,

                    'payment_transaction_id' =>
                        $invoice->payment_transaction_id,

                    'paid_at' =>
                        $invoice->paid_at,

                ],

            ], 200);

        } catch (Exception $e) {

            return response()->json([

                'status' => false,

                'message' =>
                    $e->getMessage(),

            ], 500);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | PAYMENT CONFIRM
    |--------------------------------------------------------------------------
    */

    public function confirmPayment(
        Request $request,
        string $id
    ) {

        try {

            /*
            |--------------------------------------------------------------------------
            | VALIDATION
            |--------------------------------------------------------------------------
            */

            $validator = Validator::make(
                $request->all(),
                [

                    'transaction_id' =>
                        'required|string|max:255',

                ]
            );


            if ($validator->fails()) {

                return response()->json([

                    'status' =>
                        false,

                    'message' =>
                        'Validation Failed',

                    'errors' =>
                        $validator->errors(),

                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | FIND INVOICE
            |--------------------------------------------------------------------------
            */

            $invoice =
                Invoice::find($id);


            if (!$invoice) {

                return response()->json([

                    'status' =>
                        false,

                    'message' =>
                        'Invoice Not Found',

                ], 404);
            }


            /*
            |--------------------------------------------------------------------------
            | ALREADY PAID
            |--------------------------------------------------------------------------
            */

            if (
                $invoice->status === 'Paid'
            ) {

                return response()->json([

                    'status' =>
                        true,

                    'message' =>
                        'Invoice Already Paid',

                    'data' =>
                        $invoice,

                ], 200);
            }


            /*
            |--------------------------------------------------------------------------
            | CANCELLED
            |--------------------------------------------------------------------------
            */

            if (
                $invoice->status === 'Cancelled'
            ) {

                return response()->json([

                    'status' =>
                        false,

                    'message' =>
                        'Cancelled invoice cannot be paid.',

                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | OLD VALUES
            |--------------------------------------------------------------------------
            */

            $oldValues =
                $this->invoiceLogData($invoice);


            /*
            |--------------------------------------------------------------------------
            | OLD STATUS
            |--------------------------------------------------------------------------
            */

            $oldStatus =
                $invoice->status;


            /*
            |--------------------------------------------------------------------------
            | PAYMENT CONFIRM
            |--------------------------------------------------------------------------
            */

            DB::transaction(function () use (
                $invoice,
                $request
            ) {

                $invoice->update([

                    'status' =>
                        'Paid',

                    'payment_transaction_id' =>
                        $request->transaction_id,

                    'paid_at' =>
                        now(),

                ]);
            });


            /*
            |--------------------------------------------------------------------------
            | FRESH INVOICE
            |--------------------------------------------------------------------------
            */

            $invoice =
                $invoice->fresh();


            /*
            |--------------------------------------------------------------------------
            | NEW VALUES
            |--------------------------------------------------------------------------
            */

            $newValues =
                $this->invoiceLogData($invoice);


            /*
            |--------------------------------------------------------------------------
            | ACTIVITY LOG - PAYMENT
            |--------------------------------------------------------------------------
            */

            ActivityLog::log(
                'UPDATE',
                'INVOICE',
                'Payment confirmed for invoice: ' .
                $invoice->invoice_no .
                ' (' .
                $oldStatus .
                ' → Paid)',
                $oldValues,
                $newValues
            );


            /*
            |--------------------------------------------------------------------------
            | LOAD RELATIONS
            |--------------------------------------------------------------------------
            */

            $invoice->load(
                $this->invoiceRelations()
            );


            /*
            |--------------------------------------------------------------------------
            | RESPONSE
            |--------------------------------------------------------------------------
            */

            return response()->json([

                'status' =>
                    true,

                'message' =>
                    'Payment Confirmed Successfully',

                'data' =>
                    $invoice,

            ], 200);


        } catch (Exception $e) {

            return response()->json([

                'status' =>
                    false,

                'message' =>
                    $e->getMessage(),

            ], 500);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        try {

            /*
            |--------------------------------------------------------------------------
            | FIND INVOICE
            |--------------------------------------------------------------------------
            */

            $invoice = Invoice::with(
                'invoiceDetails'
            )->find($id);


            if (!$invoice) {

                return response()->json([

                    'status' =>
                        false,

                    'message' =>
                        'Invoice Not Found',

                ], 404);
            }


            /*
            |--------------------------------------------------------------------------
            | SAVE OLD VALUES
            |--------------------------------------------------------------------------
            |
            | Must happen BEFORE deleting the invoice.
            |
            */

            $oldValues =
                $this->invoiceLogData($invoice);


            /*
            |--------------------------------------------------------------------------
            | DATABASE TRANSACTION
            |--------------------------------------------------------------------------
            */

            DB::transaction(
                function () use ($invoice) {

                    /*
                    |--------------------------------------------------------------------------
                    | RESTORE STOCK
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $invoice->status !== 'Cancelled'
                    ) {

                        foreach (
                            $invoice->invoiceDetails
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


                    /*
                    |--------------------------------------------------------------------------
                    | DELETE INVOICE DETAILS
                    |--------------------------------------------------------------------------
                    */

                    InvoiceDetails::where(
                        'invoice_id',
                        $invoice->id
                    )->delete();


                    /*
                    |--------------------------------------------------------------------------
                    | DELETE INVOICE
                    |--------------------------------------------------------------------------
                    */

                    $invoice->delete();
                }
            );


            /*
            |--------------------------------------------------------------------------
            | ACTIVITY LOG - DELETE
            |--------------------------------------------------------------------------
            */

            ActivityLog::log(
                'DELETE',
                'INVOICE',
                'Deleted invoice: ' .
                $oldValues['invoice_no'],
                $oldValues,
                null
            );


            /*
            |--------------------------------------------------------------------------
            | RESPONSE
            |--------------------------------------------------------------------------
            */

            return response()->json([

                'status' =>
                    true,

                'message' =>
                    'Invoice Deleted Successfully',

            ], 200);


        } catch (Exception $e) {

            return response()->json([

                'status' =>
                    false,

                'message' =>
                    $e->getMessage(),

            ], 500);
        }
    }
}