<?php

namespace Modules\Remission\Repositories;

use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\TemporaryFile;
use Modules\Configuration\Models\Configuration;
use Modules\Remission\Models\Remission;
use App\Repositories\BaseRepository;
use Modules\Remission\Models\RemissionProduct;
use Ozorrilla\IReportParser\IReportParser;

/**
 * Class RemissionRepository
 * @package Modules\Remission\Repositories
 * @version September 29, 2023, 10:15 am CDT
 */
class RemissionRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'number',
        'date',
        'address',
        'location',
        'receives',
        'observations',
        'quotation_id'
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
        return Remission::class;
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = Remission::query();

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);

        if ($exist_search) {
            $query->select('remissions.*');
            $query->leftJoin('quotations', 'quotations.id', '=', 'remissions.quotation_id');
            $query->where('remissions.number', 'like', "%$val_search%");
            $query->orWhere('remissions.address', 'like', "%$val_search%");
            $query->orWhere('remissions.location', 'like', "%$val_search%");
            $query->orWhere('remissions.receives', 'like', "%$val_search%");
            $query->orWhere('quotations.number', 'like', "%$val_search%");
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
        $remission = Remission::create($input);

        if (isset($input['products']) && $input['products']) {
            foreach ($input['products'] as $product) {
                $product['remission_id'] = $remission->id;
                RemissionProduct::create($product);
            }
        }

        return $remission;
    }

    public function updateEntity($input, $id)
    {
        $remission = Remission::find($id);
        $remission->fill($input);
        $remission->save();

        $remissionProductNotDeleteIds = [];
        if (isset($input['products']) && $input['products']) {
            foreach ($input['products'] as $product) {

                if ($product['id']) {
                    $remissionProduct = RemissionProduct::find($product['id']);
                    $remissionProduct->fill($product);
                    $remissionProduct->save();
                    $remissionProductNotDeleteIds[] = $product['id'];
                } else {
                    $product['remission_id'] = $remission->id;
                    $remissionProduct = RemissionProduct::create($product);
                    $remissionProductNotDeleteIds[] = $remissionProduct->id;
                }

            }
        }

        RemissionProduct::where('remission_id', $remission->id)
            ->whereNotIn('id', $remissionProductNotDeleteIds)
            ->delete();

        return $remission;
    }

    public function exportPdf($id)
    {
        $remission = Remission::find($id);

        $products = array();
        $count = 1;
        foreach ($remission->products as $remissionProduct) {
            $products[] = [
                'departure' => $count,
                'description' => $remissionProduct->description,
                'amount_piece' => $remissionProduct->amount_piece,
                'amount_kilograms' => $remissionProduct->amount_kilograms,
                'observations' => $remissionProduct->observations
            ];
            $count++;
        }

        $parameters = $this->getParametersToPrint($id);

        $path = base_path('Modules/Remission/Reports/');
        $xml_string = file_get_contents($path . "/remission.jrxml");
        $report = new IReportParser();
        $report->loadFromXml($xml_string, $products, $parameters);

        $name = 'Remision ' . $remission->number;
        $url = 'temporaryFiles/' . $name . '.pdf';
        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'PdfExport']);

        $report->show($name . '.pdf', 'F');
        return Storage::disk('public')->url($url);
    }

    public function getParametersToPrint($id)
    {
        $configuration = Configuration::find(1);

        $remission = Remission::find($id);

        return [
            'LOGO' => $configuration->file ? 'public/' . $configuration->file->url : null,
            'CELLPHONE' => $configuration->cellphone,
            'WEBSITE' => $configuration->website,
            'NUMBER' => $remission->number,
            'DATE' => $remission->date,
            'ADDRESS' => $remission->address,
            'LOCATION' => $remission->location,
            'RECEIVES' => $remission->receives,
            'OBSERVATIONS' => $remission->observations,
            'WATERMARK' => 'public/watermark/watermark.jpg'
        ];
    }
}
