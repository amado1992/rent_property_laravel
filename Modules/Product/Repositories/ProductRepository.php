<?php

namespace Modules\Product\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\AnyFile;
use Modules\Common\Models\TemporaryFile;
use Modules\Product\Models\Product;
use App\Repositories\BaseRepository;

/**
 * Class ProductRepository
 * @package Modules\Product\Repositories
 * @version June 5, 2021, 2:16 am UTC
 */
class ProductRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'number',
        'description',
        'purchase_price',
        'sale_price',
        'taxes',
        'amount',
        'minimum_amount',
        'category',
        'catalogue_id',
        'unit_measurement_id'
    ];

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
        return Product::class;
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = Product::query();

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urlencode($val_search);

            $query->select('products.*');
            $query->where('products.number', 'like', "%$val_search%");
            $query->orWhere('products.description', 'like', "%$val_search%");
            $query->orWhere('products.name', 'like', "%$val_search%");
        } else {
            foreach ($filter as $filterField => $val) {
                $filter_new[] = $val;
            }
        }

        $query = buildFilterQuery($filter_new, $query, $orderBy, $direction);
        return $query->paginate($paginate);
    }

    public function createEntity($input)
    {
        return Product::create($input);
    }

    public function updateEntity($input, $id)
    {
        $product = Product::find($id);
        $product->fill($input);
        $product->save();

        $fileNotDeleteIds = [];

        if (isset($input['any_files']) && $input['any_files']) {
            foreach ($input['any_files'] as $url) {
                if ($url['id'] == 0) {
                    $url['products_id'] = $product->id;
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

        $fileDelete = AnyFile::query()->where('products_id', '=', $product->id)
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

        AnyFile::query()->where('products_id', '=', $product->id)
            ->whereNotIn('id', $fileNotDeleteIds)
            ->delete();

        return $product;
    }

    /**
     * @param $search
     * @param $productIds
     * @return LengthAwarePaginator|Builder[]|Collection
     */
    public function indexSearch($search, $productIds)
    {
        $query = Product::query();

        if (!empty($search)) {
            $search = urldecode($search);
            $search = trim($search);

            return $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%$search%")
                    ->orWhere('number', 'like', "%$search%")
                    ->orWhere('name', 'like', "%$search%");
            })->paginate(50);
        }

        if (!empty($productIds)) {
            return $query->whereIn('id', $productIds)->get();
        }

        return $query->paginate(50);
    }
}
