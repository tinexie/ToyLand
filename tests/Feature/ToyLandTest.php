<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class ToyLandTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;
    private Product $bear;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->admin = User::where('login', 'administrator')->firstOrFail();
        $this->user = User::factory()->create(['login' => 'ivan'])->refresh();
        $this->bear = Product::where('title', 'Плюшевый медведь, 40 см')->firstOrFail();
    }

    private function registrationData(array $attributes = []): array
    {
        return array_merge([
            'lastname' => 'Иванова',
            'firstname' => 'Анна',
            'middlename' => 'Игоревна',
            'tel' => '+79001112233',
            'email' => 'anna@example.com',
            'login' => 'anna',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ], $attributes);
    }

    private function createOrder(User $user, array $attributes = []): Order
    {
        return $user->orders()->create(array_merge([
            'product_id' => $this->bear->id,
            'quantity' => 2,
            'total' => $this->bear->price * 2,
            'date' => now()->addDay()->toDateString(),
            'address' => 'Челябинск, улица Кирова, дом 10',
            'payment' => Order::PAYMENTS[0],
            'status_id' => Status::where('title', Status::NEW)->value('id'),
        ], $attributes));
    }

    public function test_catalog_and_statuses_are_seeded(): void
    {
        $this->assertSame(Status::TITLES, Status::orderBy('id')->pluck('title')->all());
        $this->assertGreaterThanOrEqual(5, Product::count());
        $this->assertSame(5, Product::distinct()->count('category'));
        $this->assertTrue($this->admin->isAdmin());
        $this->assertTrue(Hash::check('administrator', $this->admin->password));
        $this->assertNull(User::make(['login' => 'test', 'role' => 'admin'])->role);
    }

    public function test_home_login_and_registration_pages(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Логин');
        $this->get('/register')->assertOk()->assertSee('Фамилия');
    }

    public function test_customer_registration_and_role_protection(): void
    {
        $this->post('/register', $this->registrationData(['role' => 'admin']))
            ->assertSessionHasNoErrors()
            ->assertRedirect('/dashboard');

        $user = User::where('login', 'anna')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('user', $user->role);
        $this->assertSame('Иванова Анна Игоревна', $user->fullName());
        $this->assertSame('+79001112233', $user->tel);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->get('/dashboard')->assertRedirect(route('orders.index'));
    }

    public function test_duplicate_login_and_email_are_rejected(): void
    {
        $this->post('/register', $this->registrationData([
            'email' => $this->user->email,
            'login' => $this->user->login,
        ]))->assertSessionHasErrors(['email', 'login']);

        $this->assertGuest();
    }

    public function test_login_error_and_administrator_redirect(): void
    {
        $this->post('/login', [
            'login' => 'administrator',
            'password' => 'wrong',
        ])->assertSessionHasErrors(['login' => 'Неверный логин или пароль.']);

        $this->assertGuest();

        $this->post('/login', [
            'login' => 'administrator',
            'password' => 'administrator',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($this->admin);
        $this->get('/dashboard')->assertRedirect(route('admin.orders'));
    }

    public function test_access_control(): void
    {
        $this->get('/orders')->assertRedirect('/login');
        $this->get('/admin/orders')->assertRedirect('/login');
        $this->actingAs($this->user)->get('/admin/orders')->assertForbidden();
        $this->actingAs($this->admin)->get('/orders')->assertForbidden();
        $this->actingAs($this->admin)->get('/orders/create')->assertForbidden();
    }

    public function test_order_form_catalog_and_total(): void
    {
        Livewire::actingAs($this->user)->test('pages::orders.create')
            ->assertSee('Плюшевый медведь, 40 см')
            ->assertSee('990 ₽')
            ->assertSee('Сумма заказа: 0 ₽')
            ->set('product_id', (string) $this->bear->id)
            ->assertSee('Сумма заказа: 990 ₽')
            ->set('quantity', 3)
            ->assertSee('Сумма заказа: 2 970 ₽');
    }

    public function test_order_validation_and_creation(): void
    {
        $form = Livewire::actingAs($this->user)->test('pages::orders.create')
            ->set('product_id', (string) $this->bear->id)
            ->set('quantity', 25)
            ->set('date', now()->toDateString())
            ->set('address', '')
            ->set('payment', 'неизвестный')
            ->call('save')
            ->assertHasErrors([
                'quantity' => 'max',
                'date' => 'after',
                'address' => 'required',
                'payment' => 'in',
            ]);

        $this->assertDatabaseCount('orders', 0);

        $form->set('quantity', 3)
            ->set('date', now()->addDay()->toDateString())
            ->set('address', 'Челябинск, улица Кирова, дом 10')
            ->set('payment', Order::PAYMENTS[1])
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('orders.index'));

        $order = Order::firstOrFail();

        $this->assertEquals($this->user->id, $order->user_id);
        $this->assertEquals(2970, $order->total);
        $this->assertSame(Status::NEW, $order->status->title);
    }

    public function test_customer_sees_only_own_orders(): void
    {
        $this->createOrder($this->user, ['address' => 'Мой адрес, дом 15']);
        $this->createOrder(User::factory()->create(), ['address' => 'Чужой адрес, дом 99']);

        Livewire::actingAs($this->user)->test('pages::orders.index')
            ->assertSee('Мой адрес, дом 15')
            ->assertSee('1 980 ₽')
            ->assertDontSee('Чужой адрес, дом 99');
    }

    public function test_administrator_can_see_customer_details_and_change_status(): void
    {
        $order = $this->createOrder($this->user);
        $status = Status::where('title', 'собран')->firstOrFail();

        Livewire::actingAs($this->admin)->test('pages::admin.orders')
            ->assertSee($this->user->fullName())
            ->assertSee($this->user->tel)
            ->assertSee($this->user->email)
            ->call('updateStatus', $order->id, $status->id)
            ->assertHasNoErrors();

        $this->assertSame('собран', $order->fresh()->status->title);

        Livewire::actingAs($this->user)->test('pages::orders.index')
            ->assertSee('собран');
    }

    public function test_customer_cannot_update_order_status(): void
    {
        $order = $this->createOrder($this->user);
        $status = Status::where('title', 'доставлен')->firstOrFail();

        $component = Livewire::actingAs($this->admin)->test('pages::admin.orders');

        $this->actingAs($this->user);

        $component->call('updateStatus', $order->id, $status->id)->assertForbidden();

        $this->assertSame(Status::NEW, $order->fresh()->status->title);
    }

    public function test_ordered_product_cannot_be_deleted(): void
    {
        $this->createOrder($this->user);

        $this->expectException(QueryException::class);

        $this->bear->delete();
    }

    public function test_customer_can_update_profile(): void
    {
        $this->actingAs($this->user)->get('/settings/profile')->assertOk();

        Livewire::actingAs($this->user)->test('pages::settings.profile')
            ->set('lastname', 'Петров')
            ->set('firstname', 'Иван')
            ->set('middlename', 'Сергеевич')
            ->set('tel', '+79001112233')
            ->call('updateProfileInformation')
            ->assertHasNoErrors();

        $this->assertSame('Петров Иван Сергеевич', $this->user->fresh()->fullName());
        $this->assertSame('+79001112233', $this->user->fresh()->tel);
    }
}
