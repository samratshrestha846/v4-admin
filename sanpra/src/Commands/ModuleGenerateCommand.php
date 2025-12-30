<?php

namespace Sanpra\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Pluralizer;

class ModuleGenerateCommand extends Command
{
    protected Filesystem $files;

    protected $signature = 'generate:module {name}';

    protected $description = 'Generates files for API development';

    protected string $stubPath;

    public function __construct(Filesystem $files)
    {
        parent::__construct();
        $this->files = $files;
        $this->stubPath = realpath(__DIR__.'/../Stubs/');
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $name = ucfirst($this->argument('name'));
        $this->info("Generating Modules for $name");
        $this->makeRequest($name);
        $this->makeModel($name);
        $this->makeRepository($name);
        $this->makeController($name);
        $this->generateSwagger($name);
        $this->info('Module Generated Successfully');
    }

    public function makeRequest($name)
    {
        $modelPath = 'Http/Requests';
        $creatingDir = app_path("$modelPath/$name");

        if ($this->files->isDirectory($creatingDir)) {
            throw new Exception("Request for $name already exists");
        } else {
            $this->files->makeDirectory($creatingDir, 0777, true, true);
        }
        $this->makeRequestFromStub('CreateRequest.stub', $name, $creatingDir);
        $this->makeRequestFromStub('UpdateRequest.stub', $name, $creatingDir);
    }

    public function makeRequestFromStub($stubName, $moduleName, $requestPath)
    {
        $stubPath = "$this->stubPath/$stubName";

        $stub = $this->files->get($stubPath);
        $stub = str_replace('{module}', $moduleName, $stub);

        $filename = str_replace('.stub', '.php', $stubName);
        $filename = $moduleName.$filename;

        $this->files->put($requestPath.'/'.$filename, $stub);
    }

    public function makeModel($name)
    {
        $modelPath = 'Models';
        $creatingDir = app_path("$modelPath/$name");

        if (! $this->files->isFile($creatingDir.'.php')) {
            $modelStubName = 'Model.stub';
            $modelStubPath = "$this->stubPath/$modelStubName";

            $stub = $this->files->get($modelStubPath);
            $stub = str_replace('{module}', $name, $stub);
            $filename = $name.'.php';

            $this->files->put(app_path($modelPath).'/'.$filename, $stub);
        } else {
            $this->info("Models/$name already exists. Skipping..");
        }
    }

    public function makeRepository($name)
    {
        $repositoryPath = 'Repositories';
        $creatingDir = app_path("$repositoryPath/$name");

        if ($this->files->isDirectory($creatingDir)) {
            throw new Exception("Repository $name already exists");
        } else {
            $this->files->makeDirectory($creatingDir, 0777, true, true);
        }
        $repositoryStubName = 'Repository.stub';
        $repositoryStubPath = "$this->stubPath/$repositoryStubName";

        $stub = $this->files->get($repositoryStubPath);
        $stub = str_replace('{module}', $name, $stub);
        $filename = str_replace('.stub', '.php', $repositoryStubName);
        $filename = $name.$filename;
        $this->files->put($creatingDir.'/'.$filename, $stub);
    }

    public function makeController($name)
    {
        $controllerPath = 'Http/Controllers';
        $creatingDir = app_path("$controllerPath/$name");

        if ($this->files->isDirectory($creatingDir)) {
            throw new Exception("Controller $name already exists");
        } else {
            $this->files->makeDirectory($creatingDir, 0777, true, true);
        }
        $controllerStubName = 'Controller.stub';
        $controllerStubPath = ("$this->stubPath/$controllerStubName");

        $stub = $this->files->get($controllerStubPath);
        $stub = str_replace('{module}', $name, $stub);
        $filename = str_replace('.stub', '.php', $controllerStubName);
        $filename = $name.$filename;
        $this->files->put($creatingDir.'/'.$filename, $stub);
    }

    public function generateSwagger($name)
    {
        $routePath = Pluralizer::plural(lcfirst($name));
        $swaggerPath = app_path('Swagger');

        if (! $this->files->isDirectory($swaggerPath)) {
            $this->files->makeDirectory($swaggerPath, 0777, true, true);
        }

        $swaggerStubName = 'swagger.stub';
        $swaggerStubPath = "$this->stubPath/$swaggerStubName";

        $stub = $this->files->get($swaggerStubPath);

        $stub = str_replace('{module}', $name, $stub);
        $stub = str_replace('{routePath}', $routePath, $stub);
        $filename = $name.'.php';
        $this->files->put($swaggerPath.'/'.$filename, $stub);
    }
}
