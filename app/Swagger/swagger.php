<?php

/**
 * @OA\Info(
 *     title="Product API Documentation",
 *     version="1.0.0",
 *     description="API untuk mengelola data produk menggunakan mock JSON storage",
 *     @OA\Contact(
 *         email="sefinaayudia@student.ub.ac.id"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="http://localhost:8000/api",
 *     description="Local Development Server"
 * )
 * 
 * @OA\Server(
 *     url="https://your-production.com/api",
 *     description="Production Server"
 * )
 * 
 * @OA\Components(
 *     @OA\Schema(
 *         schema="Product",
 *         type="object",
 *         required={"id", "nama_produk", "harga", "stok", "kategori", "rating"},
 *         @OA\Property(property="id", type="integer", example=1),
 *         @OA\Property(property="nama_produk", type="string", example="Keripik Pisang Coklat"),
 *         @OA\Property(property="harga", type="number", format="float", example=18000),
 *         @OA\Property(property="stok", type="integer", example=40),
 *         @OA\Property(property="kategori", type="string", example="Keripik"),
 *         @OA\Property(property="rating", type="number", format="float", example=4.5),
 *         @OA\Property(property="created_at", type="string", format="date-time"),
 *         @OA\Property(property="updated_at", type="string", format="date-time")
 *     ),
 *     @OA\Schema(
 *         schema="ProductRequest",
 *         type="object",
 *         required={"nama_produk", "harga", "stok", "kategori", "rating"},
 *         @OA\Property(property="nama_produk", type="string", maxLength=255, example="Keripik Singkong"),
 *         @OA\Property(property="harga", type="number", minimum=0, example=12000),
 *         @OA\Property(property="stok", type="integer", minimum=0, example=50),
 *         @OA\Property(property="kategori", type="string", maxLength=100, example="Keripik"),
 *         @OA\Property(property="rating", type="number", minimum=0, maximum=5, example=4.2)
 *     )
 * )
 * 
 * @OA\PathItem(path="/api")
 */