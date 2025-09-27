<?php

namespace Ozorrilla\IReportParser\Providers;

use Illuminate\Support\ServiceProvider;
use Ozorrilla\IReportParser\IReportParser;
use Softtalia\RipciSharedCode\Commands\OpenApiModels;
use Softtalia\RipciSharedCode\Repositories\Abstracts\Base\IAuditRepositoryBase;
use Softtalia\RipciSharedCode\Repositories\Abstracts\IAuditRepository;
use Softtalia\RipciSharedCode\Repositories\Concrete\AuditRepository;
use Softtalia\RipciSharedCode\Repositories\Concrete\Base\AuditRepositoryBase;
use Softtalia\RipciSharedCode\Services\Abstracts\Base\IAuditServiceBase;
use Softtalia\RipciSharedCode\Services\Abstracts\Base\IIdiomaServiceBase;
use Softtalia\RipciSharedCode\Services\Abstracts\IAuditService;
use Softtalia\RipciSharedCode\Services\Abstracts\IIdiomaService;
use Softtalia\RipciSharedCode\Services\Concrete\AuditService;
use Softtalia\RipciSharedCode\Services\Concrete\Base\AuditServiceBase;
use Softtalia\RipciSharedCode\Services\Concrete\Base\IdiomaServiceBase;
use Softtalia\RipciSharedCode\Services\Concrete\IdiomaService;
use Softtalia\RipciSharedCode\Commands\GenerateEntity;
use Softtalia\RipciSharedCode\Commands\GenerateIoC;

class IReportParserProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->publishes([
            __DIR__ . '/../config/ireports.php' => config_path('ireports.php'),
        ]);

    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '../../Config/ireports.php', 'ireports');

        $this->app->bind('IReportParser',function(){

            return new IReportParser();

        });
    }
}
