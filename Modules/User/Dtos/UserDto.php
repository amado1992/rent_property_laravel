<?php

namespace Modules\User\Dtos;

use Modules\Common\Dtos\BranchOfficeDto;
use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\User\Models\User;

/**
 * Class UserDto
 * @package Modules\User\Dtos
 *
 * @OA\Schema (
 *     schema="UserDto",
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
 *          property="last_name",
 *          description="last_name",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="email",
 *          description="email",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="email_verified_at",
 *          description="email_verified_at",
 *          type="string",
 *          format="date"
 *     ),
 *     @OA\Property (
 *          property="phone",
 *          description="phone",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="status",
 *          description="status",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="branch_office",
 *          description="branch_office",
 *          ref="#/components/schemas/BranchOfficeDto"
 *     ),
 *     @OA\Property (
 *          property="avatar",
 *          description="avatar",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="role",
 *          description="role",
 *          type="array",
 *          @OA\Items (ref ="#/components/schemas/RoleDto")
 *     )
 * )
 */
class UserDto
{
    use JsonSerializeTrait;

    public $id;
    public $name;
    public $last_name;
    public $email;
    public $email_verified_at;
    public $phone;
    public $status;
    public $branch_office;
    public $avatar;
    public $role;

    public function __construct(User $user)
    {
        $this->id = $user->id;
        $this->name = $user->name;
        $this->last_name = $user->last_name;
        $this->email = $user->email;
        $this->email_verified_at = $user->email_verified_at;
        $this->phone = $user->phone;
        $this->status = $user->status;
        $this->branch_office = $user->branchOffice ? new BranchOfficeDto($user->branchOffice) : '';
        $this->avatar = $user->file ? $user->file->url_complete : '';
        $this->role = new RoleDto($user->role);
    }
}
