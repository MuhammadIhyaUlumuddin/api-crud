<?php

namespace App\Http\Controllers\API;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    // GET /api/orders
    public function index()
    {
        try {
            $orders = Order::orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'message' => 'Data orders berhasil diambil',
                'data' => $orders
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error fetching orders: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data orders',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // POST /api/orders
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
                    'message' => 'Validasi gagal',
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
                'message' => 'Gagal membuat pesanan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // GET /api/orders/{id}
    public function show($id)
    {
        try {
            $order = Order::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $order
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Order tidak ditemukan'
            ], 404);
        }
    }

    // PUT /api/orders/{id}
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
                'message' => 'Pesanan berhasil diupdate',
                'data' => $order
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate pesanan'
            ], 500);
        }
    }

    // DELETE /api/orders/{id}
    public function destroy($id)
    {
        try {
            $order = Order::findOrFail($id);
            $order->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dihapus'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pesanan'
            ], 500);
        }
    }

    // GET /api/orders/status/count
    public function getStatusCount()
    {
        try {
            $total = Order::count();
            $baru = Order::where('status', 'baru')->count();
            $diproses = Order::where('status', 'diproses')->count();
            $selesai = Order::where('status', 'selesai')->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $total,
                    'baru' => $baru,
                    'diproses' => $diproses,
                    'selesai' => $selesai
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik'
            ], 500);
        }
    }
}
