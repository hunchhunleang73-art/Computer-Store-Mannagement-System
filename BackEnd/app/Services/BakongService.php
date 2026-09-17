<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use KHQR\BakongKHQR;
use KHQR\Helpers\KHQRData;
use KHQR\Models\IndividualInfo;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class BakongService
{
    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION
    |--------------------------------------------------------------------------
    */

    private const USD_TO_KHR = 4100;

    /*
    | The installed KHQR package creates dynamic QR codes with
    | a 1-day expiration timestamp automatically.
    */
    private const QR_VALID_DAYS = 1;


    /**
     * Generate a dynamic Bakong KHQR.
     *
     * The invoice amount is embedded directly into the KHQR.
     *
     * Example:
     *
     * USD 100
     *     ↓
     * KHR 410,000
     *     ↓
     * Dynamic KHQR
     */
    public function generateQr(
        float $amount,
        string $currency = 'KHR',
        ?string $billNumber = null
    ): array {

        /*
        |--------------------------------------------------------------------------
        | NORMALIZE INPUT
        |--------------------------------------------------------------------------
        */

        $amount = round($amount, 2);

        $currency = strtoupper(
            trim($currency)
        );


        /*
        |--------------------------------------------------------------------------
        | VALIDATE AMOUNT
        |--------------------------------------------------------------------------
        */

        if ($amount <= 0) {

            throw new Exception(
                'Bakong payment amount must be greater than zero.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDATE CURRENCY
        |--------------------------------------------------------------------------
        */

        if (!in_array(
            $currency,
            ['USD', 'KHR'],
            true
        )) {

            throw new Exception(
                'Bakong currency must be USD or KHR.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | BAKONG CONFIGURATION
        |--------------------------------------------------------------------------
        */

        $accountId = trim(
            (string) config(
                'services.bakong.account_id'
            )
        );

        $merchantName = trim(
            (string) config(
                'services.bakong.merchant_name',
                'Computer Store'
            )
        );

        $merchantCity = trim(
            (string) config(
                'services.bakong.merchant_city',
                'PHNOM PENH'
            )
        );


        /*
        |--------------------------------------------------------------------------
        | CHECK ACCOUNT
        |--------------------------------------------------------------------------
        */

        if ($accountId === '') {

            throw new Exception(
                'BAKONG_ACCOUNT_ID is not configured.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CHECK MERCHANT NAME
        |--------------------------------------------------------------------------
        */

        if ($merchantName === '') {

            throw new Exception(
                'BAKONG_MERCHANT_NAME is not configured.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CHECK MERCHANT CITY
        |--------------------------------------------------------------------------
        */

        if ($merchantCity === '') {

            throw new Exception(
                'BAKONG_MERCHANT_CITY is not configured.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CURRENCY CODE
        |--------------------------------------------------------------------------
        */

        if ($currency === 'KHR') {

            $currencyCode =
                KHQRData::CURRENCY_KHR;

            /*
            | KHR must be a whole number.
            */
            $amount = (float) round($amount);

        } else {

            $currencyCode =
                KHQRData::CURRENCY_USD;
        }


        /*
        |--------------------------------------------------------------------------
        | UNIQUE BILL NUMBER
        |--------------------------------------------------------------------------
        |
        | This gives every QR its own invoice/payment reference.
        |
        */

        if (
            $billNumber === null ||
            trim($billNumber) === ''
        ) {

            $billNumber =
                'PAY-' .
                date('YmdHis') .
                '-' .
                strtoupper(
                    bin2hex(
                        random_bytes(3)
                    )
                );
        }

        $billNumber = trim($billNumber);


        /*
        |--------------------------------------------------------------------------
        | LIMIT BILL NUMBER
        |--------------------------------------------------------------------------
        |
        | KHQR additional data should stay reasonably short.
        |
        */

        if (strlen($billNumber) > 25) {

            $billNumber =
                substr(
                    $billNumber,
                    0,
                    25
                );
        }


        /*
        |--------------------------------------------------------------------------
        | GENERATION TIME
        |--------------------------------------------------------------------------
        */

        $generatedAt = now();

        /*
        | The installed package generates the dynamic QR expiration
        | automatically as 1 day from its current timestamp.
        */
        $expiresAt = $generatedAt->copy()->addDay();


        /*
        |--------------------------------------------------------------------------
        | GENERATE KHQR
        |--------------------------------------------------------------------------
        */

        try {

            $individualInfo =
                new IndividualInfo(

                    /*
                    |--------------------------------------------------------------------------
                    | Bakong account
                    |--------------------------------------------------------------------------
                    */

                    bakongAccountID:
                        $accountId,

                    /*
                    |--------------------------------------------------------------------------
                    | Merchant name
                    |--------------------------------------------------------------------------
                    */

                    merchantName:
                        $merchantName,

                    /*
                    |--------------------------------------------------------------------------
                    | Merchant city
                    |--------------------------------------------------------------------------
                    */

                    merchantCity:
                        $merchantCity,

                    /*
                    |--------------------------------------------------------------------------
                    | Acquiring bank
                    |--------------------------------------------------------------------------
                    */

                    acquiringBank:
                        null,

                    /*
                    |--------------------------------------------------------------------------
                    | Account information
                    |--------------------------------------------------------------------------
                    */

                    accountInformation:
                        null,

                    /*
                    |--------------------------------------------------------------------------
                    | Currency
                    |--------------------------------------------------------------------------
                    */

                    currency:
                        $currencyCode,

                    /*
                    |--------------------------------------------------------------------------
                    | Amount
                    |--------------------------------------------------------------------------
                    */

                    amount:
                        $amount,

                    /*
                    |--------------------------------------------------------------------------
                    | Bill number
                    |--------------------------------------------------------------------------
                    */

                    billNumber:
                        $billNumber,

                    /*
                    |--------------------------------------------------------------------------
                    | Store label
                    |--------------------------------------------------------------------------
                    */

                    storeLabel:
                        'Computer Store',

                    /*
                    |--------------------------------------------------------------------------
                    | Terminal label
                    |--------------------------------------------------------------------------
                    */

                    terminalLabel:
                        'POS',

                    /*
                    |--------------------------------------------------------------------------
                    | Mobile number
                    |--------------------------------------------------------------------------
                    */

                    mobileNumber:
                        null,

                    /*
                    |--------------------------------------------------------------------------
                    | Purpose
                    |--------------------------------------------------------------------------
                    */

                    purposeOfTransaction:
                        'Payment'
                );


            /*
            |--------------------------------------------------------------------------
            | GENERATE
            |--------------------------------------------------------------------------
            */

            $result =
                BakongKHQR::generateIndividual(
                    $individualInfo
                );


        } catch (\Throwable $e) {

            Log::error(
                'Bakong KHQR generation exception',
                [
                    'account_id' =>
                        $accountId,

                    'merchant_name' =>
                        $merchantName,

                    'merchant_city' =>
                        $merchantCity,

                    'amount' =>
                        $amount,

                    'currency' =>
                        $currency,

                    'bill_number' =>
                        $billNumber,

                    'generated_at' =>
                        $generatedAt->toDateTimeString(),

                    'error' =>
                        $e->getMessage(),

                    'exception' =>
                        get_class($e),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),
                ]
            );


            throw new Exception(
                'Unable to generate Bakong KHQR: ' .
                $e->getMessage()
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CHECK RESULT
        |--------------------------------------------------------------------------
        */

        if (!$result) {

            throw new Exception(
                'Bakong returned an empty response.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CHECK STATUS
        |--------------------------------------------------------------------------
        */

        $status =
            $result->status ?? null;


        if (!is_array($status)) {

            throw new Exception(
                'Invalid Bakong response status.'
            );
        }


        if (
            (int) (
                $status['code'] ?? 1
            ) !== 0
        ) {

            $message =
                $status['message']
                ??
                'Bakong rejected the KHQR request.';

            $errorCode =
                $status['errorCode']
                ?? null;


            throw new Exception(
                $message .
                (
                    $errorCode !== null
                        ? ' Error code: ' . $errorCode
                        : ''
                )
            );
        }


        /*
        |--------------------------------------------------------------------------
        | EXTRACT QR DATA
        |--------------------------------------------------------------------------
        */

        $data =
            $result->data ?? null;


        if (!is_array($data)) {

            throw new Exception(
                'Bakong returned invalid KHQR data.'
            );
        }


        $qr =
            $data['qr']
            ?? null;


        $md5 =
            $data['md5']
            ?? null;


        /*
        |--------------------------------------------------------------------------
        | CHECK QR
        |--------------------------------------------------------------------------
        */

        if (
            !is_string($qr) ||
            trim($qr) === ''
        ) {

            throw new Exception(
                'Bakong KHQR string is empty.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CHECK MD5
        |--------------------------------------------------------------------------
        */

        if (
            !is_string($md5) ||
            trim($md5) === ''
        ) {

            throw new Exception(
                'Bakong KHQR MD5 is empty.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | VERIFY KHQR CRC
        |--------------------------------------------------------------------------
        */

        try {

            $verification =
                BakongKHQR::verify(
                    $qr
                );


            if (
                isset($verification->isValid) &&
                $verification->isValid !== true
            ) {

                Log::warning(
                    'Generated Bakong KHQR failed local verification.',
                    [
                        'md5' =>
                            $md5,

                        'bill_number' =>
                            $billNumber,
                    ]
                );
            }


        } catch (\Throwable $e) {

            /*
            | Do not reject the QR because of a local
            | verification warning.
            */

            Log::warning(
                'Bakong KHQR verification warning.',
                [
                    'md5' =>
                        $md5,

                    'bill_number' =>
                        $billNumber,

                    'error' =>
                        $e->getMessage(),
                ]
            );
        }


        /*
        |--------------------------------------------------------------------------
        | GENERATE QR PNG
        |--------------------------------------------------------------------------
        */

        $qrImageBase64 = null;


        try {

            $builder =
                new Builder(

                    writer:
                        new PngWriter(),

                    data:
                        $qr,

                    size:
                        400,

                    margin:
                        20
                );


            $qrImage =
                $builder->build();


            $qrImageBase64 =
                $qrImage->getDataUri();


        } catch (\Throwable $e) {

            /*
            | QR string is still valid.
            |
            | Vue can generate the QR image itself using:
            |
            | QRCode.toDataURL(qr)
            |
            */

            Log::warning(
                'Bakong QR PNG generation failed.',
                [
                    'md5' =>
                        $md5,

                    'bill_number' =>
                        $billNumber,

                    'error' =>
                        $e->getMessage(),
                ]
            );
        }


        /*
        |--------------------------------------------------------------------------
        | LOG SUCCESS
        |--------------------------------------------------------------------------
        */

        Log::info(
            'Bakong KHQR generated successfully.',
            [
                'md5' =>
                    $md5,

                'bill_number' =>
                    $billNumber,

                'amount' =>
                    $amount,

                'currency' =>
                    $currency,

                'generated_at' =>
                    $generatedAt->toDateTimeString(),

                'expires_at' =>
                    $expiresAt->toDateTimeString(),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | RETURN
        |--------------------------------------------------------------------------
        */

        return [

            /*
            |--------------------------------------------------------------------------
            | Raw KHQR
            |--------------------------------------------------------------------------
            */

            'qr' =>
                $qr,


            /*
            |--------------------------------------------------------------------------
            | MD5
            |--------------------------------------------------------------------------
            */

            'md5' =>
                $md5,


            /*
            |--------------------------------------------------------------------------
            | QR image
            |--------------------------------------------------------------------------
            */

            'qr_image' =>
                $qrImageBase64,


            /*
            |--------------------------------------------------------------------------
            | Amount
            |--------------------------------------------------------------------------
            */

            'amount' =>
                $amount,


            /*
            |--------------------------------------------------------------------------
            | Currency
            |--------------------------------------------------------------------------
            */

            'currency' =>
                $currency,


            /*
            |--------------------------------------------------------------------------
            | Account
            |--------------------------------------------------------------------------
            */

            'account_id' =>
                $accountId,


            /*
            |--------------------------------------------------------------------------
            | Merchant
            |--------------------------------------------------------------------------
            */

            'merchant_name' =>
                $merchantName,


            /*
            |--------------------------------------------------------------------------
            | City
            |--------------------------------------------------------------------------
            */

            'merchant_city' =>
                $merchantCity,


            /*
            |--------------------------------------------------------------------------
            | Bill number
            |--------------------------------------------------------------------------
            */

            'bill_number' =>
                $billNumber,


            /*
            |--------------------------------------------------------------------------
            | QR generation time
            |--------------------------------------------------------------------------
            */

            'generated_at' =>
                $generatedAt->toIso8601String(),


            /*
            |--------------------------------------------------------------------------
            | QR expiration
            |--------------------------------------------------------------------------
            */

            'expires_at' =>
                $expiresAt->toIso8601String(),


            /*
            |--------------------------------------------------------------------------
            | QR validity
            |--------------------------------------------------------------------------
            */

            'expires_in_seconds' =>
                $generatedAt->diffInSeconds(
                    $expiresAt
                ),
        ];
    }


    /**
     * Check a Bakong transaction using KHQR MD5.
     */
    public function checkTransactionByMd5(
        string $md5
    ): array {

        $md5 =
            trim($md5);


        /*
        |--------------------------------------------------------------------------
        | VALIDATE MD5
        |--------------------------------------------------------------------------
        */

        if ($md5 === '') {

            throw new Exception(
                'Bakong MD5 is required.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | API TOKEN
        |--------------------------------------------------------------------------
        */

        $token =
            trim(
                (string) config(
                    'services.bakong.token'
                )
            );


        if ($token === '') {

            throw new Exception(
                'BAKONG_API_TOKEN is not configured.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | BAKONG CLIENT
        |--------------------------------------------------------------------------
        */

        try {

            $bakong =
                new BakongKHQR(
                    $token
                );


            /*
            |--------------------------------------------------------------------------
            | CHECK TRANSACTION
            |--------------------------------------------------------------------------
            */

            $response =
                $bakong->checkTransactionByMD5(
                    $md5
                );


        } catch (\Throwable $e) {

            Log::error(
                'Bakong transaction check exception',
                [
                    'md5' =>
                        $md5,

                    'error' =>
                        $e->getMessage(),

                    'exception' =>
                        get_class($e),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),
                ]
            );


            throw new Exception(
                'Unable to verify payment with Bakong: ' .
                $e->getMessage()
            );
        }


        /*
        |--------------------------------------------------------------------------
        | NORMALIZE RESPONSE
        |--------------------------------------------------------------------------
        */

        if (is_object($response)) {

            $response =
                json_decode(
                    json_encode($response),
                    true
                );
        }


        if (!is_array($response)) {

            throw new Exception(
                'Invalid response returned by Bakong.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | RESPONSE FIELDS
        |--------------------------------------------------------------------------
        */

        $responseCode =
            $response['responseCode']
            ?? null;


        $responseMessage =
            $response['responseMessage']
            ?? null;


        $errorCode =
            $response['errorCode']
            ?? null;


        $data =
            $response['data']
            ?? null;


        /*
        |--------------------------------------------------------------------------
        | SUCCESS
        |--------------------------------------------------------------------------
        */

        if (
            (int) $responseCode === 0 &&
            is_array($data)
        ) {

            return [

                'success' =>
                    true,

                'response_code' =>
                    0,

                'response_message' =>
                    $responseMessage,

                'error_code' =>
                    $errorCode,

                'data' =>
                    $data,
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | NOT PAID / NOT FOUND
        |--------------------------------------------------------------------------
        */

        return [

            'success' =>
                false,

            'response_code' =>
                $responseCode,

            'response_message' =>
                $responseMessage,

            'error_code' =>
                $errorCode,

            'data' =>
                null,
        ];
    }
}
