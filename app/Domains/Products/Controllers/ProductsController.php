<?php

namespace App\Domains\Products\Controllers;

use App\Domains\Products\Actions\CreateProductAction;
use App\Domains\Products\Actions\UpdateProductAction;
use App\Domains\Products\Models\Product;
use App\Domains\Products\Requests\NewProductRequest;
use App\Domains\Products\Requests\UpdateProductRequest;
use App\Domains\Products\Resources\ProductResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index()
    {
        $products = ProductResource::collection(Product::with('category')->orderBy('created_at', 'desc')->paginate(20));
        return response()->json($products);
    }

    public function show(Product $product)
    {
        return response()->json(new ProductResource($product->load('category')));
    }


    public function create(NewProductRequest $request, CreateProductAction $action)
    {
        try {
            $product = $action->execute($request->validated());
            return response()->json(['success' => true, 'message' => 'Product created', 'data' => new ProductResource($product)], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Failed to create product', 'message' => $e->getMessage()], 500);
        }
    }

    public function update(UpdateProductRequest $request, UpdateProductAction $action, Product $product)
    {
        try {
            $product = $action->execute($product, $request->validated());
            return response()->json(['success' => true, 'message' => 'Product updated', 'data' => new ProductResource($product)]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Failed to update product', 'message' => $e->getMessage()], 500);
        }
    }

    public function delete(Product $product)
    {
        try {
            $product->delete();
            return response()->json(['success' => true, 'message' => 'Product deleted']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Failed to delete product', 'message' => $e->getMessage()], 500);
        }
    }
}