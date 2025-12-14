<?php

namespace App\Http\Controllers;

use App\Models\Token;
use Illuminate\Http\Request;

class TokenController extends Controller
{
    // Lấy tất cả token
    public function index()
    {
        return Token::all();
    }

    // Tạo token mới
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'token' => 'required|string|unique:tokens,token',
            'expires_at' => 'required|date',
        ]);

        $token = Token::create($validated);
        return response()->json($token, 201);
    }

    // Lấy token theo ID
    public function show($id)
    {
        $token = Token::findOrFail($id);
        return response()->json($token);
    }

    // Cập nhật token
    public function update(Request $request, $id)
    {
        $token = Token::findOrFail($id);

        $validated = $request->validate([
            'expires_at' => 'date',
        ]);

        $token->update($validated);
        return response()->json($token);
    }

    // Xóa token
    public function destroy($id)
    {
        $token = Token::findOrFail($id);
        $token->delete();
        return response()->json(null, 204);
    }
}
