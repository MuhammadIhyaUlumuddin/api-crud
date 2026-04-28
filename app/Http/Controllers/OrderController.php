<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    // API: Get all orders
    public function index()
    {
        try {
            $orders = Order::orderBy('created_at', 'desc')->get();
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dimuat',
                'data' => $orders
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error loading orders: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data: ' . $e->getMessage()
            ], 500);
        }
    }

    // API: Store new order
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nama_pemesan' => 'required|string|max:255',
                'nomor_wa' => 'required|string|max:20',
                'email' => 'required|email|max:255',
                'nama_produk' => 'required|string|max:255',
                'jumlah' => 'required|integer|min:1',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $order = Order::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat!',
                'data' => $order
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error creating order: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    // API: Get single order
    public function show($id)
    {
        try {
            $order = Order::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $order
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }

    // API: Update order
    public function update(Request $request, $id)
    {
        try {
            $order = Order::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'nama_pemesan' => 'sometimes|string|max:255',
                'nomor_wa' => 'sometimes|string|max:20',
                'email' => 'sometimes|email|max:255',
                'nama_produk' => 'sometimes|string|max:255',
                'jumlah' => 'sometimes|integer|min:1',
                'status' => 'sometimes|in:baru,diproses,selesai'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $order->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil diupdate!',
                'data' => $order
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    // API: Delete order
    public function destroy($id)
    {
        try {
            $order = Order::findOrFail($id);
            $order->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Web: Show order form
    public function form()
    {
        return view('order-form');
    }

    // Web: Show admin dashboard
    public function admin()
    {
        return view('admin');
    }
}
