<?php

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Modules\Common\Models\BranchOffice;
use Modules\Common\Models\StoreFile;
use Modules\ConsignmentNote\Models\ConsignmentNote;
use Modules\Travel\Models\Travel;
use Spatie\Permission\Contracts\Permission;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Spatie\Permission\Traits\HasRoles;

/**
 * Class User
 * @package Modules\User\Models
 *
 * @OA\Schema (
 *     schema = "CreateUser",
 *     required={"name", "last_name", "email", "password", "password_confirmation",
 *               "phone", "role_id", "cost_per_hour",  "commission_for_work", "branch_office_id"},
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
 *          property="password",
 *          description="password",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="password_confirmation",
 *          description="password_confirmation",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="phone",
 *          description="phone",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="role_id",
 *          description="role_id",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="cost_per_hour",
 *          description="cost_per_hour",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="commission_for_work",
 *          description="commission_for_work",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="branch_office_id",
 *          description="branch_office_id",
 *          type="integer",
 *          format="int32"
 *     )
 * )
 *
 * @OA\Schema (
 *     schema = "UpdateUser",
 *     required={"name", "last_name", "email", "phone", "role_id",
 *               "cost_per_hour",  "commission_for_work", "branch_office_id"},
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
 *          property="password",
 *          description="password",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="password_confirmation",
 *          description="password_confirmation",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="phone",
 *          description="phone",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="role_id",
 *          description="role_id",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="cost_per_hour",
 *          description="cost_per_hour",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="commission_for_work",
 *          description="commission_for_work",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="branch_office_id",
 *          description="branch_office_id",
 *          type="integer",
 *          format="int32"
 *     )
 * )
 *
 * @OA\Schema (
 *     schema = "UpdateUserPassword",
 *     required={"old_password", "password", "password_confirmation"},
 *     @OA\Property (
 *          property="old_password",
 *          description="old_password",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="password",
 *          description="password",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="password_confirmation",
 *          description="password_confirmation",
 *          type="string"
 *     )
 * )
 *
 * @OA\Schema (
 *     schema = "UpdateUserAccount",
 *     required={"name", "last_name", "email", "phone", "temporary_file_id"},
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
 *          property="phone",
 *          description="phone",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="temporary_file_id",
 *          description="temporary_file_id",
 *          type="integer",
 *          format="int32"
 *     )
 * )
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'last_name',
        'email',
        'password',
        'phone',
        'status',
        'branch_office_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Validation rules
     *
     * @return array
     * @var array
     */
    public static function rules($id)
    {
        if (!$id) {
            return [
                'name' => 'required',
                'last_name' => 'required',
                'email' => 'required|email|unique:users,email,NULL,id,deleted_at,NULL',
                'password' => 'required|confirmed|min:8',
                'phone' => 'required',
                'role_id' => 'required|exists:roles,id',
                'branch_office_id' => 'present|nullable|exists:branch_offices,id'
            ];
        } else {
            return [
                'name' => 'required',
                'last_name' => 'required',
                'email' => 'required|email|unique:users,email,' . $id . ',id,deleted_at,NULL',
                'phone' => 'required',
                'role_id' => 'required|exists:roles,id',
                'branch_office_id' => 'present|nullable|exists:branch_offices,id'
            ];
        }
    }

    public function hasPermissionTo($permission, $guardName = 'api'): bool
    {
        if (config('permission.enable_wildcard_permission', false)) {
            return $this->hasWildcardPermission($permission, $guardName);
        }

        $permissionClass = $this->getPermissionClass();

        if (is_string($permission)) {
            $permission = $permissionClass->findByName(
                $permission,
                $guardName ?? $this->getDefaultGuardName()
            );
        }

        if (is_int($permission)) {
            $permission = $permissionClass->findById(
                $permission,
                $guardName ?? $this->getDefaultGuardName()
            );
        }

        if (!$permission instanceof Permission) {
            throw new PermissionDoesNotExist;
        }

        return $this->hasDirectPermission($permission) || $this->hasPermissionViaRole($permission);
    }

    protected function getDefaultGuardName(): string
    {
        return 'api';
    }

    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = bcrypt($password);
    }

    public function findForPassport($username)
    {
        return $this->where('email', $username)->first();
    }

    public function getRoleAttribute()
    {
        return $this->roles()->first();
    }

    public function branchOffice()
    {
        return $this->belongsTo(BranchOffice::class, 'branch_office_id');
    }

    public function file()
    {
        return $this->morphOne(StoreFile::class, 'model');
    }

    public function consignmentNotes()
    {
        return $this->hasMany(ConsignmentNote::class, 'user_id');
    }

    public function sellerTravels()
    {
        return $this->hasMany(Travel::class, 'user_seller_id');
    }

    public function driverTravels()
    {
        return $this->hasMany(Travel::class, 'user_driver_id');
    }

    public static function boot()
    {
        parent::boot();

        static::deleted(function ($user) {
            $user->email = time() . '::' . $user->email;
            $user->save();

            if ($user->file)
                $user->file->delete();
        });
    }
}
