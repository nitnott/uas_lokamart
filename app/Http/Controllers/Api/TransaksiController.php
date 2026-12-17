<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TransaksiController extends Controller
{
    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required|string']);
        $user = User::where('email', $data['email'])->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return $this->json(false, 'Email atau password salah.', null, 401);
        }

        return $this->json(true, 'Login berhasil', ['token' => $user->createToken('api')->plainTextToken, 'role' => $user->role]);
    }

    public function logout(Request $r)
    {
        $r->user()->currentAccessToken()->delete();

        return $this->json(true, 'Logout berhasil', null);
    }

    public function checkout(Request $r, CheckoutService $service)
    {
        $data = $r->validate([
            'alamat_pengiriman' => 'required|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|integer|distinct',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);
        $keranjang = array_column($data['items'], 'jumlah', 'produk_id');
        $pesanan = $service->proses($r->user()->pelanggan, $keranjang, $data['alamat_pengiriman']);

        return $this->json(true, 'Checkout berhasil', $pesanan->load('detailPesanan'), 201);
    }

    private function json(bool $success, string $message, mixed $data, int $status = 200)
    {
        return response()->json(compact('success', 'message', 'data'), $status);
    }
}
