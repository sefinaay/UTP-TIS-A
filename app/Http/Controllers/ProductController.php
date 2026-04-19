<?php

namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

/**
 * @OA\Info(
 *     title="Product API Documentation",
 *     version="1.0.0",
 *     description="API untuk mengelola data produk (mock JSON storage)"
 * )
 * 
 * @OA\Server(
 *     url="http://localhost:8000/api",
 *     description="Local Server"
 * )
 * 
 * @OA\Schema(
 *     schema="Product",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="nama_produk", type="string", example="Keripik Pisang Coklat"),
 *     @OA\Property(property="harga", type="number", format="float", example=18000),
 *     @OA\Property(property="stok", type="integer", example=40),
 *     @OA\Property(property="kategori", type="string", example="Keripik"),
 *     @OA\Property(property="rating", type="number", format="float", example=4.5),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */

class ProductController extends Controller
{
    private string $jsonPath = 'products.json';

    private function readData(): array
    {
        if (!Storage::exists($this->jsonPath)) {
            Storage::put($this->jsonPath, json_encode([]));
            return [];
        }
        $content = Storage::get($this->jsonPath);
        return json_decode($content, true) ?? [];
    }

    private function writeData(array $data): void
    {
        Storage::put($this->jsonPath, json_encode(array_values($data), JSON_PRETTY_PRINT));
    }

    private function generateId(array $data): int
    {
        if (empty($data)) return 1;
        return max(array_column($data, 'id')) + 1;
    }

