<?php

return [
    // Estados de orden que permiten despacho a Shipday
    'allowed_statuses' => [
        'processing',
        'ready_for_pickup',
    ],

    // Estados de pago que permiten despacho (si existe payment_status)
    'allowed_payment_statuses' => [
        'paid',
        'authorized',
    ],
];


