<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::all();
        return view("product.index", [
            "products" => $products,
        ]);
    }
    //
    public function checkout()
    {
        dd("Worked");
    }
    public function create()
    {
        return view("product/create");
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            "name" => ["required"],
            "price" => ["required", "integer"],
            "image" => ["required"],
        ]);

        if ($request->hasFile("image")) {
            $path = $request->file("image")->store("products", "public");
            $validatedData['image'] = $path;
        }

        Product::create($validatedData);
        $name = $validatedData['name'];

        return redirect("/")->with("success", "The Product : $name has created");
    }
    // TODO  Edit
    public function edit(Product $product)
    {
        return view("product.update", [
            "product" => $product,
        ]);
    }
    public function update(Request $request, Product $product)
    {
        // dd($request , $product); 
        $validateUpdate = $request->validate([
            "name" => "required",
            "price" => ["required"],
            "image" => ['nullable'],
        ]);

        // dd($product->name);
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk("public")->deleteDirectory(dirname($product->image));
            }
            $validateUpdate['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validateUpdate);

        return redirect('/');
    }
    public function destroy(Product $product)
    {

        $product->delete();
        if ($product->image) {
            Storage::disk("public")->deleteDirectory(dirname($product->image));
        }
        return redirect("/")->with("deleted", "deleted Succefully");
    }
}
