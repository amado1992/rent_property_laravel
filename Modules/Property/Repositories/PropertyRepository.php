<?php

namespace Modules\Property\Repositories;

use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\AnyFile;
use Modules\Common\Models\TemporaryFile;
use Modules\Property\Models\Property;
use Modules\Property\Models\ProprietaryProperty;

/**
 * Class Property Repository
 */
class PropertyRepository extends BaseRepository
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    /**
     * @var array
     */
    protected $fieldSearchable = [];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Property::class;
    }

    /**
     * Create
     */
    public function createEntity($input)
    {
        $property = Property::create($input);
        $property->address = $this->getAddress($property->id);
        $property->save();

        if (isset($input['proprietors_id']) && $input['proprietors_id']) {
            foreach ($input['proprietors_id'] as $id) {
                $proprietaryProperty = new ProprietaryProperty();
                $proprietaryProperty->proprietors_id = $id;
                $proprietaryProperty->properties_id = $property->id;

                $proprietaryProperty->save();
            }
        }

        return $property;
    }

    /**
     * Update
     */
    public function updateEntity($input, $id)
    {
        $property = $this->model()::find($id);
        $property->fill($input);
        $property->save();

        $proprietaryNotDeleteIds = [];
        $fileNotDeleteIds = [];

        if (isset($input['proprietors_id']) && $input['proprietors_id']) {
            foreach ($input['proprietors_id'] as $id) {
                $proprietaryProperty = ProprietaryProperty::query()->where('proprietors_id', $id)
                    ->where('properties_id', $property->id)->first();

                if ($proprietaryProperty) {
                    $proprietaryProperty->fill((array)$proprietaryProperty);
                    $proprietaryProperty->save();
                    $proprietaryNotDeleteIds[] = $id;
                } else {
                    $proprietaryProperty = new ProprietaryProperty();
                    $proprietaryProperty->proprietors_id = $id;
                    $proprietaryProperty->properties_id = $property->id;
                    $proprietaryProperty->save();
                    $proprietaryNotDeleteIds[] = $id;
                }
            }
        }

        if (isset($input['any_files']) && $input['any_files']) {
            foreach ($input['any_files'] as $url) {
                if ($url['id'] == 0) {
                    $url['properties_id'] = $property->id;
                    $file = AnyFile::query()->create($url);

                    $fileNotDeleteIds[] = $file->id;
                } else {
                    $file = AnyFile::query()->find($url['id']);
                    $file->post_image = $url['post_image'];
                    $file->save();

                    $fileNotDeleteIds[] = $url['id'];
                }
            }
        }

        $fileDelete = AnyFile::query()->where('properties_id', '=', $property->id)
            ->whereNotIn('id', $fileNotDeleteIds)
            ->get();

        foreach ($fileDelete as $file) {

            $temporaryFile = TemporaryFile::query()->where('url', '=', $file->url)->first();

            if (!empty($temporaryFile)) {
                $temporaryFile->forceDelete();
            } else {
                if (Storage::disk('public')->exists($file->url)) {
                    Storage::disk('public')->delete($file->url);
                }
            }
        }

        AnyFile::query()->where('properties_id', '=', $property->id)
            ->whereNotIn('id', $fileNotDeleteIds)
            ->delete();

        ProprietaryProperty::query()
            ->where('properties_id', $property->id)
            ->whereNotIn('proprietors_id', $proprietaryNotDeleteIds)
            ->delete();

        return $property;
    }

    /**
     * @param array $filter
     * @param string $orderBy
     * @param string $direction
     * @param int $paginate
     * @return mixed
     */
    public function filter(array $filter = [], string $orderBy = 'created_at', string $direction = 'ASC', int $paginate = 10)
    {
        $query = $this->queryBuild($filter, $orderBy, $direction);

        return $query->paginate($paginate);
    }

    /**
     * Query build
     */
    public function queryBuild($filter, $orderBy, $direction)
    {
        $query = $this->model()::query()->select('properties.*');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = trim($val_search);

            $query->where('properties.name', 'like', "%$val_search%")
                ->orWhere('properties.address', 'like', "%$val_search%")
                ->orWhere('properties.description', 'like', "%$val_search%")
                ->orWhere('properties.property_number', 'like', "%$val_search%");
        } else {
            foreach ($filter as $val) {
                $val[0] = 'properties.' . $val[0];
                $filter_new[] = $val;
            }
        }

        if ($orderBy !== 'created_at')
            $orderBy = $this->orderQueryBy($orderBy);

        return buildFilterQuery($filter_new, $query, $orderBy, $direction);
    }

    public function orderQueryBy($orderBy): string
    {
        $name = 'created_at';

        switch ($orderBy) {
            case 'name':
                $name = 'properties.name';
                break;
        }

        return $name;
    }

    public function indexSearch($search): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = $this->model()::query();

        if (!empty($search)) {
            $query->where('properties.name', 'like', "%$search%")
                ->orWhere('properties.address', 'like', "%$search%")
                ->orWhere('properties.description', 'like', "%$search%");
        }

        return $query->paginate(10);
    }

    public function getAddress($id): string
    {
        $property = Property::query()->findOrFail($id);

        $_postalCode = $property->postalCode()->first();
        $_cologne = $property->cologne()->first();
        $_location = $property->location()->first();
        $_municipality = $property->municipality()->first();
        $_stateCountry = $property->stateCountry()->first();
        $_country = $property->country()->first();


        $postalCode = !empty($_postalCode) ? $_postalCode->code : "";
        $cologne = !empty($_cologne) ? $_cologne->name : "";
        $location = !empty($_location) ? $_location->name : "";
        $municipality = !empty($_municipality) ? $_municipality->name : "";
        $state = !empty($_stateCountry) ? $_stateCountry->name : "";
        $country = !empty($_country) ? $_country->name : "";

        return implode(', ', array_filter([
            // Part 1
            trim(implode(' ', array_filter([
                $property->street,
                $property->exterior_number,
                $property->interior_number ? 'Int. ' . $property->interior_number : ""
            ]))),

            // Part 2
            'Col. ' . $cologne,

            // Part 3
            'CP ' . $postalCode,

            // Part 4 (opcional)
            $location,

            // Part 5
            $municipality,

            // Part 6
            $state,

            // Part 7 (opcional)
            $country
        ]));
    }
}