    /**
 * @OA\Get(
 *     path="/products",
 *     summary="Ambil semua produk",
 *     tags={"Products"},
 *     @OA\Response(
 *         response=200,
 *         description="Data berhasil diambil",
 *         @OA\JsonContent(
 *             @OA\Property(property="status", type="string", example="success"),
 *             @OA\Property(property="message", type="string", example="Data berhasil diambil"),
 *             @OA\Property(property="total", type="integer", example=4),
 *             @OA\Property(property="data", type="array",
 *                 @OA\Items(ref="#/components/schemas/Product")
 *             )
 *         )
 *     )
 * )
 */
    // GET 
    public function index()
    {
        $products = $this->readData();
        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil diambil',
            'total'   => count($products),
            'data'    => $products,
        ], 200);
    }

    /**
 * @OA\Get(
 *     path="/products/{id}",
 *     summary="Ambil produk berdasarkan ID",
 *     tags={"Products"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer"),
 *         description="ID Produk"
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Data berhasil diambil",
 *         @OA\JsonContent(
 *             @OA\Property(property="status", type="string", example="success"),
 *             @OA\Property(property="data", ref="#/components/schemas/Product")
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Produk tidak ditemukan",
 *         @OA\JsonContent(
 *             @OA\Property(property="status", type="string", example="error"),
 *             @OA\Property(property="message", type="string", example="Produk dengan ID 99 tidak ditemukan")
 *         )
 *     )
 * )
 */
    // GET yang id
    public function show(int $id)
    {
        $products = $this->readData();
        $product = collect($products)->firstWhere('id', $id);

        if (!$product) {
            return response()->json([
                'status'  => 'error',
                'message' => "Produk dengan ID {$id} tidak ditemukan",
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil diambil',
            'data'    => $product,
        ], 200);
    }

    /**
 * @OA\Post(
 *     path="/products",
 *     summary="Tambah produk baru",
 *     tags={"Products"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"nama_produk","harga","stok","kategori","rating"},
 *             @OA\Property(property="nama_produk", type="string", example="Keripik Tempe"),
 *             @OA\Property(property="harga", type="number", example=10000),
 *             @OA\Property(property="stok", type="integer", example=50),
 *             @OA\Property(property="kategori", type="string", example="Keripik"),
 *             @OA\Property(property="rating", type="number", example=4.2)
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Produk berhasil dibuat",
 *         @OA\JsonContent(
 *             @OA\Property(property="status", type="string", example="success"),
 *             @OA\Property(property="data", ref="#/components/schemas/Product")
 *         )
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validasi gagal",
 *         @OA\JsonContent(
 *             @OA\Property(property="status", type="string", example="error"),
 *             @OA\Property(property="message", type="string", example="Validasi gagal"),
 *             @OA\Property(property="errors", type="object")
 *         )
 *     )
 * )
 */
    // POST 
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_produk' => 'required|string|min:2|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'kategori'    => 'required|string|max:100',
            'rating'      => 'required|numeric|min:0|max:5',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.min'      => 'Nama produk minimal 2 karakter.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'harga.min'            => 'Harga tidak boleh negatif.',
            'stok.required'        => 'Stok wajib diisi.',
            'stok.integer'         => 'Stok harus berupa bilangan bulat.',
            'stok.min'             => 'Stok tidak boleh negatif.',
            'kategori.required'    => 'Kategori wajib diisi.',
            'rating.required'      => 'Rating wajib diisi.',
            'rating.numeric'       => 'Rating harus berupa angka.',
            'rating.min'           => 'Rating minimal 0.',
            'rating.max'           => 'Rating maksimal 5.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $products = $this->readData();

        $newProduct = [
            'id'          => $this->generateId($products),
            'nama_produk' => $request->nama_produk,
            'harga'       => (float) $request->harga,
            'stok'        => (int) $request->stok,
            'kategori'    => $request->kategori,
            'rating'      => (float) $request->rating,
            'created_at'  => now()->toISOString(),
            'updated_at'  => now()->toISOString(),
        ];

        $products[] = $newProduct;
        $this->writeData($products);

        return response()->json([
            'status'  => 'success',
            'message' => 'Produk berhasil dibuat',
            'data'    => $newProduct,
        ], 201);
    }

    /**
 * @OA\Put(
 *     path="/products/{id}",
 *     summary="Update seluruh data produk",
 *     tags={"Products"},
 *     @OA\Parameter(
 *         name="id", in="path", required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"nama_produk","harga","stok","kategori","rating"},
 *             @OA\Property(property="nama_produk", type="string", example="Keripik Tempe Update"),
 *             @OA\Property(property="harga", type="number", example=12000),
 *             @OA\Property(property="stok", type="integer", example=30),
 *             @OA\Property(property="kategori", type="string", example="Keripik"),
 *             @OA\Property(property="rating", type="number", example=4.0)
 *         )
 *     ),
 *     @OA\Response(response=200, description="Produk berhasil diupdate",
 *         @OA\JsonContent(
 *             @OA\Property(property="status", type="string", example="success"),
 *             @OA\Property(property="data", ref="#/components/schemas/Product")
 *         )
 *     ),
 *     @OA\Response(response=404, description="Produk tidak ditemukan"),
 *     @OA\Response(response=422, description="Validasi gagal")
 * )
 */
    // PUT 
    public function update(Request $request, int $id)
    {
        $products = $this->readData();

        $index = null;
        foreach ($products as $key => $product) {
            if ($product['id'] === $id) {
                $index = $key;
                break;
            }
        }

        if ($index === null) {
            return response()->json([
                'status'  => 'error',
                'message' => "Produk dengan ID {$id} tidak ditemukan",
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_produk' => 'required|string|min:2|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'kategori'    => 'required|string|max:100',
            'rating'      => 'required|numeric|min:0|max:5',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'harga.required'       => 'Harga wajib diisi.',
            'stok.required'        => 'Stok wajib diisi.',
            'kategori.required'    => 'Kategori wajib diisi.',
            'rating.required'      => 'Rating wajib diisi.',
            'rating.max'           => 'Rating maksimal 5.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $products[$index] = [
            'id'          => $id,
            'nama_produk' => $request->nama_produk,
            'harga'       => (float) $request->harga,
            'stok'        => (int) $request->stok,
            'kategori'    => $request->kategori,
            'rating'      => (float) $request->rating,
            'created_at'  => $products[$index]['created_at'],
            'updated_at'  => now()->toISOString(),
        ];

        $this->writeData($products);

        return response()->json([
            'status'  => 'success',
            'message' => 'Produk berhasil diupdate (seluruh data)',
            'data'    => $products[$index],
        ], 200);
    }

    /**
 * @OA\Patch(
 *     path="/products/{id}",
 *     summary="Update sebagian data produk",
 *     tags={"Products"},
 *     @OA\Parameter(
 *         name="id", in="path", required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="nama_produk", type="string", example="Keripik Pisang"),
 *             @OA\Property(property="harga", type="number", example=20000),
 *             @OA\Property(property="stok", type="integer", example=25),
 *             @OA\Property(property="kategori", type="string", example="Keripik"),
 *             @OA\Property(property="rating", type="number", example=4.8)
 *         )
 *     ),
 *     @OA\Response(response=200, description="Produk berhasil diupdate sebagian",
 *         @OA\JsonContent(
 *             @OA\Property(property="status", type="string", example="success"),
 *             @OA\Property(property="data", ref="#/components/schemas/Product")
 *         )
 *     ),
 *     @OA\Response(response=404, description="Produk tidak ditemukan"),
 *     @OA\Response(response=422, description="Validasi gagal")
 * )
 */
    // PATCH 
    public function patch(Request $request, int $id)
    {
        $products = $this->readData();

        $index = null;
        foreach ($products as $key => $product) {
            if ($product['id'] === $id) {
                $index = $key;
                break;
            }
        }

        if ($index === null) {
            return response()->json([
                'status'  => 'error',
                'message' => "Produk dengan ID {$id} tidak ditemukan",
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_produk' => 'sometimes|string|min:2|max:255',
            'harga'       => 'sometimes|numeric|min:0',
            'stok'        => 'sometimes|integer|min:0',
            'kategori'    => 'sometimes|string|max:100',
            'rating'      => 'sometimes|numeric|min:0|max:5',
        ], [
            'nama_produk.min' => 'Nama produk minimal 2 karakter.',
            'harga.numeric'   => 'Harga harus berupa angka.',
            'harga.min'       => 'Harga tidak boleh negatif.',
            'stok.integer'    => 'Stok harus berupa bilangan bulat.',
            'stok.min'        => 'Stok tidak boleh negatif.',
            'rating.numeric'  => 'Rating harus berupa angka.',
            'rating.max'      => 'Rating maksimal 5.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $allowedFields = ['nama_produk', 'harga', 'stok', 'kategori', 'rating'];
        $hasField = false;
        foreach ($allowedFields as $field) {
            if ($request->has($field)) {
                $hasField = true;
                break;
            }
        }

        if (!$hasField) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Minimal satu field harus diisi (nama_produk, harga, stok, kategori, atau rating)',
            ], 422);
        }

        $oldProduct = $products[$index];
        $products[$index] = array_merge($oldProduct, [
            'nama_produk' => $request->has('nama_produk') ? $request->nama_produk        : $oldProduct['nama_produk'],
            'harga'       => $request->has('harga')       ? (float) $request->harga      : $oldProduct['harga'],
            'stok'        => $request->has('stok')        ? (int) $request->stok         : $oldProduct['stok'],
            'kategori'    => $request->has('kategori')    ? $request->kategori           : $oldProduct['kategori'],
            'rating'      => $request->has('rating')      ? (float) $request->rating     : $oldProduct['rating'],
            'updated_at'  => now()->toISOString(),
        ]);

        $this->writeData($products);

        return response()->json([
            'status'  => 'success',
            'message' => 'Produk berhasil diupdate (sebagian data)',
            'data'    => $products[$index],
        ], 200);
    }

    /**
 * @OA\Delete(
 *     path="/products/{id}",
 *     summary="Hapus produk",
 *     tags={"Products"},
 *     @OA\Parameter(
 *         name="id", in="path", required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Produk berhasil dihapus",
 *         @OA\JsonContent(
 *             @OA\Property(property="status", type="string", example="success"),
 *             @OA\Property(property="message", type="string", example="Produk dengan ID 1 berhasil dihapus"),
 *             @OA\Property(property="data", ref="#/components/schemas/Product")
 *         )
 *     ),
 *     @OA\Response(response=404, description="Produk tidak ditemukan")
 * )
 */

    // DELETE 
    public function destroy(int $id)
    {
        $products = $this->readData();

        $index = null;
        foreach ($products as $key => $product) {
            if ($product['id'] === $id) {
                $index = $key;
                break;
            }
        }

        if ($index === null) {
            return response()->json([
                'status'  => 'error',
                'message' => "Produk dengan ID {$id} tidak ditemukan",
            ], 404);
        }

        $deletedProduct = $products[$index];
        unset($products[$index]);
        $this->writeData($products);

        return response()->json([
            'status'  => 'success',
            'message' => "Produk dengan ID {$id} berhasil dihapus",
            'data'    => $deletedProduct,
        ], 200);
    }
}