<?php

use Dedoc\Scramble\Http\Middleware\RestrictedDocsAccess;

return [
    'api_path' => 'api',

    'api_domain' => null,

    'export_path' => 'api.json',

    'cache' => [
        'key' => 'scramble.openapi',
        'store' => 'file',
    ],

    'openapi_version' => \Dedoc\Scramble\OpenApiVersion::V3_1,

    'info' => [
        'version' => env('API_VERSION', '0.0.1'),

        'description' => <<<'MD'
# REST API Data Wilayah

REST API ini digunakan untuk mengelola data wilayah administratif Indonesia,
yang terdiri dari Provinsi (Province), Kota (City), dan Kecamatan (District).

## Autentikasi

API menggunakan autentikasi JWT (JSON Web Token).

1. Login melalui `POST /auth/login` menggunakan email dan password.
2. Salin nilai `access_token` dari respons login.
3. Sertakan token pada setiap endpoint yang membutuhkan autentikasi
   melalui header:

   `Authorization: Bearer <access_token>`

Token berlaku selama 60 menit.

Endpoint autentikasi:
- `POST /auth/login` — Login dan memperoleh token.
- `POST /auth/refresh` — Memperbarui token.
- `GET /auth/me` — Melihat informasi pengguna yang sedang login.
- `POST /auth/logout` — Logout dan membatalkan token.

## Hak Akses Pengguna

Seluruh endpoint data wilayah memerlukan autentikasi.

| Role | Hak Akses |
|------|-----------|
| Admin | Membaca, menambah, mengubah, dan menghapus Province, City, dan District. Admin juga dapat memulihkan City dan District yang terhapus. |
| Operator | Membaca serta mengelola (menambah, mengubah, dan menghapus) City dan District. |
| User (Mahasiswa) | Hanya membaca data Province, City, dan District. |

## Data Wilayah

### Province
Mengelola data provinsi beserta informasi wilayahnya.

### City
Mengelola data kota berdasarkan provinsi.

### District
Mengelola data kecamatan berdasarkan kota.

## Penghapusan dan Pemulihan Data

Penghapusan data menggunakan mekanisme Soft Deletes sehingga data masih dapat dipulihkan.

- Penghapusan City ditolak dengan HTTP 409 apabila masih memiliki District aktif.
- Pemulihan City ditolak dengan HTTP 409 apabila Province induknya masih terhapus.
- Pemulihan District ditolak dengan HTTP 409 apabila City induknya masih terhapus.
- Data yang tidak ditemukan atau tidak tersedia untuk dipulihkan menghasilkan HTTP 404.

## Audit Log

Setiap aktivitas pembuatan, perubahan, penghapusan, dan pemulihan data wilayah dicatat melalui audit log.

Informasi audit meliputi:
- Jenis aktivitas.
- ID pengguna yang melakukan aktivitas.
- ID data yang berubah.
- Nilai lama dan nilai baru dari kolom yang berubah.
- Request ID untuk identifikasi permintaan API.
MD,
    ],

    'ui' => [
        'title' => null,
    ],

    'dev_tools' => [
        'enabled' => env('SCRAMBLE_DEV_TOOLS', env('APP_DEBUG', false)),
    ],

    'renderer' => 'elements',

    'renderers' => [
        'elements' => [
            'view' => 'scramble::docs',
            'theme' => 'light',
            'hideTryIt' => false,
            'hideSchemas' => false,
            'logo' => '',
            'tryItCredentialsPolicy' => 'include',
            'layout' => 'responsive',
            'router' => 'hash',
        ],

        'scalar' => [
            'view' => 'scramble::scalar',
            'cdn' => 'https://cdn.jsdelivr.net/npm/@scalar/api-reference',
            'theme' => 'laravel',
            'proxyUrl' => 'https://proxy.scalar.com',
            'darkMode' => false,
            'showDeveloperTools' => 'never',
            'agent' => ['disabled' => true],
            'credentials' => 'include',
        ],

        'fabric' => [
            'view' => 'scramble::fabric',
        ],
    ],

    'servers' => null,

    'enum_cases_description_strategy' => 'description',

    'enum_cases_names_strategy' => false,

    'enum_cases_auto_description_strategy' => false,

    'flatten_deep_query_parameters' => true,

    'middleware' => [
        'web',
        RestrictedDocsAccess::class,
    ],

    'extensions' => [],

    'security_strategy' => \Dedoc\Scramble\SecurityDocumentation\MiddlewareAuthSecurityStrategy::class,
];
