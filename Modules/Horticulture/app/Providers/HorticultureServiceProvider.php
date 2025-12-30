<?php

namespace Modules\Horticulture\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Modules\Horticulture\Repositories\ArmedMessage\ArmedMessageRepository;
use Modules\Horticulture\Repositories\ArmedMessage\ArmedMessageRepositoryInterface;
use Modules\Horticulture\Repositories\Block\BlockRepository;
use Modules\Horticulture\Repositories\Block\BlockRepositoryInterface;
use Modules\Horticulture\Repositories\BlockCrop\BlockCropRepository;
use Modules\Horticulture\Repositories\BlockCrop\BlockCropRepositoryInterface;
use Modules\Horticulture\Repositories\Crop\CropRepository;
use Modules\Horticulture\Repositories\Crop\CropRepositoryInterface;
use Modules\Horticulture\Repositories\CropLifeCycle\CropLifeCycleRepository;
use Modules\Horticulture\Repositories\CropLifeCycle\CropLifeCycleRepositoryInterface;
use Modules\Horticulture\Repositories\DailyMessage\UdoseAgDailyMessageRepository;
use Modules\Horticulture\Repositories\DailyMessage\UdoseAgDailyMessageRepositoryInterface;
use Modules\Horticulture\Repositories\EndOfRunMessage\EndOfRunRepository;
use Modules\Horticulture\Repositories\EndOfRunMessage\EndOfRunRepositoryInterface;
use Modules\Horticulture\Repositories\Fertilizer\FertilizerRepository;
use Modules\Horticulture\Repositories\Fertilizer\FertilizerRepositoryInterface;
use Modules\Horticulture\Repositories\Paddock\PaddockRepository;
use Modules\Horticulture\Repositories\Paddock\PaddockRepositoryInterface;
use Modules\Horticulture\Repositories\RunningVolume\RunningVolumeRepository;
use Modules\Horticulture\Repositories\RunningVolume\RunningVolumeRepositoryInterface;
use Modules\Horticulture\Repositories\StartMessage\StartMessageRepository;
use Modules\Horticulture\Repositories\StartMessage\StartMessageRepositoryInterface;
use Modules\Horticulture\Repositories\SubBlock\SubBlockRepository;
use Modules\Horticulture\Repositories\SubBlock\SubBlockRepositoryInterface;
use Modules\Horticulture\Repositories\UDoseAgRepository;
use Modules\Horticulture\Repositories\UDoseAgRepositoryInterface;
use Modules\Horticulture\Repositories\UDoseAgSessionCommand\UDoseAgSessionCommandRepository;
use Modules\Horticulture\Repositories\UDoseAgSessionCommand\UDoseAgSessionCommandRepositoryInterface;
use Modules\Horticulture\Repositories\UDoseAgSiteActivity\UDoseAgSiteActivityRepository;
use Modules\Horticulture\Repositories\UDoseAgSiteActivity\UDoseAgSiteActivityRepositoryInterface;

class HorticultureServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Horticulture';

    protected string $moduleNameLower = 'horticulture';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerCommands();
        $this->registerCommandSchedules();
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        // $this->commands([]);
    }

    /**
     * Register command Schedules.
     */
    protected function registerCommandSchedules(): void
    {
        // $this->app->booted(function () {
        //     $schedule = $this->app->make(Schedule::class);
        //     $schedule->command('inspire')->hourly();
        // });
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/'.$this->moduleNameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->moduleNameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->moduleName, 'lang'), $this->moduleNameLower);
            $this->loadJsonTranslationsFrom(module_path($this->moduleName, 'lang'));
        }
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $this->publishes([module_path($this->moduleName, 'config/config.php') => config_path($this->moduleNameLower.'.php')], 'config');
        $this->mergeConfigFrom(module_path($this->moduleName, 'config/config.php'), $this->moduleNameLower);
    }

    /**
     * Register views.
     */
    public function registerViews(): void
    {
        $viewPath = resource_path('views/modules/'.$this->moduleNameLower);
        $sourcePath = module_path($this->moduleName, 'resources/views');

        $this->publishes([$sourcePath => $viewPath], ['views', $this->moduleNameLower.'-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->moduleNameLower);

        $componentNamespace = str_replace('/', '\\', config('modules.namespace').'\\'.$this->moduleName.'\\'.ltrim(config('modules.paths.generator.component-class.path'), config('modules.paths.app_folder', '')));
        Blade::componentNamespace($componentNamespace, $this->moduleNameLower);
    }

    /**
     * @return array<string>
     */
    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (config('view.paths') as $path) {
            if (is_dir($path.'/modules/'.$this->moduleNameLower)) {
                $paths[] = $path.'/modules/'.$this->moduleNameLower;
            }
        }

        return $paths;
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(EventServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);

        /** Horticulture */
        $this->app->bind(UDoseAgRepositoryInterface::class, UDoseAgRepository::class);
        $this->app->bind(PaddockRepositoryInterface::class, PaddockRepository::class);
        $this->app->bind(BlockRepositoryInterface::class, BlockRepository::class);
        $this->app->bind(SubBlockRepositoryInterface::class, SubBlockRepository::class);
        $this->app->bind(CropRepositoryInterface::class, CropRepository::class);

        $this->app->bind(UdoseAgDailyMessageRepositoryInterface::class, UdoseAgDailyMessageRepository::class);
        $this->app->bind(StartMessageRepositoryInterface::class, StartMessageRepository::class);
        $this->app->bind(RunningVolumeRepositoryInterface::class, RunningVolumeRepository::class);
        $this->app->bind(EndOfRunRepositoryInterface::class, EndOfRunRepository::class);
        $this->app->bind(BlockCropRepositoryInterface::class, BlockCropRepository::class);

        $this->app->bind(CropLifeCycleRepositoryInterface::class, CropLifeCycleRepository::class);
        $this->app->bind(FertilizerRepositoryInterface::class, FertilizerRepository::class);
        $this->app->bind(ArmedMessageRepositoryInterface::class, ArmedMessageRepository::class);
        $this->app->bind(RunningVolumeRepositoryInterface::class, RunningVolumeRepository::class);
        $this->app->bind(EndOfRunRepositoryInterface::class, EndOfRunRepository::class);
        $this->app->bind(StartMessageRepositoryInterface::class, StartMessageRepository::class);
        $this->app->bind(UDoseAgSiteActivityRepositoryInterface::class, UDoseAgSiteActivityRepository::class);

        $this->app->bind(UDoseAgSessionCommandRepositoryInterface::class, UDoseAgSessionCommandRepository::class);
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array<string>
     */
    public function provides(): array
    {
        return [];
    }
}
