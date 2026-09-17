<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Services\BakongService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /**
     * Exchange rate used by this POS.
     *
     * 1 USD = 4100 KHR
     */
    private const USD_TO_KHR = 4100;


    /*
    |--------------------------------------------------------------------------
    | CREATE BAKONG PAYMENT
    |--------------------------------------------------------------------------
    |
    | Generates a REAL dynamic KHQR.
    |
    | The amount is embedded into the KHQR.
    |
    */
    public function createPayment(
        Request $request,
        Invoice $invoice,
        BakongService $bakongService
    ): JsonResponse {

        try {

            /*
            |--------------------------------------------------------------------------
            | VALIDATION
            |--------------------------------------------------------------------------
            */

            $validated =
                $request->validate([
                    'currency' => [
                        'nullable',
                        'string',
                        'in:USD,KHR',
                    ],

                    'amount' => [
                        'nullable',
                        'numeric',
                        'min:0.01',
                    ],
                ]);


            /*
            |--------------------------------------------------------------------------
            | REFRESH INVOICE
            |--------------------------------------------------------------------------
            */

            $invoice->refresh();


            /*
            |--------------------------------------------------------------------------
            | CHECK INVOICE STATUS
            |--------------------------------------------------------------------------
            */

            $paymentStatus =
                strtolower(
                    (string)
                    (
                        $invoice->payment_status
                        ?? 'pending'
                    )
                );

            $invoiceStatus =
                strtolower(
                    (string)
                    (
                        $invoice->status
                        ?? 'pending'
                    )
                );


            /*
            |--------------------------------------------------------------------------
            | ALREADY PAID
            |--------------------------------------------------------------------------
            */

            if (
                $paymentStatus === 'paid' ||
                $invoiceStatus === 'paid'
            ) {

                return response()->json([

                    'status' =>
                        false,

                    'message' =>
                        'This invoice has already been paid.',

                    'data' => [

                        'invoice_id' =>
                            $invoice->id,

                        'invoice_no' =>
                            $invoice->invoice_no,

                        'status' =>
                            'Paid',

                        'payment_status' =>
                            'paid',
                    ],

                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | CANCELLED
            |--------------------------------------------------------------------------
            */

            if (
                $invoiceStatus === 'cancelled'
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
            | INVOICE USD AMOUNT
            |--------------------------------------------------------------------------
            |
            | Your invoice total_amount is stored in USD.
            |
            */

            $invoiceUsdAmount =
                round(
                    (float)
                    $invoice->total_amount,
                    2
                );


            if (
                $invoiceUsdAmount <= 0
            ) {

                return response()->json([

                    'status' =>
                        false,

                    'message' =>
                        'Invoice amount must be greater than zero.',

                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | SELECT CURRENCY
            |--------------------------------------------------------------------------
            */

            $selectedCurrency =
                strtoupper(
                    $validated['currency']
                    ??
                    $invoice->payment_currency
                    ??
                    'KHR'
                );

            if (!in_array($selectedCurrency, ['USD', 'KHR'], true)) {
                $selectedCurrency = 'KHR';
            }


            /*
            |--------------------------------------------------------------------------
            | CALCULATE PAYMENT AMOUNT
            |--------------------------------------------------------------------------
            */

            if (
                $selectedCurrency === 'KHR'
            ) {

                /*
                |--------------------------------------------------------------------------
                | KHR
                |--------------------------------------------------------------------------
                */

                $paymentAmount =
                    (int)
                    round(
                        $invoiceUsdAmount
                        *
                        self::USD_TO_KHR
                    );

                $paymentAmount =
                    max(
                        $paymentAmount,
                        100
                    );

            } else {

                /*
                |--------------------------------------------------------------------------
                | USD
                |--------------------------------------------------------------------------
                */

                $paymentAmount =
                    round(
                        $invoiceUsdAmount,
                        2
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | CHECK AMOUNT
            |--------------------------------------------------------------------------
            */

            if (
                $paymentAmount <= 0
            ) {

                return response()->json([

                    'status' =>
                        false,

                    'message' =>
                        'Invalid payment amount.',

                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | TRANSACTION ID
            |--------------------------------------------------------------------------
            |
            | This is your internal POS transaction identifier.
            |
            */

            $transactionId =
                'INV-' .
                $invoice->id .
                '-' .
                strtoupper(
                    Str::random(10)
                );


            /*
            |--------------------------------------------------------------------------
            | PAYMENT REFERENCE
            |--------------------------------------------------------------------------
            */

            $paymentReference =
                $transactionId;


            /*
            |--------------------------------------------------------------------------
            | GENERATE REAL BAKONG KHQR
            |--------------------------------------------------------------------------
            */

            $bakong =
                $bakongService->generateQr(
                    amount:
                        $paymentAmount,

                    currency:
                        $selectedCurrency,

                    billNumber:
                        $transactionId
                );


            /*
            |--------------------------------------------------------------------------
            | EXTRACT BAKONG DATA
            |--------------------------------------------------------------------------
            */

            $qr =
                $bakong['qr'];

            $md5 =
                $bakong['md5'];

            $qrImage =
                $bakong['qr_image'];


            /*
            |--------------------------------------------------------------------------
            | SAVE PAYMENT INFORMATION
            |--------------------------------------------------------------------------
            */

            $invoice->update([

                'payment_method' =>
                    'KHQR',

                'payment_status' =>
                    'pending',

                'payment_currency' =>
                    $selectedCurrency,

                'payment_amount' =>
                    $paymentAmount,

                'payment_transaction_id' =>
                    $transactionId,

                'payment_reference' =>
                    $paymentReference,

                /*
                |--------------------------------------------------------------------------
                | RAW KHQR
                |--------------------------------------------------------------------------
                */

                'payment_qr' =>
                    $qr,

                /*
                |--------------------------------------------------------------------------
                | MD5
                |--------------------------------------------------------------------------
                */

                'payment_md5' =>
                    $md5,

            ]);


            /*
            |--------------------------------------------------------------------------
            | REFRESH
            |--------------------------------------------------------------------------
            */

            $invoice->refresh();


            /*
            |--------------------------------------------------------------------------
            | LOG
            |--------------------------------------------------------------------------
            */

            Log::info(
                'Bakong dynamic KHQR created',
                [

                    'invoice_id' =>
                        $invoice->id,

                    'invoice_no' =>
                        $invoice->invoice_no,

                    'currency' =>
                        $selectedCurrency,

                    'amount' =>
                        $paymentAmount,

                    'usd_amount' =>
                        $invoiceUsdAmount,

                    'khr_amount' =>
                        (int)
                        round(
                            $invoiceUsdAmount
                            *
                            self::USD_TO_KHR
                        ),

                    'transaction_id' =>
                        $transactionId,

                    'payment_reference' =>
                        $paymentReference,

                    'payment_md5' =>
                        $md5,
                ]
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
                    'Bakong KHQR generated successfully.',

                'data' => [

                    'invoice_id' =>
                        $invoice->id,

                    'invoice_no' =>
                        $invoice->invoice_no,


                    /*
                    |--------------------------------------------------------------------------
                    | BAKONG ACCOUNT
                    |--------------------------------------------------------------------------
                    */

                    'account_number' =>
                        $bakong['account_id'],


                    /*
                    |--------------------------------------------------------------------------
                    | MERCHANT
                    |--------------------------------------------------------------------------
                    */

                    'merchant_name' =>
                        $bakong['merchant_name'],

                    'merchant_city' =>
                        $bakong['merchant_city'],


                    /*
                    |--------------------------------------------------------------------------
                    | PAYMENT AMOUNT
                    |--------------------------------------------------------------------------
                    */

                    'amount' =>
                        $paymentAmount,

                    'usd_amount' =>
                        $invoiceUsdAmount,

                    'khr_amount' =>
                        (int)
                        round(
                            $invoiceUsdAmount
                            *
                            self::USD_TO_KHR
                        ),

                    'exchange_rate' =>
                        self::USD_TO_KHR,

                    'currency' =>
                        $selectedCurrency,


                    /*
                    |--------------------------------------------------------------------------
                    | PAYMENT
                    |--------------------------------------------------------------------------
                    */

                    'payment_method' =>
                        'KHQR',

                    'transaction_id' =>
                        $transactionId,

                    'payment_transaction_id' =>
                        $transactionId,

                    'payment_reference' =>
                        $paymentReference,


                    /*
                    |--------------------------------------------------------------------------
                    | STATUS
                    |--------------------------------------------------------------------------
                    */

                    'status' =>
                        'Pending',

                    'payment_status' =>
                        'pending',


                    /*
                    |--------------------------------------------------------------------------
                    | REAL KHQR STRING
                    |--------------------------------------------------------------------------
                    */

                    'qr' =>
                        $qr,


                    /*
                    |--------------------------------------------------------------------------
                    | QR IMAGE
                    |--------------------------------------------------------------------------
                    |
                    | Data URI:
                    |
                    | data:image/png;base64,...
                    |
                    */

                    'qr_image' =>
                        $qrImage,


                    /*
                    |--------------------------------------------------------------------------
                    | MD5
                    |--------------------------------------------------------------------------
                    */

                    'md5' =>
                        $md5,

                    'payment_md5' =>
                        $md5,
                ],

            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {

            throw $e;

        } catch (\Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | LOG
            |--------------------------------------------------------------------------
            */

            Log::error(
                'Create Bakong payment failed',
                [

                    'invoice_id' =>
                        $invoice->id
                        ?? null,

                    'invoice_no' =>
                        $invoice->invoice_no
                        ?? null,

                    'error' =>
                        $e->getMessage(),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),

                ]
            );


            /*
            |--------------------------------------------------------------------------
            | RESPONSE
            |--------------------------------------------------------------------------
            */

            return response()->json([

                'status' =>
                    false,

                'message' =>
                    'Unable to create Bakong payment.',

                'error' =>
                    config('app.debug')
                        ? $e->getMessage()
                        : null,

            ], 500);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | PAYMENT STATUS
    |--------------------------------------------------------------------------
    |
    | This endpoint is called repeatedly by InvoiceCreate.vue.
    |
    | It checks Bakong using the payment_md5 stored on the invoice.
    |
    */
    public function paymentStatus(
        Invoice $invoice,
        BakongService $bakongService
    ): JsonResponse {

        try {

            /*
            |--------------------------------------------------------------------------
            | REFRESH
            |--------------------------------------------------------------------------
            */

            $invoice->refresh();


            /*
            |--------------------------------------------------------------------------
            | ALREADY PAID
            |--------------------------------------------------------------------------
            */

            $paymentStatus =
                strtolower(
                    (string)
                    (
                        $invoice->payment_status
                        ?? 'pending'
                    )
                );

            $invoiceStatus =
                strtolower(
                    (string)
                    (
                        $invoice->status
                        ?? 'pending'
                    )
                );


            if (
                $paymentStatus === 'paid' ||
                $invoiceStatus === 'paid'
            ) {

                return response()->json([

                    'status' =>
                        true,

                    'message' =>
                        'Payment already completed.',

                    'data' => [

                        'invoice_id' =>
                            $invoice->id,

                        'invoice_no' =>
                            $invoice->invoice_no,

                        'status' =>
                            $invoice->status,

                        'invoice_status' =>
                            $invoice->status,

                        'payment_status' =>
                            'paid',

                        'normalized_status' =>
                            'Paid',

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

                        'payment_md5' =>
                            $invoice->payment_md5,

                        'paid_at' =>
                            $invoice->paid_at,
                    ],
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | CANCELLED
            |--------------------------------------------------------------------------
            */

            if (
                $invoiceStatus === 'cancelled'
            ) {

                return response()->json([

                    'status' =>
                        true,

                    'message' =>
                        'Invoice is cancelled.',

                    'data' => [

                        'invoice_id' =>
                            $invoice->id,

                        'invoice_no' =>
                            $invoice->invoice_no,

                        'status' =>
                            'Cancelled',

                        'invoice_status' =>
                            'Cancelled',

                        'payment_status' =>
                            'cancelled',

                        'normalized_status' =>
                            'Cancelled',
                    ],
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | CHECK MD5
            |--------------------------------------------------------------------------
            */

            $md5 =
                trim(
                    (string)
                    (
                        $invoice->payment_md5
                        ?? ''
                    )
                );


            /*
            |--------------------------------------------------------------------------
            | NO MD5
            |--------------------------------------------------------------------------
            */

            if ($md5 === '') {

                return response()->json([

                    'status' =>
                        true,

                    'message' =>
                        'Payment is waiting for a Bakong transaction.',

                    'data' => [

                        'invoice_id' =>
                            $invoice->id,

                        'invoice_no' =>
                            $invoice->invoice_no,

                        'status' =>
                            'Pending',

                        'invoice_status' =>
                            $invoice->status,

                        'payment_status' =>
                            'pending',

                        'normalized_status' =>
                            'Pending',

                        'payment_method' =>
                            $invoice->payment_method,

                        'payment_currency' =>
                            $invoice->payment_currency,

                        'payment_amount' =>
                            $invoice->payment_amount,

                        'payment_reference' =>
                            $invoice->payment_reference,

                    ],
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | CHECK BAKONG
            |--------------------------------------------------------------------------
            */

            $bakongResponse =
                $bakongService
                    ->checkTransactionByMd5(
                        $md5
                    );


            /*
            |--------------------------------------------------------------------------
            | BAKONG HAS PAYMENT
            |--------------------------------------------------------------------------
            */

            if (
                $bakongResponse['success'] === true
            ) {

                $transaction =
                    $bakongResponse['data'];


                /*
                |--------------------------------------------------------------------------
                | EXPECTED VALUES
                |--------------------------------------------------------------------------
                */

                $expectedAmount =
                    (float)
                    $invoice->payment_amount;

                $expectedCurrency =
                    strtoupper(
                        (string)
                        $invoice->payment_currency
                    );


                /*
                |--------------------------------------------------------------------------
                | BAKONG VALUES
                |--------------------------------------------------------------------------
                */

                $receivedAmount =
                    (float)
                    (
                        $transaction['amount']
                        ?? 0
                    );

                $receivedCurrency =
                    strtoupper(
                        (string)
                        (
                            $transaction['currency']
                            ?? ''
                        )
                    );

                $toAccount =
                    trim(
                        (string)
                        (
                            $transaction['toAccountId']
                            ?? ''
                        )
                    );


                /*
                |--------------------------------------------------------------------------
                | EXPECTED ACCOUNT
                |--------------------------------------------------------------------------
                */

                $expectedAccount =
                    trim(
                        (string)
                        config(
                            'services.bakong.account_id'
                        )
                    );


                /*
                |--------------------------------------------------------------------------
                | VERIFY AMOUNT
                |--------------------------------------------------------------------------
                */

                $amountMatches =
                    abs(
                        $receivedAmount
                        -
                        $expectedAmount
                    ) < 0.01;


                /*
                |--------------------------------------------------------------------------
                | VERIFY CURRENCY
                |--------------------------------------------------------------------------
                */

                $currencyMatches =
                    $receivedCurrency
                    ===
                    $expectedCurrency;


                /*
                |--------------------------------------------------------------------------
                | VERIFY DESTINATION ACCOUNT
                |--------------------------------------------------------------------------
                */

                $accountMatches =
                    $expectedAccount === ''
                    ||
                    $toAccount === ''
                    ||
                    $toAccount === $expectedAccount;


                /*
                |--------------------------------------------------------------------------
                | SECURITY CHECK
                |--------------------------------------------------------------------------
                |
                | Do NOT mark an invoice as paid merely because
                | Bakong returned a transaction.
                |
                | Amount + currency + destination must match.
                |
                */

                if (
                    !$amountMatches ||
                    !$currencyMatches ||
                    !$accountMatches
                ) {

                    Log::warning(
                        'Bakong payment mismatch',
                        [

                            'invoice_id' =>
                                $invoice->id,

                            'expected_amount' =>
                                $expectedAmount,

                            'received_amount' =>
                                $receivedAmount,

                            'expected_currency' =>
                                $expectedCurrency,

                            'received_currency' =>
                                $receivedCurrency,

                            'expected_account' =>
                                $expectedAccount,

                            'received_account' =>
                                $toAccount,

                            'md5' =>
                                $md5,
                        ]
                    );


                    return response()->json([

                        'status' =>
                            true,

                        'message' =>
                            'Bakong transaction found, but payment details do not match this invoice.',

                        'data' => [

                            'invoice_id' =>
                                $invoice->id,

                            'invoice_no' =>
                                $invoice->invoice_no,

                            'status' =>
                                'Pending',

                            'invoice_status' =>
                                $invoice->status,

                            'payment_status' =>
                                'pending',

                            'normalized_status' =>
                                'Pending',

                            'payment_method' =>
                                'KHQR',

                            'payment_currency' =>
                                $invoice->payment_currency,

                            'payment_amount' =>
                                $invoice->payment_amount,

                            'payment_reference' =>
                                $invoice->payment_reference,

                            'payment_md5' =>
                                $invoice->payment_md5,

                            'verification_error' =>
                                true,
                        ],
                    ]);
                }


                /*
                |--------------------------------------------------------------------------
                | TRANSACTION HASH
                |--------------------------------------------------------------------------
                */

                $transactionHash =
                    $transaction['hash']
                    ?? null;


                /*
                |--------------------------------------------------------------------------
                | MARK INVOICE PAID
                |--------------------------------------------------------------------------
                */

                DB::transaction(
                    function () use (
                        $invoice,
                        $transactionHash
                    ) {

                        $lockedInvoice =
                            Invoice::whereKey(
                                $invoice->id
                            )
                            ->lockForUpdate()
                            ->first();


                        if (
                            !$lockedInvoice
                        ) {

                            throw new \RuntimeException(
                                'Invoice not found.'
                            );
                        }


                        /*
                        |--------------------------------------------------------------------------
                        | CHECK AGAIN
                        |--------------------------------------------------------------------------
                        */

                        if (
                            strtolower(
                                (string)
                                $lockedInvoice->payment_status
                            ) === 'paid'
                            ||
                            strtolower(
                                (string)
                                $lockedInvoice->status
                            ) === 'paid'
                        ) {

                            return;
                        }


                        /*
                        |--------------------------------------------------------------------------
                        | MARK PAID
                        |--------------------------------------------------------------------------
                        */

                        $lockedInvoice->update([

                            'status' =>
                                'Paid',

                            'payment_status' =>
                                'paid',

                            'payment_transaction_id' =>
                                $transactionHash
                                ??
                                $lockedInvoice
                                    ->payment_transaction_id,

                            'paid_at' =>
                                now(),
                        ]);
                    }
                );


                /*
                |--------------------------------------------------------------------------
                | REFRESH
                |--------------------------------------------------------------------------
                */

                $invoice->refresh();


                /*
                |--------------------------------------------------------------------------
                | SUCCESS
                |--------------------------------------------------------------------------
                */

                return response()->json([

                    'status' =>
                        true,

                    'message' =>
                        'Bakong payment received successfully.',

                    'data' => [

                        'invoice_id' =>
                            $invoice->id,

                        'invoice_no' =>
                            $invoice->invoice_no,

                        'status' =>
                            'Paid',

                        'invoice_status' =>
                            'Paid',

                        'payment_status' =>
                            'paid',

                        'normalized_status' =>
                            'Paid',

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

                        'payment_md5' =>
                            $invoice->payment_md5,

                        'paid_at' =>
                            $invoice->paid_at,

                    ],
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | BAKONG HAS NOT FOUND PAYMENT YET
            |--------------------------------------------------------------------------
            */

            return response()->json([

                'status' =>
                    true,

                'message' =>
                    $bakongResponse['response_message']
                    ??
                    'Payment is still pending.',

                'data' => [

                    'invoice_id' =>
                        $invoice->id,

                    'invoice_no' =>
                        $invoice->invoice_no,

                    'status' =>
                        'Pending',

                    'invoice_status' =>
                        $invoice->status,

                    'payment_status' =>
                        'pending',

                    'normalized_status' =>
                        'Pending',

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

                    'payment_md5' =>
                        $invoice->payment_md5,

                ],
            ]);


        } catch (\Throwable $e) {

            Log::error(
                'Bakong payment status check failed',
                [

                    'invoice_id' =>
                        $invoice->id
                        ?? null,

                    'invoice_no' =>
                        $invoice->invoice_no
                        ?? null,

                    'error' =>
                        $e->getMessage(),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),
                ]
            );


            /*
            |--------------------------------------------------------------------------
            | IMPORTANT
            |--------------------------------------------------------------------------
            |
            | Return HTTP 200 here instead of 500.
            |
            | Your InvoiceCreate.vue polling code can continue polling.
            |
            */

            return response()->json([

                'status' =>
                    true,

                'message' =>
                    'Unable to verify payment with Bakong right now.',

                'data' => [

                    'invoice_id' =>
                        $invoice->id,

                    'invoice_no' =>
                        $invoice->invoice_no,

                    'status' =>
                        'Pending',

                    'invoice_status' =>
                        $invoice->status,

                    'payment_status' =>
                        $invoice->payment_status
                        ?? 'pending',

                    'normalized_status' =>
                        'Pending',

                    'payment_method' =>
                        $invoice->payment_method,

                    'payment_currency' =>
                        $invoice->payment_currency,

                    'payment_amount' =>
                        $invoice->payment_amount,

                    'payment_reference' =>
                        $invoice->payment_reference,

                    'payment_md5' =>
                        $invoice->payment_md5,
                ],
            ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | MANUAL PAYMENT CONFIRMATION
    |--------------------------------------------------------------------------
    |
    | Keep this endpoint as a fallback for admin/cashier.
    |
    */
    public function confirmPayment(
        Request $request,
        Invoice $invoice
    ): JsonResponse {

        try {

            /*
            |--------------------------------------------------------------------------
            | VALIDATION
            |--------------------------------------------------------------------------
            */

            $validated =
                $request->validate([
                    'transaction_id' => [
                        'required',
                        'string',
                        'max:255',
                    ],
                ]);


            /*
            |--------------------------------------------------------------------------
            | REFRESH
            |--------------------------------------------------------------------------
            */

            $invoice->refresh();


            /*
            |--------------------------------------------------------------------------
            | ALREADY PAID
            |--------------------------------------------------------------------------
            */

            if (
                $invoice->status === 'Paid' ||
                $invoice->payment_status === 'paid'
            ) {

                return response()->json([

                    'status' =>
                        true,

                    'message' =>
                        'Invoice is already paid.',

                    'data' =>
                        $invoice,

                ]);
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
            | MARK PAID
            |--------------------------------------------------------------------------
            */

            DB::transaction(
                function () use (
                    $invoice,
                    $validated
                ) {

                    $lockedInvoice =
                        Invoice::whereKey(
                            $invoice->id
                        )
                        ->lockForUpdate()
                        ->first();


                    if (
                        !$lockedInvoice
                    ) {

                        throw new \RuntimeException(
                            'Invoice not found.'
                        );
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | CHECK AGAIN
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $lockedInvoice->status === 'Paid' ||
                        $lockedInvoice->payment_status === 'paid'
                    ) {

                        return;
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | UPDATE
                    |--------------------------------------------------------------------------
                    */

                    $lockedInvoice->update([

                        'status' =>
                            'Paid',

                        'payment_status' =>
                            'paid',

                        'payment_transaction_id' =>
                            $validated[
                                'transaction_id'
                            ],

                        'paid_at' =>
                            now(),
                    ]);
                }
            );


            /*
            |--------------------------------------------------------------------------
            | REFRESH
            |--------------------------------------------------------------------------
            */

            $invoice->refresh();


            /*
            |--------------------------------------------------------------------------
            | RESPONSE
            |--------------------------------------------------------------------------
            */

            return response()->json([

                'status' =>
                    true,

                'message' =>
                    'Payment confirmed successfully.',

                'data' => [

                    'invoice_id' =>
                        $invoice->id,

                    'invoice_no' =>
                        $invoice->invoice_no,

                    'status' =>
                        'Paid',

                    'payment_status' =>
                        'paid',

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

                    'payment_md5' =>
                        $invoice->payment_md5,

                    'paid_at' =>
                        $invoice->paid_at,
                ],

            ]);

        } catch (\Throwable $e) {

            Log::error(
                'Manual payment confirmation failed',
                [

                    'invoice_id' =>
                        $invoice->id
                        ?? null,

                    'error' =>
                        $e->getMessage(),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),
                ]
            );


            return response()->json([

                'status' =>
                    false,

                'message' =>
                    'Unable to confirm payment.',

                'error' =>
                    config('app.debug')
                        ? $e->getMessage()
                        : null,

            ], 500);
        }
    }
}