<?php

use App\Addons\Faq\FaqServiceProvider;
use App\Extensions\ExtensionManager;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\Schema;

trait LoadsFaq
{
    use RefreshDatabase;

    // Loaded before the database is refreshed, so that the tables of the addon are migrated with the others.
    public function createApplication(): Application
    {
        $app = parent::createApplication();
        ExtensionManager::writeExtensionJson([
            'addons' => [[
                'uuid' => 'faq',
                'version' => '1.2',
                'type' => 'addon',
                'installed' => true,
                'enabled' => true,
                'api' => ['providers' => [['provider' => FaqServiceProvider::class]]],
            ]],
        ]);
        $app['extension']->autoload($app);
        $app['router']->getRoutes()->refreshNameLookups();
        $app->afterResolving('migrator', fn ($migrator) => $migrator->path(addon_path('faq', 'database/migrations')));

        return $app;
    }

    // An earlier class of the same run may have refreshed the database without the tables of the addon: migrate again.
    protected function beforeRefreshingDatabase(): void
    {
        RefreshDatabaseState::$migrated = RefreshDatabaseState::$migrated && Schema::hasTable('faqs');
    }

    protected function setUpLoadsFaq(): void
    {
        $this->assertArrayHasKey(FaqServiceProvider::class, app()->getLoadedProviders());
        $this->assertTrue(Schema::hasTable('faqs'));
    }
}
