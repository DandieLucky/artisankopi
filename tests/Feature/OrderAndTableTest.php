<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderAndTableTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_loads_and_saves_valid_table_token(): void
    {
        $table = RestaurantTable::create([
            'table_number' => '5',
            'name'         => 'Meja 5',
            'token'        => 'token_test_table_5',
            'is_active'    => true,
        ]);

        $response = $this->get('/menu?table=' . $table->token);
        $response->assertStatus(200);
        $response->assertSessionHas('table_number', '5');
        $response->assertSessionHas('table_id', $table->id);
    }

    public function test_menu_rejects_inactive_table_token(): void
    {
        $table = RestaurantTable::create([
            'table_number' => '9',
            'name'         => 'Meja 9',
            'token'        => 'token_inactive_9',
            'is_active'    => false,
        ]);

        $response = $this->get('/menu?table=' . $table->token);
        $response->assertRedirect(route('menu'));
        $response->assertSessionHas('error');
    }

    public function test_order_creation_preserves_table_and_generates_tracking_token(): void
    {
        $category = Category::create([
            'name' => 'Espresso',
            'slug' => 'espresso',
        ]);

        $product = Product::create([
            'name'          => 'Americano Test',
            'slug'          => 'americano-test',
            'price'         => 25000,
            'stock'         => 10,
            'category_id'   => $category->id,
            'is_active'     => true,
        ]);

        $table = RestaurantTable::create([
            'table_number' => '3',
            'name'         => 'Meja 3',
            'token'        => 'token_table_3',
            'is_active'    => true,
        ]);

        // Add to cart via session
        $this->get('/menu?table=' . $table->token);

        $this->post('/cart/add', [
            'product_id' => $product->id,
            'quantity'   => 2,
        ]);

        $response = $this->post('/checkout', [
            'customer_name' => 'Budi Santoso',
            'notes'         => 'Less ice',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals('3', $order->table_number);
        $this->assertEquals($table->id, $order->table_id);
        $this->assertEquals('Budi Santoso', $order->customer_name);
        $this->assertEquals(50000, $order->total_amount);
        $this->assertNotEmpty($order->tracking_token);
        $response->assertRedirect(route('checkout.payment', $order->order_number));

        // Verify stock decremented
        $product->refresh();
        $this->assertEquals(8, $product->stock);
    }

    public function test_cannot_delete_table_with_orders(): void
    {
        $admin = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@test.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        $table = RestaurantTable::create([
            'table_number' => '1',
            'name'         => 'Meja 1',
            'token'        => 'token_table_1',
            'is_active'    => true,
        ]);

        Order::create([
            'order_number'   => 'ORD-TEST-001',
            'table_id'       => $table->id,
            'table_number'   => '1',
            'customer_name'  => 'Test Customer',
            'total_amount'   => 20000,
            'status'         => 'pending',
            'payment_status' => 'paid',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.tables.index'))
            ->delete(route('admin.tables.destroy', $table));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('restaurant_tables', ['id' => $table->id]);
    }

    public function test_health_check_endpoint_returns_ok(): void
    {
        $response = $this->get('/health');
        $response->assertStatus(200);
        $response->assertJsonStructure(['status', 'database', 'timestamp']);
    }
}
