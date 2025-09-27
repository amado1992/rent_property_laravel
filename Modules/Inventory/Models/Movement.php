<?php

namespace Modules\Inventory\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model as Model;
use Modules\Invoice\Models\Invoice;
use Modules\Purchase\Models\Purchase;
use Modules\User\Models\User;

/**
 * @OA\Schema (
 *      schema="CreateMovement",
 *      required={"date", "amount", "balance", "observation", "inventory_id", "motive_movement_id", "user_id"},
 *      @OA\Property (
 *          property="number",
 *          description="number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="date",
 *          description="date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="amount",
 *          description="amount",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="balance",
 *          description="balance",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="observation",
 *          description="observation",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="inventory_id",
 *          description="inventory_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="motive_movement_id",
 *          description="motive_movement_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="user_id",
 *          description="user_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="purchase_id",
 *          description="purchase_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="invoice_id",
 *          description="invoice_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateMovement",
 *      required={"date", "amount", "balance", "observation", "inventory_id", "motive_movement_id", "user_id"},
 *      @OA\Property (
 *          property="number",
 *          description="number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="date",
 *          description="date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="amount",
 *          description="amount",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="balance",
 *          description="balance",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="observation",
 *          description="observation",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="inventory_id",
 *          description="inventory_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="motive_movement_id",
 *          description="motive_movement_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="user_id",
 *          description="user_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="purchase_id",
 *          description="purchase_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="invoice_id",
 *          description="invoice_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 */
class Movement extends Model
{
    public $table = 'movements';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'number',
        'date',
        'amount',
        'balance',
        'observation',
        'inventory_id',
        'motive_movement_id',
        'user_id',
        'purchase_id',
        'invoice_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'number' => 'string',
        'date' => 'date',
        'amount' => 'decimal:2',
        'balance' => 'decimal:2',
        'observation' => 'string',
        'inventory_id' => 'integer',
        'motive_movement_id' => 'integer',
        'user_id' => 'integer',
        'purchase_id' => 'integer',
        'invoice_id' => 'integer'
    ];

    /**
     * Validation rules
     *
     * @param $id
     * @return array
     */
    public static function rules($id)
    {
        if (!$id) {
            return [
                'date' => 'required',
                'amount' => 'required',
                'balance' => 'required',
                'observation' => 'required',
                'inventory_id' => 'required',
                'motive_movement_id' => 'required',
                'user_id' => 'required'
            ];
        } else {
            return [
                'date' => 'required',
                'amount' => 'required',
                'balance' => 'required',
                'observation' => 'required',
                'inventory_id' => 'required',
                'motive_movement_id' => 'required',
                'user_id' => 'required'
            ];
        }
    }

    public function getDateAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'inventory_id');
    }

    public function motiveMovement()
    {
        return $this->belongsTo(MotiveMovement::class, 'motive_movement_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($movement) {
            $inventory = $movement->inventory;
            $last_movement = $inventory->movements()
                ->whereNotNull('number')
                ->get()
                ->last();

            $start = !empty($inventory->branchOffice) ? 'MI'. $inventory->branchOffice->serial : 'MI'.'C';

            $id = 1;
            if ($last_movement) {
                $number = explode("-", $last_movement->number)[1];
                $id = ($number * 1) + 1;
            }

            $movement->number = createUniqueCode($start, $id);
            $movement->save();
        });
    }
}
