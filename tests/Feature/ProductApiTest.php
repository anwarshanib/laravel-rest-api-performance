<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a user and authenticate
        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test-token')->plainTextToken;
    }

    /** @test */
    public function api_root_returns_welcome_message(): void
    {
        $response = $this->getJson('/api');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'version',
                'endpoints',
                'documentation',
            ]);
    }

    /** @test */
    public function user_can_register(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'user',
                'access_token',
                'token_type',
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
        ]);
    }

    /** @test */
    public function user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'login@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'user',
                'access_token',
                'token_type',
            ]);
    }

    /** @test */
    public function user_cannot_login_with_invalid_credentials(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'wrong@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(422);
    }

    /** @test */
    public function guest_cannot_access_products(): void
    {
        $response = $this->getJson('/api/products');

        $response->assertStatus(401);
    }

    /** @test */
    public function authenticated_user_can_list_products(): void
    {
        $category = Category::factory()->create();
        Product::factory()->count(5)->create(['category_id' => $category->id]);

        $response = $this->withToken($this->token)
            ->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'sku', 'price', 'category'],
                ],
            ]);
    }

    /** @test */
    public function authenticated_user_can_create_product(): void
    {
        $category = Category::factory()->create();

        $productData = [
            'category_id' => $category->id,
            'name' => 'Test Product',
            'sku' => 'TEST-001',
            'description' => 'Test description',
            'price' => 99.99,
            'stock' => 100,
            'is_active' => true,
        ];

        $response = $this->withToken($this->token)
            ->postJson('/api/products', $productData);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Product created successfully',
            ])
            ->assertJsonStructure([
                'message',
                'data' => ['id', 'name', 'sku', 'price', 'category'],
            ]);

        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'sku' => 'TEST-001',
        ]);
    }

    /** @test */
    public function product_creation_requires_valid_data(): void
    {
        $response = $this->withToken($this->token)
            ->postJson('/api/products', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['category_id', 'name', 'sku', 'price', 'stock']);
    }

    /** @test */
    public function product_sku_must_be_unique(): void
    {
        $category = Category::factory()->create();
        Product::factory()->create(['sku' => 'DUPLICATE-SKU', 'category_id' => $category->id]);

        $response = $this->withToken($this->token)
            ->postJson('/api/products', [
                'category_id' => $category->id,
                'name' => 'Another Product',
                'sku' => 'DUPLICATE-SKU',
                'price' => 50.00,
                'stock' => 10,
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['sku']);
    }

    /** @test */
    public function authenticated_user_can_view_single_product(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->withToken($this->token)
            ->getJson("/api/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                ],
            ]);
    }

    /** @test */
    public function authenticated_user_can_update_product(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $updateData = [
            'name' => 'Updated Product Name',
            'price' => 199.99,
        ];

        $response = $this->withToken($this->token)
            ->putJson("/api/products/{$product->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Product updated successfully',
                'data' => [
                    'name' => 'Updated Product Name',
                    'price' => '199.99',
                ],
            ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product Name',
        ]);
    }

    /** @test */
    public function authenticated_user_can_delete_product(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->withToken($this->token)
            ->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Product deleted successfully',
            ]);

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    /** @test */
    public function products_are_loaded_with_category_to_prevent_n_plus_one(): void
    {
        // Clear cache to ensure fresh queries
        \Cache::flush();
        
        $category = Category::factory()->create();
        Product::factory()->count(10)->create(['category_id' => $category->id]);

        // Enable query log AFTER authentication to count only product queries
        $this->withToken($this->token);
        
        \DB::enableQueryLog();

        $this->getJson('/api/products');

        $queries = \DB::getQueryLog();
        $queryCount = count($queries);
        
        // Expected queries (typically 5-7):
        // 1. SELECT for user/auth check
        // 2. SELECT products with limit
        // 3. SELECT categories (eager loaded in one query)
        // 4-5. COUNT queries for pagination
        // 6. Possible cache check
        
        // The key test: query count should NOT scale with number of products
        // Without eager loading, this would be 10+ queries (one per product for category)
        $this->assertLessThan(10, $queryCount, 
            "Too many queries ({$queryCount}). N+1 problem likely present.");
        
        // Verify it's actually doing eager loading by checking we don't have
        // a query for each product (which would be 10+ more queries)
        $this->assertTrue($queryCount < 10, 
            "Query count ({$queryCount}) suggests eager loading is working correctly.");
    }

    /** @test */
    public function products_can_be_filtered_by_category(): void
    {
        $category1 = Category::factory()->create();
        $category2 = Category::factory()->create();
        
        Product::factory()->count(3)->create(['category_id' => $category1->id]);
        Product::factory()->count(2)->create(['category_id' => $category2->id]);

        $response = $this->withToken($this->token)
            ->getJson("/api/products?category_id={$category1->id}");

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertCount(3, $data);
    }

    /** @test */
    public function products_can_be_filtered_by_active_status(): void
    {
        $category = Category::factory()->create();
        
        Product::factory()->count(3)->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);
        Product::factory()->count(2)->create([
            'category_id' => $category->id,
            'is_active' => false,
        ]);

        $response = $this->withToken($this->token)
            ->getJson('/api/products?is_active=1');

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertCount(3, $data);
    }
}
