<?php

namespace App\Providers;
use App\Models\User;
use App\Models\Item;
use  App\Policies\CaategoryPolicy;
use Illuminate\Support\Facades\Gate;
// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
       // Category::class => CategoryPolicy::class,
        'App\Models\Category' => 'App\Policies\CaategoryPolicy'
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();
        
        Gate::define('update-item',  function (User $user, Item $item) {
        if($user->id == $item->user_id){
            return true;
        }
        });
        
     //    Gate::define('update-category',  [ItemPolicy::class, 'update']);
        
    }
}
