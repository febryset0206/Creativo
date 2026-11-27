
<?php

return [

    // Potongan platform sebesar 10%
    'platform_fee_rate' => (float) env(
        'CREATIVO_PLATFORM_FEE_RATE',
        0.10
    ),

    // Tujuan pencairan yang didukung
    'payout_providers' => [

        'bca' => [
            'label' => 'Bank BCA',
            'account_type' => 'bank',
        ],

        'bni' => [
            'label' => 'Bank BNI',
            'account_type' => 'bank',
        ],

        'bri' => [
            'label' => 'Bank BRI',
            'account_type' => 'bank',
        ],

        'mandiri' => [
            'label' => 'Bank Mandiri',
            'account_type' => 'bank',
        ],

        'gopay' => [
            'label' => 'GoPay',
            'account_type' => 'ewallet',
        ],

        'ovo' => [
            'label' => 'OVO',
            'account_type' => 'ewallet',
        ],

        'dana' => [
            'label' => 'DANA',
            'account_type' => 'ewallet',
        ],

        'shopeepay' => [
            'label' => 'ShopeePay',
            'account_type' => 'ewallet',
        ],

    ],

];
