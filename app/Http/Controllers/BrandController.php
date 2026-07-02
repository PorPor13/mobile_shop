<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::orderBy('b_id', 'desc')->paginate(5);
        return view('brands.index', compact('brands'));
    }

    public function create()
    {
        return view('brands.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand_name' => 'required|max:50'
        ]);
        Brand::create([
            'brand_name' => $request->brand_name
        ]);
        return redirect()->route('brands.index')
                         ->with('success', 'Brand created successfully.');
    }

    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('brands.edit', compact('brand'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'brand_name' => 'required|max:50'
        ]);
        $brand = Brand::findOrFail($id);
        $brand->update([
            'brand_name' => $request->brand_name
        ]);
        return redirect()->route('brands.index')
                         ->with('success', 'Brand updated successfully.');
    }

    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();
        return redirect()->route('brands.index')
                         ->with('success', 'Brand deleted successfully.');
    }
}