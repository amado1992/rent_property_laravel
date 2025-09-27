<?php

namespace Modules\Inventory\Repositories;

use App\Repositories\BaseRepository;
use Modules\Inventory\Models\MotiveMovement;

/**
 * Class MotiveMovementRepository
 * @package Modules\Inventory\Repositories
 * @version July 9, 2021, 1:50 pm UTC
*/
class MotiveMovementRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'number',
        'name',
        'operation',
        'system',
        'description'
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model(): string
    {
        return MotiveMovement::class;
    }

    public function createEntity($input)
    {
        return MotiveMovement::create($input);
    }

    public function updateEntity($input, $id)
    {
        $motiveMovement = MotiveMovement::find($id);
        $motiveMovement->fill($input);
        $motiveMovement->save();

        return $motiveMovement;
    }
}
