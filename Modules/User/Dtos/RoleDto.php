<?php

namespace Modules\User\Dtos;

use Modules\Common\Dtos\JsonSerializeTrait;
use Spatie\Permission\Models\Role;

/**
 * Class RoleDto
 * @package Modules\User\Dtos
 *
 * @OA\Schema (
 *     schema = "RoleDto",
 *     required={},
 *     @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="permissions",
 *          description="permissions",
 *          type="array",
 *          @OA\Items (
 *              type="object",
 *              @OA\Property (
 *                  property="id",
 *                  description="id",
 *                  type="integer",
 *                  format="int32"
 *              ),
 *              @OA\Property (
 *                  property="name",
 *                  description="name",
 *                  type="string"
 *              )
 *          )
 *     )
 * )
 */
class RoleDto
{
    use JsonSerializeTrait;

    public $id;
    public $name;
    public $permissions;

    public function __construct(Role $role)
    {
        $this->id = $role->id;
        $this->name = $role->name;

        foreach ($role->getAllPermissions() as $permission){
            $this->permissions[] = [
                'id' => $permission->id,
                'name' => $permission->name,
            ];
        }
    }
}
