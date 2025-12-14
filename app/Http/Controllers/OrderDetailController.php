<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use Illuminate\Http\Request;

class OrderDetailController extends Controller
{
    // Lấy tất cả chi tiết đơn hàng
    public function index()
    {
        return OrderDetail::all();
    }

    // Tạo chi tiết đơn hàng mới
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        $orderDetail = OrderDetail::create($validated);
        return response()->json($orderDetail, 201);
    }

    // Lấy chi tiết đơn hàng theo ID
    public function show($id)
    {
        $orderDetail = OrderDetail::findOrFail($id);
        return response()->json($orderDetail);
    }

    // Cập nhật chi tiết đơn hàng
    public function update(Request $request, $id)
    {
        $orderDetail = OrderDetail::findOrFail($id);

        $validated = $request->validate([
            'quantity' => 'integer',
            'price' => 'numeric',
        ]);

        $orderDetail->update($validated);
        return response()->json($orderDetail);
    }

    // Xóa chi tiết đơn hàng
    public function destroy($id)
    {
        $orderDetail = OrderDetail::findOrFail($id);
        $orderDetail->delete();
        return response()->json(null, 204);
    }
}
