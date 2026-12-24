<?php

use App\Addons\Faq\Models\Faq;
use Illuminate\Routing\Route;
use Tests\Support\Architecture\ProbesAdminRoutes;
use Tests\TestCase;

require_once __DIR__.'/Fixtures/LoadsFaq.php';

class FaqAdminPermissionTest extends TestCase
{
    use LoadsFaq;
    use ProbesAdminRoutes;

    private const VERBS = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

    public function test_every_administration_route_declares_a_permission_and_refuses_a_role_without_it(): void
    {
        $routes = array_filter($this->extensionAdminRoutes(self::VERBS), fn (Route $route) => str_starts_with((string) $route->getControllerClass(), 'App\\Addons\\Faq\\'));
        $this->assertCount(14, $routes);

        $staff = $this->staffWithoutPermission();
        $defects = [];
        foreach ($routes as $key => $route) {
            $defects[] = $this->declaresPermission($route) ? null : $key.' declares no permission';
            // The settings page of the core answers this path first.
            $defects[] = $key === 'GET settings/extensions/faq' ? null : $this->refusalDefect($staff, $key, $route);
        }

        $this->assertSame([], array_values(array_filter($defects)));
    }

    public function test_the_permission_of_another_page_does_not_open_the_faq(): void
    {
        $faq = Faq::create(['title' => 'Question', 'answer' => 'Answer']);

        $this->performAdminAction('GET', route('admin.faq.index'), [], ['admin.manage_customers'])->assertForbidden();
        $this->performAdminAction('PUT', route('admin.faq.update', $faq), ['title' => 'Changed', 'answer' => 'Changed'], ['admin.manage_customers'])->assertForbidden();
        $this->performAdminAction('DELETE', route('admin.faq.destroy', $faq), [], ['admin.manage_customers'])->assertForbidden();
        $this->assertDatabaseHas('faqs', ['id' => $faq->id, 'title' => 'Question']);
    }

    public function test_the_faq_permission_opens_the_faq(): void
    {
        $this->performAdminAction('GET', route('admin.faq.index'), [], ['admin.manage_faqs'])->assertOk();
    }
}
