<?php

namespace Tests\Feature;

use App\Mail\RegisterOtpMail;
use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BookstoreFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->createBookstoreSchema();
        $this->seedSampleData();
    }

    private function createBookstoreSchema(): void
    {
        Schema::dropAllTables();

        Schema::create('users', function (Blueprint $table) {
            $table->increments('user_id');
            $table->string('username')->unique();
            $table->string('password_hashed');
            $table->string('email')->unique();
            $table->string('fullname')->nullable();
            $table->string('role')->default('Customer');
            $table->string('status')->default('Active');
            $table->string('phone')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->increments('category_id');
            $table->string('category_name');
        });

        Schema::create('books', function (Blueprint $table) {
            $table->increments('book_id');
            $table->string('title');
            $table->string('author')->nullable();
            $table->integer('category_id')->default(1);
            $table->decimal('price', 12, 2)->default(0);
            $table->integer('discount')->default(0);
            $table->text('description')->nullable();
            $table->string('link_images')->nullable();
            $table->integer('sold_quantity')->default(0);
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('inventory', function (Blueprint $table) {
            $table->increments('inventory_id');
            $table->integer('book_id');
            $table->integer('stock')->default(0);
            $table->integer('reorder_level')->default(5);
            $table->string('stock_status')->default('In Stock');
            $table->timestamp('last_updated')->nullable();
        });

        Schema::create('book_views', function (Blueprint $table) {
            $table->increments('view_id');
            $table->integer('user_id')->nullable();
            $table->integer('book_id');
            $table->timestamp('viewed_at')->nullable();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->increments('review_id');
            $table->integer('user_id');
            $table->integer('book_id');
            $table->integer('rating');
            $table->text('comment');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('wishlist', function (Blueprint $table) {
            $table->increments('wishlist_id');
            $table->integer('user_id');
            $table->integer('book_id');
        });

        Schema::create('cart', function (Blueprint $table) {
            $table->increments('cart_id');
            $table->integer('user_id');
            $table->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->increments('cart_item_id');
            $table->integer('cart_id');
            $table->integer('book_id');
            $table->integer('quantity')->default(1);
            $table->timestamp('added_at')->nullable();
        });

        Schema::create('addresses', function (Blueprint $table) {
            $table->increments('address_id');
            $table->integer('user_id');
            $table->string('fullname');
            $table->string('phone');
            $table->string('city');
            $table->string('district')->default('');
            $table->string('ward');
            $table->string('street');
            $table->boolean('is_default')->default(false);
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->increments('coupon_id');
            $table->string('code')->unique();
            $table->decimal('discount', 10, 2);
            $table->string('status')->default('active');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->increments('order_id');
            $table->integer('user_id');
            $table->string('fullname');
            $table->string('phone')->default('');
            $table->decimal('total_amount', 12, 2);
            $table->string('status')->default('pending');
            $table->string('shipping_address');
            $table->string('payment_method')->default('COD');
            $table->decimal('shipping_fee', 12, 2)->default(30000);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->string('coupon_code')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->increments('order_item_id');
            $table->integer('order_id');
            $table->integer('book_id');
            $table->integer('quantity');
            $table->decimal('price', 12, 2);
        });
    }

    private function seedSampleData(): void
    {
        DB::table('categories')->insert([
            ['category_id' => 1, 'category_name' => 'Sách kỹ năng'],
        ]);

        DB::table('books')->insert([
            [
                'book_id' => 1,
                'title' => 'Đắc Nhân Tâm',
                'author' => 'Dale Carnegie',
                'category_id' => 1,
                'price' => 100000,
                'discount' => 0,
                'description' => 'Sách giao tiếp kinh điển.',
                'link_images' => 'https://example.com/dac-nhan-tam.jpg',
                'sold_quantity' => 10,
                'created_at' => now(),
            ],
        ]);

        DB::table('inventory')->insert([
            [
                'inventory_id' => 1,
                'book_id' => 1,
                'stock' => 20,
                'reorder_level' => 5,
                'stock_status' => 'In Stock',
                'last_updated' => now(),
            ],
        ]);

        DB::table('coupons')->insert([
            [
                'coupon_id' => 1,
                'code' => 'WELCOME2025',
                'discount' => 20,
                'status' => 'active',
                'created_at' => now(),
            ],
        ]);

        User::create([
            'username' => 'admin_user',
            'email' => 'admin@shop.com',
            'fullname' => 'Admin User',
            'password_hashed' => Hash::make('123456abc'),
            'role' => 'Admin',
            'status' => 'Active',
        ]);

        User::create([
            'username' => 'customer_user',
            'email' => 'customer@shop.com',
            'fullname' => 'Customer User',
            'password_hashed' => Hash::make('123456'),
            'role' => 'Customer',
            'status' => 'Active',
        ]);
    }

    public function test_storefront_pages_and_filters_load_successfully(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Đắc Nhân Tâm');
        $this->get('/?category=1')->assertStatus(200)->assertSee('Sách kỹ năng');
        $this->get('/?view=best_seller')->assertStatus(200);
        $this->get('/?keyword=Dale')->assertStatus(200)->assertSee('Đắc Nhân Tâm');
        $this->get('/books/1')->assertStatus(200)->assertSee('Đắc Nhân Tâm');
    }

    public function test_registration_requires_email_otp_verification(): void
    {
        Mail::fake();

        // Invalid registration returns per-field validation errors
        $this->post('/register', [
            'username' => 'a',
            'email' => 'invalid-email',
            'fullname' => 'X',
            'password' => '123',
            'password_confirmation' => '456',
        ])->assertSessionHasErrors(['username', 'email', 'fullname', 'password']);

        // Valid registration sends OTP mail and does not create user yet
        $capturedOtp = null;
        $this->post('/register', [
            'username' => 'new_reader',
            'email' => 'reader@example.com',
            'fullname' => 'Nguyễn Văn Đọc',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('register.otp'));

        Mail::assertSent(RegisterOtpMail::class, function (RegisterOtpMail $mail) use (&$capturedOtp) {
            $capturedOtp = $mail->otp;
            return $mail->hasTo('reader@example.com') && strlen($mail->otp) === 6;
        });

        $this->assertDatabaseMissing('users', ['username' => 'new_reader']);

        // Wrong OTP fails
        $this->post(route('register.otp.verify'), ['otp' => '000000'])
            ->assertSessionHasErrors('otp');

        // Correct OTP creates user and redirects to login
        $this->post(route('register.otp.verify'), ['otp' => $capturedOtp])
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'username' => 'new_reader',
            'email' => 'reader@example.com',
            'status' => 'Active',
        ]);
    }

    public function test_cod_checkout_deducts_stock_and_cancelling_restores_stock(): void
    {
        $customer = User::where('username', 'customer_user')->first();

        $this->actingAs($customer)
            ->post(route('cart.add'), ['book_id' => 1, 'quantity' => 3])
            ->assertRedirect();

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'address_id' => 'new',
            'fullname' => 'Customer User',
            'phone' => '0909123456',
            'city' => 'Thành phố Hồ Chí Minh',
            'ward' => 'Phường Sài Gòn',
            'street' => 'Số 10 Lê Lợi',
            'payment_method' => 'COD',
        ]);

        $order = DB::table('orders')->latest('order_id')->first();
        $response->assertRedirect(route('checkout.success', $order->order_id));

        $this->assertEquals('pending', $order->status);
        $this->assertEquals(330000.0, (float) $order->total_amount); // 3 * 100,000 + 30,000 ship
        $this->assertEquals(17, DB::table('inventory')->where('book_id', 1)->value('stock'));
        $this->assertEquals(13, Book::find(1)->sold_quantity);

        // Cancel order -> stock & sold_quantity restored atomically
        $this->actingAs($customer)
            ->post(route('orders.cancel', $order->order_id))
            ->assertRedirect(route('orders.show', $order->order_id));

        $this->assertEquals('cancelled', DB::table('orders')->where('order_id', $order->order_id)->value('status'));
        $this->assertEquals(20, DB::table('inventory')->where('book_id', 1)->value('stock'));
        $this->assertEquals(10, Book::find(1)->sold_quantity);
    }

    public function test_vietcombank_qr_checkout_skips_pending_to_processing_with_coupon(): void
    {
        $customer = User::where('username', 'customer_user')->first();

        $this->actingAs($customer)->post(route('cart.add'), ['book_id' => 1, 'quantity' => 2]);
        $this->actingAs($customer)->post(route('cart.apply_coupon'), ['coupon_code' => 'WELCOME2025'])
            ->assertRedirect(route('cart.index'));

        $this->actingAs($customer)->post(route('checkout.store'), [
            'address_id' => 'new',
            'fullname' => 'Customer User',
            'phone' => '0909123456',
            'city' => 'Thành phố Hà Nội',
            'ward' => 'Phường Ba Đình',
            'street' => 'Số 5 Hoàng Diệu',
            'payment_method' => 'Banking',
            'banking_paid' => '1',
        ])->assertRedirect();

        $order = DB::table('orders')->latest('order_id')->first();
        $this->assertEquals('processing', $order->status);
        $this->assertEquals('WELCOME2025', $order->coupon_code);
        $this->assertEquals(40000.0, (float) $order->discount_amount); // 20% of 200,000
        $this->assertEquals(190000.0, (float) $order->total_amount);   // 200,000 - 40,000 + 30,000
        $this->assertEquals(18, DB::table('inventory')->where('book_id', 1)->value('stock'));
    }

    public function test_admin_middleware_enforces_role_based_access(): void
    {
        $customer = User::where('username', 'customer_user')->first();
        $admin = User::where('username', 'admin_user')->first();

        $this->get('/admin')->assertRedirect(route('login'));
        $this->actingAs($customer)->get('/admin')->assertRedirect('/');
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/books')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/orders')->assertStatus(200);
    }
}
