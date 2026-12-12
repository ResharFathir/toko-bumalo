<?php

namespace Tests\Feature\Admin;

use App\Models\HomeSlide;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeSlideControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_home_slide(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create(['name' => 'Bumalo Runner']);

        $this->actingAs($admin)
            ->get(route('admin.home-slides.index'))
            ->assertOk()
            ->assertSee('Slider beranda');

        $this->actingAs($admin)
            ->get(route('admin.home-slides.create'))
            ->assertOk()
            ->assertSee($product->name);

        $this->actingAs($admin)
            ->post(route('admin.home-slides.store'), [
                'product_id' => $product->id,
                'sort_order' => 3,
                'is_active' => 1,
            ])
            ->assertRedirectToRoute('admin.home-slides.index');

        $slide = HomeSlide::query()->where('product_id', $product->id)->firstOrFail();
        $this->assertDatabaseHas('home_slides', [
            'id' => $slide->id,
            'product_id' => $product->id,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.home-slides.edit', $slide))
            ->assertOk()
            ->assertSee($product->name);

        $this->actingAs($admin)
            ->put(route('admin.home-slides.update', $slide), [
                'product_id' => $product->id,
                'sort_order' => 1,
            ])
            ->assertRedirectToRoute('admin.home-slides.index');

        $this->assertDatabaseHas('home_slides', [
            'id' => $slide->id,
            'sort_order' => 1,
            'is_active' => false,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.home-slides.destroy', $slide))
            ->assertRedirectToRoute('admin.home-slides.index');

        $this->assertDatabaseMissing('home_slides', ['id' => $slide->id]);
    }

    public function test_admin_cannot_add_a_duplicate_product_to_the_slider(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create();
        HomeSlide::create(['product_id' => $product->id, 'sort_order' => 1, 'is_active' => true]);

        $this->actingAs($admin)
            ->from(route('admin.home-slides.create'))
            ->post(route('admin.home-slides.store'), [
                'product_id' => $product->id,
                'sort_order' => 2,
            ])
            ->assertRedirectBackWithErrors(['product_id']);

        $this->assertDatabaseCount('home_slides', 1);
    }

    public function test_admin_cannot_add_an_inactive_product_to_the_slider(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create(['is_active' => false]);

        $this->actingAs($admin)
            ->from(route('admin.home-slides.create'))
            ->post(route('admin.home-slides.store'), [
                'product_id' => $product->id,
                'sort_order' => 1,
            ])
            ->assertRedirectBackWithErrors(['product_id']);

        $this->assertDatabaseCount('home_slides', 0);
    }

    public function test_customer_cannot_manage_home_slides(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->get(route('admin.home-slides.index'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_from_home_slide_management(): void
    {
        $this->get(route('admin.home-slides.index'))
            ->assertRedirectToRoute('login');
    }
}
