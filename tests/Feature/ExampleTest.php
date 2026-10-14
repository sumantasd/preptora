<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test the homepage returns 200 OK and contains brand elements.
     */
    public function test_the_homepage_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('PREPTORA');
        $response->assertSee('SMART LIVING');
        $response->assertSee('PURE LIVING');
    }

    /**
     * Test product catalogue pages.
     */
    public function test_product_catalogue_pages_load(): void
    {
        $this->get('/products')->assertStatus(200);
        $this->get('/products/kitchen-chimney')->assertStatus(200);
        $this->get('/products/ro-water-purifier')->assertStatus(200);
    }

    /**
     * Test product details page.
     */
    public function test_product_detail_page_loads(): void
    {
        $response = $this->get('/product/preptora-galaxy-90-curve-chimney');
        $response->assertStatus(200);
        $response->assertSee('GALAXY 90/75/60 CM BLDC+');
    }

    /**
     * Test catalogue restriction: only 3 approved chimneys visible, RO is coming soon.
     */
    public function test_public_catalogue_restrictions_and_coming_soon(): void
    {
        // 1. All products page shows 3 approved chimney models
        $productsResponse = $this->get('/products');
        $productsResponse->assertStatus(200);
        $productsResponse->assertSee('GALAXY 90/75/60 CM BLDC+');
        $productsResponse->assertSee('GALAXY 90/75/60 CM BLDC');
        $productsResponse->assertSee('GOLD 90/75/60 BLDC');
        $productsResponse->assertDontSee('Aqua Pure Pro');
        $productsResponse->assertDontSee('Aqua Fresh');

        // 2. RO Water Purifier renders Coming Soon page with exact text
        $roResponse = $this->get('/products/ro-water-purifier');
        $roResponse->assertStatus(200);
        $roResponse->assertSee('RO Water Purifier');
        $roResponse->assertSee('Coming');
        $roResponse->assertSee('Soon');
        $roResponse->assertSee('We’re preparing our next generation of water purification solutions. Stay tuned.');
        $roResponse->assertDontSee('Aqua Pure Pro');

        // 3. Direct URL to hidden purifier returns 404
        $hiddenResponse = $this->get('/product/preptora-aquapure-10l-ro-water-purifier');
        $hiddenResponse->assertStatus(404);
    }

    /**
     * Test customer enquiry submission.
     */
    public function test_customer_enquiry_submission(): void
    {
        $response = $this->post('/enquiry', [
            'name' => 'Test Customer',
            'mobile' => '9876543210',
            'email' => 'test@example.com',
            'product_category' => 'Kitchen Chimney',
            'product_name' => 'Galaxy 90 Curve',
            'message' => 'Need pricing and installation support.',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('customer_enquiries', [
            'name' => 'Test Customer',
            'mobile' => '9876543210',
        ]);
    }

    /**
     * Test admin login and dashboard access.
     */
    public function test_admin_authentication_and_dashboard(): void
    {
        $loginResponse = $this->post('/admin/login', [
            'email' => 'admin@preptora.com',
            'password' => 'Password@123',
        ]);

        $loginResponse->assertRedirect('/admin');

        $this->assertAuthenticated();

        $dashboardResponse = $this->get('/admin');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Recent Service Requests');
    }

    /**
     * Test all secondary pages load successfully.
     */
    public function test_all_secondary_and_legal_pages_load(): void
    {
        $routes = [
            '/about',
            '/compare',
            '/dealer-enquiry',
            '/support',
            '/support/service-request',
            '/support/warranty',
            '/support/spare-parts',
            '/support/brochures',
            '/faqs',
            '/blog',
            '/contact',
            '/privacy-policy',
            '/terms-conditions',
            '/return-policy',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }

    /**
     * Test newsletter subscription.
     */
    public function test_newsletter_subscription(): void
    {
        $response = $this->post('/newsletter', [
            'email' => 'subscriber@test.com',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('customer_enquiries', [
            'email' => 'subscriber@test.com',
            'product_category' => 'Newsletter Subscription',
        ]);
    }

    /**
     * Test dealer application submission.
     */
    public function test_dealer_application_submission(): void
    {
        $response = $this->post('/dealer-enquiry', [
            'full_name' => 'Dealer Applicant',
            'business_name' => 'Premium Appliances Hub',
            'mobile' => '9876543211',
            'email' => 'dealer@test.com',
            'city' => 'Jaipur',
            'state' => 'Rajasthan',
            'business_type' => 'Modular Kitchen Studio',
            'message' => 'Interested in becoming authorized distributor.',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('dealer_applications', [
            'full_name' => 'Dealer Applicant',
            'mobile' => '9876543211',
        ]);
    }

    /**
     * Test service request submission and ticket generation.
     */
    public function test_service_request_submission(): void
    {
        $response = $this->post('/support/service-request', [
            'name' => 'Rohan Joshi',
            'mobile' => '9876543212',
            'email' => 'rohan@test.com',
            'product_category' => 'Kitchen Chimney',
            'city' => 'Bengaluru',
            'issue_description' => 'Filterless chimney duct installation needed.',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('service_requests', [
            'name' => 'Rohan Joshi',
            'mobile' => '9876543212',
        ]);
    }

    /**
     * Test admin login page does not display or prefill demo credentials.
     */
    public function test_admin_login_page_does_not_display_credentials(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertDontSee('Password@123');
        $response->assertDontSee('Demo Credentials');
        $response->assertDontSee('Default Credentials');
        $response->assertDontSee('Test Account');
        $response->assertDontSee('value="admin@preptora.com"', false);
    }

    /**
     * Test official contact details and functional links across public pages.
     */
    public function test_official_contact_details_and_links_are_rendered(): void
    {
        $contactResponse = $this->get('/contact');
        $contactResponse->assertStatus(200);
        $contactResponse->assertSee('Gangnapur, Ranaghat, Nadia, West Bengal – 741238');
        $contactResponse->assertSee('+91 70015 42993');
        $contactResponse->assertSee('preptora@gmail.com');
        $contactResponse->assertSee('tel:+917001542993');
        $contactResponse->assertSee('mailto:preptora@gmail.com');
        $contactResponse->assertSee('https://wa.me/917001542993');

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Gangnapur, Ranaghat, Nadia, West Bengal – 741238');
        $homeResponse->assertSee('+91 70015 42993');
        $homeResponse->assertSee('preptora@gmail.com');
        $homeResponse->assertSee('tel:+917001542993');
        $homeResponse->assertSee('mailto:preptora@gmail.com');
        $homeResponse->assertSee('https://wa.me/917001542993');
    }

    /**
     * Test unauthenticated access to protected admin routes is blocked.
     */
    public function test_unauthenticated_access_to_protected_admin_routes_is_blocked(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/settings')->assertRedirect('/admin/login');
        $this->get('/admin/products')->assertRedirect('/admin/login');
    }
}

