<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class CustomerAuthTest extends TestCase
{
    public function test_customer_can_login_successfully()
    {
        $response = $this->post(route('login'), [
            'email' => 'customer@gmail.com',
            'password' => 'customer123',
        ]);

        $response->assertRedirect(route('beranda'));
        $this->assertAuthenticated();
        
        $user = auth()->user();
        $this->assertEquals('customer@gmail.com', $user->email);
        $this->assertEquals('2', $user->role);
    }

    public function test_second_customer_can_login_successfully()
    {
        $response = $this->post(route('login'), [
            'email' => 'costumer321@gmail.com',
            'password' => 'costumer321',
        ]);

        $response->assertRedirect(route('beranda'));
        $this->assertAuthenticated();
        
        $user = auth()->user();
        $this->assertEquals('costumer321@gmail.com', $user->email);
        $this->assertEquals('2', $user->role);
    }
}
