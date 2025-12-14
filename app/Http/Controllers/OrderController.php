<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Lấy tất cả đơn hàng
    public function index()
    {
        return Order::with('user')->get();
    }

    // Tạo đơn hàng mới
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'total_price' => 'required|numeric',
            'status' => 'required|string',
        ]);

        $order = Order::create($validated);
        return response()->json($order, 201);
    }

    // Lấy thông tin đơn hàng theo ID
    public function show($id)
    {
        $order = Order::with('user')->findOrFail($id);
        return response()->json($order);
    }

    // Cập nhật đơn hàng
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'total_price' => 'numeric',
            'status' => 'string',
        ]);

        $order->update($validated);
        return response()->json($order);
    }

    // Xóa đơn hàng
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return response()->json(null, 204);
    }
}
