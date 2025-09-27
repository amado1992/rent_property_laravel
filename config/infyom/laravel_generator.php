<?php

$module = 'Bank';

return [

    /*
    |--------------------------------------------------------------------------
    | Paths
    |--------------------------------------------------------------------------
    |
    */

    'path' => [

        'migration'         => base_path("Modules/$module/Database/Migrations/"),

        'model'             => base_path("Modules/$module/Models/"),

        'datatables'        => base_path("Modules/$module/DataTables/"),

        'repository'        => base_path("Modules/$module/Repositories/"),

        'routes'            => base_path("Modules/$module/routes/web.php"),

        'api_routes'        => base_path("Modules/$module/routes/api.php"),

        'request'           => base_path("Modules/$module/Http/Requests/"),

        'api_request'       => base_path("Modules/$module/Http/Requests/Api/"),

        'controller'        => base_path("Modules/$module/Http/Controllers/"),

        'api_controller'    => base_path("Modules/$module/Http/Controllers/Api/"),

        'api_resource'      => base_path("Modules/$module/Http/Resources/"),

        'repository_test'   => base_path("Modules/$module/tests/Repositories/"),

        'api_test'          => base_path("Modules/$module/tests/APIs/"),

        'tests'             => base_path("Modules/$module/tests/"),

        'views'             => base_path("Modules/$module/views/"),

        'schema_files'      => base_path("Modules/$module/model_schemas/"),

        'templates_dir'     => resource_path('infyom/infyom-generator-templates/'),

        'seeder'            => base_path("Modules/$module/Database/seeders/"),

        'database_seeder'   => database_path('seeders/DatabaseSeeder.php'),

        'factory'           => base_path("Modules/$module/Database/factories/"),

        'view_provider'     => app_path('Providers/ViewServiceProvider.php'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Namespaces
    |--------------------------------------------------------------------------
    |
    */

    'namespace' => [

        'model'             => "Modules\\$module\\Models",

        'datatables'        => "Modules\\$module\\DataTables",

        'repository'        => "Modules\\$module\\Repositories",

        'controller'        => "Modules\\$module\\Http\\Controllers",

        'api_controller'    => "Modules\\$module\\Http\\Controllers\\Api",

        'api_resource'      => "Modules\\$module\\Http\\Resources",

        'request'           => "Modules\\$module\\Http\\Requests",

        'api_request'       => "Modules\\$module\\Http\\Requests\\Api",

        'seeder'            => "Modules\\$module\\Database\\Seeders",

        'factory'           => "Modules\\$module\\Database\\factories",

        'repository_test'   => "Modules\\$module\\Tests\\Repositories",

        'api_test'          => "Modules\\$module\\Tests\\APIs",

        'tests'             => "Modules\\$module\\Tests",
    ],

    /*
    |--------------------------------------------------------------------------
    | Templates
    |--------------------------------------------------------------------------
    |
    */

    'templates'         => 'adminlte-templates',

    /*
    |--------------------------------------------------------------------------
    | Model extend class
    |--------------------------------------------------------------------------
    |
    */

    'model_extend_class' => 'Illuminate\Database\Eloquent\Model',

    /*
    |--------------------------------------------------------------------------
    | API routes prefix & version
    |--------------------------------------------------------------------------
    |
    */

    'api_prefix'  => 'api',

    'api_version' => "v1/$module",

    /*
    |--------------------------------------------------------------------------
    | Options
    |--------------------------------------------------------------------------
    |
    */

    'options' => [

        'softDelete' => true,

        'save_schema_file' => true,

        'localized' => false,

        'tables_searchable_default' => false,

        'repository_pattern' => true,

        'resources' => false,

        'excluded_fields' => ['id'], // Array of columns that doesn't required while creating module
    ],

    /*
    |--------------------------------------------------------------------------
    | Prefixes
    |--------------------------------------------------------------------------
    |
    */

    'prefixes' => [

        'route' => '',  // using admin will create route('admin.?.index') type routes

        'path' => '',

        'view' => '',  // using backend will create return view('backend.?.index') type the backend views directory

        'public' => '',
    ],

    /*
    |--------------------------------------------------------------------------
    | Add-Ons
    |--------------------------------------------------------------------------
    |
    */

    'add_on' => [

        'swagger'       => true,

        'tests'         => false,

        'datatables'    => false,

        'menu'          => [

            'enabled'       => false,

            'menu_file'     => 'layouts/menu.blade.php',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Timestamp Fields
    |--------------------------------------------------------------------------
    |
    */

    'timestamps' => [

        'enabled'       => true,

        'created_at'    => 'created_at',

        'updated_at'    => 'updated_at',

        'deleted_at'    => 'deleted_at',
    ],

    /*
    |--------------------------------------------------------------------------
    | Save model files to `App/Models` when use `--prefix`. see #208
    |--------------------------------------------------------------------------
    |
    */
    'ignore_model_prefix' => false,

    /*
    |--------------------------------------------------------------------------
    | Specify custom doctrine mappings as per your need
    |--------------------------------------------------------------------------
    |
    */
    'from_table' => [

        'doctrine_mappings' => [],
    ],

];
