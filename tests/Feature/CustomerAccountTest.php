<?php

use App\Models\Admin;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function makeCustomerOrder(User $user, string $status = 'pending'): Order
{
    return Order::create([
        'user_id' => $user->id,
        'invoice_no' => Order::generateInvoiceNo(),
        'customer_name' => $user->name,
        'customer_phone' => '01000000000',
        'customer_address' => 'Test address',
        'shipping_method' => 'inside_dhaka',
        'shipping_cost' => 60,
        'payment_method' => 'cod',
        'payment_status' => 'pending',
        'order_status' => $status,
        'subtotal' => 100,
        'total' => 160,
    ]);
}

it('redirects guests to the customer login', function () {
    $this->get(route('user.profile.edit'))->assertRedirect(route('user.login'));
});

it('renders every account page', function () {
    $user = User::factory()->create();
    $order = makeCustomerOrder($user);
    $this->actingAs($user);

    foreach ([route('user.dashboard'), route('user.orders.index'), route('user.orders.show', $order), route('user.cancel-requests'), route('user.profile.edit')] as $url) {
        $this->get($url)->assertSuccessful()->assertSee('Cancel Requests');
    }
});

it('lets a customer request cancellation and an admin approve it', function () {
    $user = User::factory()->create();
    $order = makeCustomerOrder($user);

    $this->actingAs($user)
        ->post(route('user.orders.cancel-request', $order), ['cancel_reason' => 'Wrong size'])
        ->assertSessionHas('success');

    expect($order->fresh()->cancel_request_status)->toBe('pending');

    $this->seed(RolePermissionSeeder::class);
    $admin = Admin::create(['email' => 'orders@example.com', 'password' => 'password']);
    $admin->assignRole('Super Admin');
    $this->actingAs($admin, 'admin');

    $this->get(route('admin.orders.show', $order))->assertSee('Wrong size');
    $this->patch(route('admin.orders.cancel-request', $order), ['decision' => 'approve'])->assertSessionHas('success');

    expect($order->fresh())
        ->order_status->toBe('cancelled')
        ->cancel_request_status->toBe('approved')
        ->is_fraud->toBeFalse();
});

it('blocks cancel requests for delivered orders and other customers', function () {
    $user = User::factory()->create();
    $order = makeCustomerOrder($user, 'delivered');

    $this->actingAs($user)
        ->post(route('user.orders.cancel-request', $order), ['cancel_reason' => 'Late'])
        ->assertSessionHas('error');

    $this->actingAs(User::factory()->create())
        ->post(route('user.orders.cancel-request', $order), ['cancel_reason' => 'Late'])
        ->assertNotFound();
});

it('requires the current password to change email or password', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->put(route('user.profile.update'), ['name' => 'New', 'email' => 'new@example.com', 'current_password' => 'wrong'])
        ->assertSessionHasErrorsIn('profile', 'current_password');

    $this->put(route('user.profile.update'), ['name' => 'New', 'email' => 'new@example.com', 'current_password' => 'password'])
        ->assertSessionHasNoErrors();

    $this->put(route('user.password.update'), ['current_password' => 'password', 'password' => 'brand-new-pass', 'password_confirmation' => 'brand-new-pass'])
        ->assertSessionHasNoErrors();

    expect($user->fresh()->email)->toBe('new@example.com')
        ->and(Hash::check('brand-new-pass', $user->fresh()->password))->toBeTrue();
});
