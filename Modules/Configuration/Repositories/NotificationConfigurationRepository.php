<?php

namespace Modules\Configuration\Repositories;

use Modules\Configuration\Models\NotificationConfiguration;
use App\Repositories\BaseRepository;

/**
 * Class NotificationConfigurationRepository
 * @package Modules\Configuration\Repositories
 * @version November 7, 2022, 4:17 pm CST
*/
class NotificationConfigurationRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'sending_invoices',
        'sending_consignment_notes',
        'accounts_receivable_reminder'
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
        return NotificationConfiguration::class;
    }

    public function updateEntity($input)
    {
        $notificationConfiguration = NotificationConfiguration::find(1);
        $notificationConfiguration->fill($input);
        $notificationConfiguration->save();

        return $notificationConfiguration;
    }
}
