<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Database\Seeders\RolesAndPermissionsSeeder;
use Tests\TestCase;

class PharmacySystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        Setting::get(); // initialize default settings
    }

    public function test_login_page_is_accessible()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_customer_credit_payment_flow()
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('Super Admin');
        
        $customer = Customer::create([
            'name'           => 'John Doe',
            'credit_limit'   => 5000,
            'credit_balance' => 1000,
        ]);

        $response = $this->actingAs($admin)
            ->post("/customers/{$customer->id}/receive-payment", [
                'amount'         => 400,
                'payment_method' => 'cash',
            ]);

        $response->assertRedirect();
        $this->assertEquals(600, $customer->fresh()->credit_balance);
    }
}
