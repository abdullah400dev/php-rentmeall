<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\CategoryInterface;
use App\Repositories\CategoryRepository;
use App\Repositories\Interfaces\ItemInterface;
use App\Repositories\ItemRepository;
use App\Repositories\Interfaces\ItemsInterface;
use App\Repositories\ItemsRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(CategoryInterface::class, CategoryRepository::class);
        $this->app->bind(ItemInterface::class, ItemRepository::class);
        $this->app->bind(ItemsInterface::class, ItemsRepository::class);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
