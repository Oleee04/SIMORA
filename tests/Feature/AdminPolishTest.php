<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminPolishTest extends TestCase
{
    public function test_admin_create_product_form_loads_dynamic_brands_including_vespa()
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $this->actingAs($admin)->get(route('backend.produk.create'))
            ->assertStatus(200)
            ->assertSee('Vespa');
    }
}
