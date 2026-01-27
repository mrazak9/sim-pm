<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for all database work. Of course
    | you may use many connections at once using the Database library.
    |
    */

    'default' => env('DB_CONNECTION', 'mysql'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Here are each of the database connections setup for your application.
    | Of course, examples of configuring each database platform that is
    | supported by Laravel is shown below to make development simple.
    |
    |
    | All database work in Laravel is done through the PHP PDO facilities
    | so make sure you have the driver for your particular database of
    | choice installed on your machine before you begin development.
    |
    */

    'connections' => [

        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DATABASE_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
        ],

        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => 'prefer',
        ],

        // Legacy Database Connection (Aplikasi Lama)
        'simmutu' => [
            'driver' => env('SIMMUTU_DB_CONNECTION', 'pgsql'),
            'host' => env('SIMMUTU_DB_HOST', '127.0.0.1'),
            'port' => env('SIMMUTU_DB_PORT', '5432'),
            'database' => env('SIMMUTU_DB_DATABASE', 'simmutunewver'),
            'username' => env('SIMMUTU_DB_USERNAME', 'postgres'),
            'password' => env('SIMMUTU_DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => 'prefer',
        ],

        // SIAKAD Database Connection
        'siakad' => [
            'driver' => env('SIAKAD_DB_CONNECTION', 'pgsql'),
            'host' => env('SIAKAD_DB_HOST', '127.0.0.1'),
            'port' => env('SIAKAD_DB_PORT', '5432'),
            'database' => env('SIAKAD_DB_DATABASE', 'siakad_fix2025'),
            'username' => env('SIAKAD_DB_USERNAME', 'postgres'),
            'password' => env('SIAKAD_DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => 'prefer',
        ],

        // MUTU Database Connection (Schema mutu)
        'mutu' => [
            'driver' => env('MUTU_DB_CONNECTION', 'pgsql'),
            'host' => env('MUTU_DB_HOST', '127.0.0.1'),
            'port' => env('MUTU_DB_PORT', '5432'),
            'database' => env('MUTU_DB_DATABASE', 'siakad_fix2025'),
            'username' => env('MUTU_DB_USERNAME', 'postgres'),
            'password' => env('MUTU_DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'mutu',
            'sslmode' => 'prefer',
        ],

        // GATE Database Connection (Schema gate)
        'gate' => [
            'driver' => env('GATE_DB_CONNECTION', 'pgsql'),
            'host' => env('GATE_DB_HOST', '127.0.0.1'),
            'port' => env('GATE_DB_PORT', '5432'),
            'database' => env('GATE_DB_DATABASE', 'siakad_fix2025'),
            'username' => env('GATE_DB_USERNAME', 'postgres'),
            'password' => env('GATE_DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'gate',
            'sslmode' => 'prefer',
        ],

        // AKADEMIK Database Connection (Schema akademik)
        'akademik' => [
            'driver' => env('AKADEMIK_DB_CONNECTION', 'pgsql'),
            'host' => env('AKADEMIK_DB_HOST', '127.0.0.1'),
            'port' => env('AKADEMIK_DB_PORT', '5432'),
            'database' => env('AKADEMIK_DB_DATABASE', 'siakad_fix2025'),
            'username' => env('AKADEMIK_DB_USERNAME', 'postgres'),
            'password' => env('AKADEMIK_DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'akademik',
            'sslmode' => 'prefer',
        ],

        // SDM Database Connection (Schema sdm)
        'sdm' => [
            'driver' => env('SDM_DB_CONNECTION', 'pgsql'),
            'host' => env('SDM_DB_HOST', '127.0.0.1'),
            'port' => env('SDM_DB_PORT', '5432'),
            'database' => env('SDM_DB_DATABASE', 'siakad_fix2025'),
            'username' => env('SDM_DB_USERNAME', 'postgres'),
            'password' => env('SDM_DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'sdm',
            'sslmode' => 'prefer',
        ],

        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            // 'encrypt' => env('DB_ENCRYPT', 'yes'),
            // 'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', 'false'),
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run in the database.
    |
    */

    'migrations' => 'migrations',

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as APC or Memcached. Laravel makes it easy to dig right in.
    |
    */

    'redis' => [

        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_') . '_database_'),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
        ],

    ],

];

