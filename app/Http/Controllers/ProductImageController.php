<?php

namespace App\Http\Controllers;

use App\Models\ProductImage;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    // Lấy tất cả hình ảnh sản phẩm
    public function index()
    {
        return ProductImage::all();
    }

    // Tạo hình ảnh sản phẩm mới
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'image_url' => 'required|string',
        ]);

        $productImage = ProductImage::create($validated);
        return response()->json($productImage, 201);
    }

    // Lấy hình ảnh sản phẩm theo ID
    public function show($id)
    {
        $productImage = ProductImage::findOrFail($id);
        return response()->json($productImage);
    }

    // Cập nhật hình ảnh sản phẩm
    public function update(Request $request, $id)
    {
        $productImage = ProductImage::findOrFail($id);

        $validated = $request->validate([
            'image_url' => 'string',
        ]);

        $productImage->update($validated);
        return response()->json($productImage);
    }

    // Xóa hình ảnh sản phẩm
    public function destroy($id)
    {
        $productImage = ProductImage::findOrFail($id);
        $productImage->delete();
        return response()->json(null, 204);
    }
}
