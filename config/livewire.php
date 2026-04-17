<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Public Asset Path
    |--------------------------------------------------------------------------
    */
    'public_asset_path' => '/livewire-7d47c01d',

    /*
    |--------------------------------------------------------------------------
    | Blade Optimization
    |--------------------------------------------------------------------------
    | You may enable Blade optimization to improve compile times and decrease
    | JavaScript bundle sizes. This feature requires JavaScript minification.
    */
    'blade_optimization_enabled' => false,

    /*
    |--------------------------------------------------------------------------
    | Manually Defer Hydration (Improve Performance)
    |--------------------------------------------------------------------------
    | If you are dealing with slow TTFB (Time To First Byte) issues,
    | You may defer hydration of Livewire components using this option.
    */
    'defer_hydration_enabled' => false,

    /*
    |--------------------------------------------------------------------------
    | Hydration Strategy
    |--------------------------------------------------------------------------
    */
    'hydration_strategy' => 'live_wire',

    /*
    |--------------------------------------------------------------------------
    | Component Name Suffix
    |--------------------------------------------------------------------------
    */
    'component_name_suffix' => null,

    /*
    |--------------------------------------------------------------------------
    | Livewire Update Model
    |--------------------------------------------------------------------------
    | By default, Livewire syncs data from your component's public properties
    | to your view. You can switch to "eager" or "deferred" modes.
    */
    'update_model_strategy' => 'entangle',

    /*
    |--------------------------------------------------------------------------
    | Polling Direction
    |--------------------------------------------------------------------------
    */
    'polling_direction' => 'in',

    /*
    |--------------------------------------------------------------------------
    | Namespace
    |--------------------------------------------------------------------------
    */
    'namespace' => 'App\\Livewire',

    /*
    |--------------------------------------------------------------------------
    | Class Namespace
    |--------------------------------------------------------------------------
    */
    'class_namespace' => 'App\\Livewire',

    /*
    |--------------------------------------------------------------------------
    | Directories
    |--------------------------------------------------------------------------
    */
    'directories' => [
        app_path('Livewire'),
    ],

    /*
    |--------------------------------------------------------------------------  
    | Computed Property Caching
    |--------------------------------------------------------------------------
    */
    'computed_property_caching' => true,
];
