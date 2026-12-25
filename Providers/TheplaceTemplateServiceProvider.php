<?php

namespace Templates\Theplace\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class TheplaceTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Theplace';

    protected string $moduleNameLower = 'theplace';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
