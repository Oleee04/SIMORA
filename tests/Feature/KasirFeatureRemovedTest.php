<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class KasirFeatureRemovedTest extends TestCase
{
    public function test_kasir_routes_are_not_registered_or_reachable(): void
    {
        $this->assertFalse(Route::has('kasir.index'));
        $this->assertFalse(Route::has('kasir.proses'));
        $this->assertFalse(Route::has('kasir.invoice'));

        $this->get('/kasir')->assertNotFound();
        $this->post('/kasir/transaksi/ORD123/proses', ['status' => 'paid'])->assertNotFound();
        $this->get('/kasir/transaksi/ORD123/struk')->assertNotFound();
    }
}
