<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function addproduct(Request $request)
    {
        $product = Product::create([
            'pname' => $request->pname,
            'pcat' => $request->pcat,
            'pdesc' => $request->pdesc,
            'pcolor' => $request->pcolor,
            'pprice' => $request->pprice,
            'psale' => $request->psale,
        ]);
        if ($request->hasFile('images')) {
            $images = $request->file('images');

            if (!is_array($images)) {
                $images = [$images];
            }


            foreach ($images as $image) {
                $path = $image->store('products', 'public');
                $product->images()->create(['img' => $path]);
            }
        }
        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product->load('images'),
        ]);
    }
    public function showproducts()
    {
        $products = Product::with('images')->get()->map(function ($product) {
            $product->images->map(function ($img) {
                $img->url = asset('storage/' . $img->img);
                return $img;
            });
            return $product;
        });

        return response()->json(['products' => $products]);
    }
    public function showproduct($id)
    {
        $product = Product::with('images')->find($id);
        if (! $product) {
            return response()->json(['msg' => 'product not found']);
        }
        return response()->json(['product' => $product]);
    }
    public function deleteproduct($id)
    {
        $product = Product::where('id', $id)->delete();
        return response()->json(['msg' => 'product deleted successfully']);
    }
    public function updateproduct(Request $request, $id)
    {
        $product = Product::with('images')->find($id);
        if (!$product) {
            return response()->json(['msg' => "this product nor found"]);
        }
        $product->update([
            'pname'  => $request->pname,
            'pcat'   => $request->pcat,
            'pcolor' => $request->pcolor,
            'pprice' => $request->pprice,
            'psale'  => $request->psale,
            'pdesc'  => $request->pdesc,
        ]);
        return response()->json(['msg' => "product updated successfully"]);
    }
}
