<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_homepage_shows_air_conditioner_catalog(): void
    {
        $this->actingAs(User::factory()->create());

        Product::create([
            'nama_barang' => 'AC Split Eco',
            'brand' => 'Gree',
            'tipe_ac' => 'Split • Standard',
            'kapasitas' => '1/2 PK',
            'harga' => 2750000,
            'stok' => 8,
            'deskripsi' => 'Pendinginan hemat energi.',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Katalog pilihan')
            ->assertSee('Gree')
            ->assertSee('AC Split Eco')
            ->assertSee('1/2 PK');
    }

    public function test_login_always_redirects_to_light_cooling_catalog(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('test-password'),
        ]);

        $this->withSession(['url.intended' => '/concerts'])
            ->post(route('login.process'), [
                'email' => $user->email,
                'password' => 'test-password',
            ])
            ->assertRedirect(route('products.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_database_seeder_creates_light_cooling_admin_and_sample_ac_products(): void
    {
        config([
            'admin.name' => 'Light Cooling',
            'admin.email' => 'admin@example.test',
            'admin.password' => 'test-only-password',
        ]);

        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\DatabaseSeeder']);

        $admin = User::where('email', 'admin@example.test')->firstOrFail();

        $this->assertSame('Light Cooling', $admin->name);
        $this->assertTrue(Hash::check('test-only-password', $admin->password));
        $this->assertSame(6, Product::whereNotNull('brand')->count());
    }
}
