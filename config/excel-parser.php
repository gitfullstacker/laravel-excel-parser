<?php
// config/excel-parser.php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Settings
    |--------------------------------------------------------------------------
    |
    | Configure default settings for Excel parsing
    |
    */

    'defaults' => [
        'worksheet' => null, // Default worksheet (null = active sheet)
        'header_row' => 1,   // Default header row number
        'start_row' => 1,    // Default start row for parsing
    ],

    /*
    |--------------------------------------------------------------------------
    | File Validation
    |--------------------------------------------------------------------------
    |
    | Configure file validation rules
    |
    */

    'validation' => [
        'max_size' => 10240, // Max file size in KB (10MB)
        'mimes' => [
            'xls',
            'xlsx',
            'csv',
            'ods',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Output Formatting
    |--------------------------------------------------------------------------
    |
    | Configure how data should be formatted
    |
    */

    'formatting' => [
        'trim_strings' => true,
        'convert_dates' => true,
        'null_values' => ['', 'NULL', 'null', 'N/A', 'n/a'],
    ],
];
