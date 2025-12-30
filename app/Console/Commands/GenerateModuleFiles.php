<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class GenerateModuleFiles extends Command
{
    protected $signature = 'module:generate-all {model} {module}';

    protected $description = 'Generate all necessary files for a module.';

    public function handle()
    {
        $model = $this->argument('model');
        $module = $this->argument('module');

        $moduleName = Str::studly($module);
        $models = Str::plural($model);
        $baseModulePackage = 'Modules\\'.$moduleName;

        $basePath = module_path($module, 'app');
        $actionBasePath = $basePath.'/Actions/';
        $repositoryBasePath = $basePath.'/Repositories/';
        $responseBasePath = $basePath.'/Http/Responses/';
        $dtoBasePath = $basePath.'/Http/Requests/';
        $serviceBasePath = $basePath.'/Services/RequestServices/';
        $columnConstantPath = $basePath.'/Models/Concerns/ColumnConstants/';
        $actionsPath = $actionBasePath.$models.'/';
        $repositoryPath = $repositoryBasePath.$models.'/';
        $resourcePath = $responseBasePath.$models.'/';
        $controllerPath = $basePath.'/Http/Controllers/'.$models.'/';
        $dtoPath = $dtoBasePath.$models.'/';
        $servicePath = $serviceBasePath.$models.'/';

        $repositoryPackageName = $baseModulePackage.'\\Repositories\\'.$models;
        $modelPackageName = $baseModulePackage.'\\Models\\'.$model;
        $resourcePackageName = $baseModulePackage.'\\Http\\Responses\\'.$models;
        $controllerPackageName = $baseModulePackage.'\\Http\Controllers\\'.$models;
        $columnConstantPackageName = $baseModulePackage.'\\Models\\Concerns\\ColumnConstants';
        $dtoPackageName = $baseModulePackage.'\\Http\Requests\\'.$models;
        $servicePackageName = $baseModulePackage.'\\Services\RequestServices\\'.$models;
        $modelName = Str::studly($model);
        $createRequestName = "{$modelName}CreateRequest";
        $updateRequestName = "{$modelName}UpdateRequest";
        $listRequestName = "{$modelName}ListRequest";

        // Create the model
        //        Artisan::call("module:make-model {$model} {$module} -m");
        // since migration are created in main folder -m is commented
        Artisan::call("module:make-model {$model} {$module}");

        Artisan::call("module:make-request {$models}/{$createRequestName} {$module}");
        Artisan::call("module:make-request {$models}/{$updateRequestName} {$module}");
        Artisan::call("module:make-request {$models}/{$listRequestName} {$module}");

        $fileSystem = new Filesystem;

        // Create the Actions directory if it does not exist
        if (! $fileSystem->isDirectory($actionBasePath)) {
            $fileSystem->makeDirectory($actionBasePath);
        }
        if (! $fileSystem->isDirectory($actionsPath)) {
            $fileSystem->makeDirectory($actionsPath);
        }
        if (! $fileSystem->isDirectory($repositoryBasePath)) {
            $fileSystem->makeDirectory($repositoryBasePath);
        }
        // Create the Repositories directory if it does not exist
        if (! $fileSystem->isDirectory($repositoryPath)) {
            $fileSystem->makeDirectory($repositoryPath);
        }
        if (! $fileSystem->isDirectory($responseBasePath)) {
            $fileSystem->makeDirectory($responseBasePath);
        }
        if (! $fileSystem->isDirectory($resourcePath)) {
            $fileSystem->makeDirectory($resourcePath);
        }
        if (! $fileSystem->isDirectory($controllerPath)) {
            $fileSystem->makeDirectory($controllerPath);
        }
        if (! $fileSystem->isDirectory($columnConstantPath)) {
            $fileSystem->makeDirectory($columnConstantPath, recursive: true);
        }
        if (! $fileSystem->isDirectory($dtoPath)) {
            $fileSystem->makeDirectory($dtoPath, recursive: true);
        }
        if (! $fileSystem->isDirectory($servicePath)) {
            $fileSystem->makeDirectory($servicePath, recursive: true);
        }

        $this->createColumnConstant($model, $columnConstantPath, $columnConstantPackageName);
        $this->createRepository($model, $repositoryPath, $repositoryPackageName, $modelPackageName);

        $this->createResponse($model, $resourcePath, $resourcePackageName, $columnConstantPackageName);
        $this->createListResponse($model, $resourcePath, $resourcePackageName);
        $this->createRequestDTO($model, $dtoPath, $dtoPackageName, $columnConstantPackageName);

        $this->createController(
            $model,
            $controllerPath,
            $controllerPackageName,
            $modelPackageName,
            $servicePackageName,
            $dtoPackageName
        );
        $this->createService(
            $model,
            $servicePath,
            $servicePackageName,
            $dtoPackageName,
            $modelPackageName,
            $repositoryPackageName,
            $resourcePackageName
        );

        $this->info('All necessary files have been generated!');
    }

    private function createController(
        string $model,
        string $resourcePath,
        string $controllerPackageName,
        string $modelPackageName,
        string $servicePackageName,
        string $requestPackageName
    ): void {
        $fileSystem = new Filesystem;
        $models = Str::plural($model);
        $controllerClassName = Str::studly($model).'Controller';
        $controllerFilePath = $resourcePath."{$controllerClassName}.php";
        $stubContent = $fileSystem->get(base_path().'/resources/stubs/controller.stub');
        $stubContent = str_replace('{{model}}', $model, $stubContent);
        $stubContent = str_replace('{{models}}', $models, $stubContent);

        $stubContent = str_replace('{{packageName}}', $controllerPackageName, $stubContent);
        $stubContent = str_replace('{{modelPackageName}}', $modelPackageName, $stubContent);
        $stubContent = str_replace('{{modelCamelCase}}', Str::camel($model), $stubContent);
        $stubContent = str_replace('{{modelKebabCase}}', Str::kebab(Str::plural($model)), $stubContent);
        $stubContent = str_replace('{{servicePackageName}}', $servicePackageName, $stubContent);
        $stubContent = str_replace('{{requestPackageName}}', $requestPackageName, $stubContent);
        $fileSystem->put($controllerFilePath, $stubContent);
    }

    private function createResponse(
        string $model,
        string $resourcePath,
        string $modulePackageNameForResource,
        string $columnConstantPackageName
    ) {
        $fileSystem = new Filesystem;

        $resourceClassName = Str::studly($model).'Resource';
        $resource = $resourcePath."{$resourceClassName}.php";
        $stubContent = $fileSystem->get(base_path().'/resources/stubs/resource.stub');
        $stubContent = str_replace('{{model}}', $model, $stubContent);
        $stubContent = str_replace('{{packageName}}', $modulePackageNameForResource, $stubContent);
        $stubContent = str_replace('{{modelCamelCase}}', Str::camel($model), $stubContent);
        $stubContent = str_replace('{{columnConstantNamespace}}', $columnConstantPackageName, $stubContent);

        $fileSystem->put($resource, $stubContent);
    }

    private function createListResponse(
        string $model,
        string $resourcePath,
        string $modulePackageNameForResource
    ) {
        $fileSystem = new Filesystem;

        $resourceClassName = Str::studly($model).'ListResource';
        $resource = $resourcePath."{$resourceClassName}.php";
        $stubContent = $fileSystem->get(base_path().'/resources/stubs/listresource.stub');
        $stubContent = str_replace('{{model}}', $model, $stubContent);
        $stubContent = str_replace('{{packageName}}', $modulePackageNameForResource, $stubContent);
        $fileSystem->put($resource, $stubContent);
    }

    private function createRepository(
        string $model,
        string $repositoryPath,
        string $modulePackageNameForRepository,
        string $modelPackageName
    ) {
        // Generate the repository class
        $fileSystem = new Filesystem;

        $repositoryClassName = Str::studly($model).'RepositoryInterface';
        $repositoryFilePath = $repositoryPath."{$repositoryClassName}.php";
        $stubContent = $fileSystem->get(base_path().'/resources/stubs/repositoryinterface.stub');
        $stubContent = str_replace('{{packageName}}', $modulePackageNameForRepository, $stubContent);
        $stubContent = str_replace('{{modelPackageName}}', $modelPackageName, $stubContent);
        $stubContent = str_replace('{{model}}', $model, $stubContent);

        $fileSystem->put($repositoryFilePath, $stubContent);

        $repositoryClassName = Str::studly($model).'Repository';
        $repositoryFilePath = $repositoryPath."{$repositoryClassName}.php";
        $stubContent = $fileSystem->get(base_path().'/resources/stubs/repository.stub');
        $stubContent = str_replace('{{model}}', $model, $stubContent);
        $stubContent = str_replace('{{packageName}}', $modulePackageNameForRepository, $stubContent);
        $stubContent = str_replace('{{modelPackageName}}', $modelPackageName, $stubContent);

        $fileSystem->put($repositoryFilePath, $stubContent);
    }

    private function createColumnConstant(
        string $model,
        string $columnConstantBasePath,
        string $columnConstantPackageName
    ) {
        $fileSystem = new Filesystem;

        $columnConstantClassName = Str::studly($model).'ColumnConstants';
        $columnConstantFilePath = $columnConstantBasePath."{$columnConstantClassName}.php";

        $stubContent = $fileSystem->get(base_path('resources/stubs/columnconstant.stub'));

        $stubContent = str_replace('{{packageName}}', $columnConstantPackageName, $stubContent);
        $stubContent = str_replace('{{model}}', Str::studly($model), $stubContent);

        $fileSystem->put($columnConstantFilePath, $stubContent);

        $this->info("{$columnConstantClassName}.php has been generated successfully.");
    }

    private function createRequestDTO(
        string $model,
        string $requestDTOPath,
        string $packageNameForRequestDTO,
        string $columnConstantPackageName
    ) {
        $fileSystem = new Filesystem;
        $modelName = Str::studly($model);
        $list = ['Create', 'Update', 'List'];
        foreach ($list as $value) {
            $dtoClassPrefix = "{$modelName}{$value}";
            $dtoClassFile = "{$modelName}{$value}RequestDTO.php";
            $requestDTOFilePath = $requestDTOPath.$dtoClassFile;

            $stubFilePath = 'resources/stubs/requestdto.stub';
            if ($value === 'List') {
                $stubFilePath = 'resources/stubs/listrequestdto.stub';
            }
            $stubContent = $fileSystem->get(base_path($stubFilePath));
            $stubContent = str_replace('{{model}}', $model, $stubContent);

            $stubContent = str_replace('{{packageName}}', $packageNameForRequestDTO, $stubContent);
            $stubContent = str_replace('{{dtoName}}', $dtoClassPrefix, $stubContent);
            $stubContent = str_replace('{{columnConstantNamespace}}', $columnConstantPackageName, $stubContent);

            $fileSystem->put($requestDTOFilePath, $stubContent);
        }
        $this->info("{$modelName} dto has been generated successfully.");
    }

    private function createService(
        string $model,
        string $servicePath,
        string $packageNameForService,
        string $dtoPackageName,
        string $modelPackageName,
        string $repositoryPackageName,
        string $resourcePackageName
    ): void {
        $fileSystem = new Filesystem;
        $modelName = Str::studly($model);
        $serviceClassName = "{$modelName}Service";
        $serviceFilePath = $servicePath."{$serviceClassName}.php";

        $stubContent = $fileSystem->get(base_path('resources/stubs/service.stub'));

        $stubContent = str_replace('{{packageName}}', $packageNameForService, $stubContent);
        $stubContent = str_replace('{{model}}', $modelName, $stubContent);
        $stubContent = str_replace('{{modelCamelCase}}', Str::camel($modelName), $stubContent);
        $stubContent = str_replace('{{dtoPackageName}}', $dtoPackageName, $stubContent);
        $stubContent = str_replace('{{modelPackageName}}', $modelPackageName, $stubContent);
        $stubContent = str_replace('{{repositoryPackageName}}', $repositoryPackageName, $stubContent);
        $stubContent = str_replace('{{resourcePackageName}}', $resourcePackageName, $stubContent);

        $fileSystem->put($serviceFilePath, $stubContent);
    }
}
