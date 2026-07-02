<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('brand')
                    ->orderBy('p_id','desc')
                    ->paginate(5);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $brands = Brand::all();
        return view('products.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|max:50',
            'price' => 'required|numeric',
            'qty' => 'required|integer',
            'b_id' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('product_images'), $imageName);
        }

        Product::create([
            'product_name' => $request->product_name,
            'price' => $request->price,
            'qty' => $request->qty,
            'image' => $imageName,
            'b_id' => $request->b_id
        ]);

        return redirect()->route('products.index')
                         ->with('success', 'Product Created Successfully');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $brands = Brand::all();

        return view('products.edit', compact('product','brands'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'product_name'=>'required|max:50',
            'price'=>'required|numeric',
            'qty'=>'required|integer',
            'b_id'=>'required',
            'image'=>'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $product = Product::findOrFail($id);
        $imageName = $product->image;

        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path('product_images/'.$product->image))) {
                unlink(public_path('product_images/'.$product->image));
            }

            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('product_images'), $imageName);
        }

        $product->update([
            'product_name'=>$request->product_name,
            'price'=>$request->price,
            'qty'=>$request->qty,
            'image'=>$imageName,
            'b_id'=>$request->b_id
        ]);

        return redirect()->route('products.index')
                         ->with('success','Product Updated Successfully');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && file_exists(public_path('product_images/'.$product->image))) {
            unlink(public_path('product_images/'.$product->image));
        }

        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Product Deleted Successfully');
    }
}