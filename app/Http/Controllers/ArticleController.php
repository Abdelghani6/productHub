<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use File;
class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::paginate(5);
        return view("article.index",compact("products"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        return view("article.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            "name" => "required|min:3|max:255",
            "image" => "required|image|mimes:png,jpg",
            "price" => "required|numeric",
            "description" => "required|max:500",
        ]);
        $fileName = time()."_".$request->image->getClientOriginalName();
        $filePath= $request->image->storeAs('uploads',$fileName);
        $product = new Product();
        $product->name = $request->name;
        $product->image = "/storage/".$filePath;
        $product->price = $request->price;
        $product->description = $request->description;
        $product->save();
        return redirect()->route('articles.index');
    }

    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
       
        $product = Product::findOrFail($id);
        return view("article.show",compact("product"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        $product = Product::findOrFail($id);
        return view("article.edit",compact("product"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "name" => "required|min:3|max:255",
            
            "price" => "required|numeric",
            "description" => "required|max:500",
        ]);
        $product = Product::findOrFail($id);
        if ($request->hasFile("image")) {
            $request->validate([
                "image" => "required|image|mimes:png,jpg",
        ]);
         $fileName = time()."_".$request->image->getClientOriginalName();
        $filePath= $request->image->storeAs('uploads',$fileName);
        File::delete(public_path($product->image));
        $product->image = "/storage/".$filePath;
        }
        $product->name = $request->name;
        $product->price = $request->price;
        $product->description = $request->description;
        $product->save();
        return redirect()->route('articles.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product= Product::findOrFail($id);
        // File::delete(public_path($product->image));
        $product->delete();
        return redirect()->back();
    }


    public function trushed() {
        $products=Product::onlyTrashed()->get();
        return view("article.trashed",compact('products'));
    }

    public function restore($id) {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();
        return redirect()->route("articles.index");
    }

    public function forceDelete($id) {
        $product=Product::onlyTrashed()->findOrFail($id);

        File::delete(public_path($product->image));
        $product->forceDelete();
        return redirect()->back();
    }
}
