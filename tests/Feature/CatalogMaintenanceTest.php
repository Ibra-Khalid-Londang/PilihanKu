<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogMaintenanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visit_records_traffic_without_marking_an_old_link_as_reviewed(): void
    {
        $category = Category::create(['name' => 'Baju', 'slug' => 'baju']);
        $product = Product::create([
            'title' => 'Kemeja', 'affiliate_link' => 'https://example.com/produk', 'category_id' => $category->id,
        ]);
        $product->updated_at = now()->subDays(9);
        $product->save();
        $before = $product->fresh()->updated_at;

        $this->get(route('product.visit', $product))->assertRedirect($product->affiliate_link);

        $this->assertDatabaseHas('product_clicks', ['product_id' => $product->id]);
        $this->assertSame(1, (int) $product->fresh()->click_count);
        $this->assertTrue($before->equalTo($product->fresh()->updated_at));
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')->assertOk()->assertViewHas('reviewCount', 1);
    }

    public function test_admin_can_maintain_catalog_without_losing_a_product_image_or_deleting_its_category(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->post('/categories', ['name' => 'Sepatu'])->assertRedirect('/categories');
        $category = Category::where('name', 'Sepatu')->firstOrFail();
        $fields = ['title' => 'Loafers', 'category_id' => $category->id, 'affiliate_link' => 'https://example.com/loafers'];
        $this->post('/products', $fields + ['image' => UploadedFile::fake()->image('sepatu.jpg')])
            ->assertSessionHasNoErrors()->assertRedirect('/products');
        $product = Product::where('title', 'Loafers')->firstOrFail();
        Storage::disk('public')->assertExists($product->image);

        $product->updated_at = now()->subDays(10);
        $product->save();
        $this->put(route('products.update', $product), $fields)->assertRedirect('/products');
        $this->assertTrue($product->fresh()->updated_at->isToday());
        $this->assertSame($product->image, $product->fresh()->image);
        $this->delete(route('categories.destroy', $category))->assertSessionHas('notice');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        $this->put(route('categories.update', $category), ['name' => 'Alas kaki'])->assertRedirect('/categories');
        $this->get('/category/alas-kaki')->assertOk()->assertSee('Loafers');
        $this->delete(route('products.destroy', $product))->assertRedirect('/products');
        Storage::disk('public')->assertMissing($product->image);
        $this->delete(route('categories.destroy', $category))->assertRedirect('/categories');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
