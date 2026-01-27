<?php
namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        \App\Models\Student::class => \App\Policies\StudentPolicy::class,
        \App\Models\Grade::class   => \App\Policies\GradePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
