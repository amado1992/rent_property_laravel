<?php

namespace Modules\Configuration\Repositories;

use Illuminate\Support\Facades\Storage;
use Modules\Common\Exceptions\TemporaryFileNotModelException;
use Modules\Common\Models\StoreFile;
use Modules\Common\Models\TemporaryFile;
use Modules\Configuration\Models\Configuration;
use App\Repositories\BaseRepository;

/**
 * Class ConfigurationRepository
 * @package Modules\Configuration\Repositories
 * @version November 1, 2022, 11:43 am CST
*/
class ConfigurationRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'trade_name',
        'reason_social',
        'rfc',
        'email',
        'cellphone',
        'website',
        'street',
        'exterior_number',
        'interior_number',
        'fiscal_regimen_id',
        'cologne_id',
        'location_id',
        'municipality_id',
        'state_country_id',
        'country_id',
        'postal_code_id'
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
        return Configuration::class;
    }

    public function updateEntity($input)
    {
        $configuration = Configuration::find(1);

        if($input['temporary_file_id']) {
            $existFile = TemporaryFile::where('model', 'Configuration')
                ->where('id', $input['temporary_file_id'])
                ->count();
            if ($existFile == 0)
                throw new TemporaryFileNotModelException();

            if ($configuration->file)
                $configuration->file->delete();

            $temporaryFile = TemporaryFile::findOrFail($input['temporary_file_id']);

            $newLocalization = 'configurations/' . $configuration->id . '/' . explode('/', $temporaryFile->url)[1];
            Storage::disk('public')->move($temporaryFile->url, $newLocalization);

            StoreFile::create([
                'url' => $newLocalization,
                'name' => $temporaryFile->name,
                'model_id' => $configuration->id,
                'model_type' => $configuration->getMorphClass()
            ]);
            $temporaryFile->delete();
        }

        $configuration->fill($input);
        $configuration->save();

        return $configuration;
    }
}
