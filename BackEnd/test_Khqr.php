<?php

require __DIR__ . '/vendor/autoload.php';

use KHQR\BakongKHQR;
use KHQR\Helpers\KHQRData;
use KHQR\Models\IndividualInfo;

try {

    $info = new IndividualInfo(
        'hun_chhunleang@bkrt',
        'Computer Store',
        'PHNOM PENH',
        null,
        null,
        KHQRData::CURRENCY_KHR,
        4100.0,
        'TEST-001'
    );

    $response = BakongKHQR::generateIndividual($info);

    echo "STATUS:\n";
    print_r($response->status);

    echo "\nDATA:\n";
    print_r($response->data);

    echo "\nFULL RESPONSE:\n";
    echo $response;

} catch (Throwable $e) {

    echo "ERROR:\n";
    echo get_class($e) . "\n";
    echo $e->getMessage() . "\n";
    echo $e->getFile() . ':' . $e->getLine() . "\n";
}