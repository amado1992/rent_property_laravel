<?php

namespace Modules\User\Models;

use Spatie\Permission\Models\Role as SpatieRole;

/**
 * Class Role
 * @package Modules\User\Models
 *
 * @OA\Schema (
 *     schema = "CreateRole",
 *     required={"name", "permissions"},
 *     @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="permissions",
 *          description="permissions",
 *          type="array",
 *          @OA\Items (type="string")
 *     )
 * )
 *
 * @OA\Schema (
 *     schema = "UpdateRole",
 *     required={"name", "permissions"},
 *     @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="permissions",
 *          description="permissions",
 *          type="array",
 *          @OA\Items (type="string")
 *     )
 * )
 */
class Role extends SpatieRole
{
    protected $guard_name = 'api';
}
