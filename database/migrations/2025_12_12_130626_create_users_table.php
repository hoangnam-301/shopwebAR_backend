<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên người dùng
            $table->string('email')->unique(); // Email
            $table->timestamp('email_verified_at')->nullable(); // Thời gian xác nhận email
            $table->string('password'); // Mật khẩu
            $table->rememberToken(); // Token nhớ đăng nhập
            $table->timestamps(); // Thời gian tạo và cập nhật
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
