<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Images Path
    |--------------------------------------------------------------------------
    | This option controls the default path to images folder used in the
    | reports templates. You may change these defaults as required, but they're
    | a perfect start for most applications.
    |
    */
    'imagespath' => 'templates/images/',

    /*
    |--------------------------------------------------------------------------
    | Save Path
    |--------------------------------------------------------------------------
    | This option controls the default ouput folder used in the for export
    | the reports. By default the path is <storage/public/ireport>. You may change
    | these defaults as required, but they're a perfect start for most
    | applications.
    |
    */
    'savepath' => 'ireport',


    /*
    |--------------------------------------------------------------------------
    | Enable intl
    |--------------------------------------------------------------------------
    | This variable allow use NumberFormatter (intl) or native number_format
    | function for take format the numeric output width different patterns.
    |
    */
    'enable_intl' => false,

    /*
    |--------------------------------------------------------------------------
    | Default locale format
    |--------------------------------------------------------------------------
    | This variable controls the default value in the localization of formatted
    | number tha have the application.
    |
    */
    'default_locale_format' => 'en_US',

    /*
    |--------------------------------------------------------------------------
    | Number Format Locale
    |--------------------------------------------------------------------------
    | This variable controls the default value in the localization of formatted
    | number.
    |
    */
    'number_format_locale' => 'de_DE',

    /*
    |--------------------------------------------------------------------------
    | Grouping separator symbol
    |--------------------------------------------------------------------------
    | This variable controls the default value in the thousands separator of
    | a formatted number.
    |
    */
    'grouping_separator_symbol' => '.',

    /*
    |--------------------------------------------------------------------------
    | Grouping separator symbol
    |--------------------------------------------------------------------------
    | This variable controls the default value in the thousands separator of
    | a formatted number.
    |
    */
    'decimal_precision' => 2,

    /*
    |--------------------------------------------------------------------------
    | Decimal separator symbol
    |--------------------------------------------------------------------------
    | This variable controls the default value in the decimal separator of
    | a formatted number.
    |
    */
    'decimal_separator_symbol' => ',',

    /*
    |--------------------------------------------------------------------------
    | Currency symbol
    |--------------------------------------------------------------------------
    | This variable controls the default value in the decimal separator of
    | a formatted number, by default is (€).
    |
    */
    'currency_symbol' => utf8_encode(chr(128))

];
