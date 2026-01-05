<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $products = Product::paginate(10);
            $meta = [
                'total' => $products->total(),
                'per_page' => $products->perPage(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'from' => $products->firstItem(),
                'to' => $products->lastItem(),
                'path' => $products->path(),
            ];

            return $this->successResponse(
                'Data Product',
                $products->items(),
                200,
                $meta
            );
        } catch (\Throwable $th) {
            Log::error($th);
            return $this->errorResponse('Terjadi kesalahan', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string',
                'price' => 'required|numeric'
            ]);
            $product = Product::create($validated);

            return $this->successResponse('Produk berhasil ditambahkan', $product, 201);
        } catch (ValidationException $e) {
            return $this->errorResponse($e->validator->errors()->first(), 422);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->errorResponse('Terjadi kesalahan', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $product = Product::findOrFail($id);
            return $this->successResponse('Data Produk', $product);
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Produk tidak ditemukan', 404);
        } catch (\Throwable $th) {
            Log::error($th);
            return $this->errorResponse('Terjadi kesalahan', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        try {
            $product = Product::findOrFail($id);
            $validated = $request->validate([
                'name' => 'required|string',
                'price' => 'required|numeric'
            ]);

            $product->update($validated);
            return $this->successResponse('Produk Berhasil di Update', null, 204);
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Produk tidak ditemukan', 404);
        } catch (ValidationException $e) {
            return $this->errorResponse($e->validator->errors()->first(), 422);
        } catch (\Throwable $th) {
            Log::error($th);
            return $this->errorResponse('Terjadi kesalahan', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->delete();
            return $this->successResponse('Produk berhasil dihapus', statusCode: 204);
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Produk tidak ditemukan', 404);
        } catch (\Throwable $th) {
            Log::error($th);
            return $this->errorResponse('Terjadi kesalahan', 500);
        }
    }
}