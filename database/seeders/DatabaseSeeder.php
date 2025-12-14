<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Role;
use App\Models\Token;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Tạo 10 bản ghi cho người dùng
        User::factory(10)->create();

        // Tạo 10 bản ghi cho danh mục
        Category::factory(10)->create();

        // Tạo 10 bản ghi cho sản phẩm
        Product::factory(10)->create();

        // Tạo 10 bản ghi cho đơn hàng
        Order::factory(10)->create();

        // Tạo 10 bản ghi cho chi tiết đơn hàng
        OrderDetail::factory(10)->create();

        // Tạo 10 bản ghi cho hình ảnh sản phẩm
        ProductImage::factory(10)->create();

        // Tạo 5 bản ghi cho roles (vai trò người dùng)
        Role::factory(5)->create();

        // Tạo 10 bản ghi cho tokens (mã thông báo bảo mật)
        Token::factory(10)->create();
    }
}
