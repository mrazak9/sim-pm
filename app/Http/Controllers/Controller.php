<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="SIM-PM API Documentation",
 *     description="API Documentation untuk Sistem Informasi Manajemen Penjaminan Mutu",
 *     @OA\Contact(
 *         email="admin@example.com"
 *     ),
 *     @OA\License(
 *         name="MIT",
 *         url="https://opensource.org/licenses/MIT"
 *     )
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="API Server"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Enter token in format: Bearer {token}"
 * )
 *
 * @OA\Tag(
 *     name="Authentication",
 *     description="Endpoints untuk autentikasi user"
 * )
 *
 * @OA\Tag(
 *     name="Dashboard",
 *     description="Endpoints untuk data dashboard"
 * )
 *
 * @OA\Tag(
 *     name="Admin",
 *     description="Endpoints untuk admin management"
 * )
 *
 * @OA\Tag(
 *     name="Users",
 *     description="Endpoints untuk user management"
 * )
 *
 * @OA\Tag(
 *     name="Master Data",
 *     description="Endpoints untuk master data"
 * )
 *
 * @OA\Tag(
 *     name="Akreditasi",
 *     description="Endpoints untuk modul akreditasi"
 * )
 *
 * @OA\Tag(
 *     name="Audit",
 *     description="Endpoints untuk modul audit"
 * )
 *
 * @OA\Tag(
 *     name="SPMI",
 *     description="Endpoints untuk modul SPMI"
 * )
 *
 * @OA\Tag(
 *     name="Kuesioner",
 *     description="Endpoints untuk modul kuesioner"
 * )
 *
 * @OA\Tag(
 *     name="Documents",
 *     description="Endpoints untuk document management"
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
