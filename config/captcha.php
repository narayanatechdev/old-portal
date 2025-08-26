<?php

return [
    'use' => 'default',

    'default' => [
        'length' => 5,
        'width' => 120,
        'height' => 36,
        'quality' => 120,
        'lines' => 0,
        'math' => false,
        'expire' => 60,
    ],

    'flat' => [
        'length' => 5,
        'width' => 120,
        'height' => 36,
        'quality' => 90,
        'lines' => 6,
        'bgImage' => false,
        'bgColor' => '#ecf2f4',
        'fontColors' => ['#2c3e50', '#c0392b', '#16a085', '#f39c12', '#2980b9'],
        'contrast' => -5,
    ],

    'mini' => [
        'length' => 3,
        'width' => 60,
        'height' => 32,
    ],

    'inverse' => [
        'length' => 4,
        'width' => 120,
        'height' => 36,
        'quality' => 90,
        'sensitive' => false,
        'angle' => 0,
        'sharpen' => 10,
        'blur' => 2,
        'invert' => true,
        'contrast' => -5,
    ],
];
