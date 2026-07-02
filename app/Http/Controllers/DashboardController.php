<?php
namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBrands = Brand::count();
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $totalOrders = Order::count();

        return view('dashboard', compact(
            'totalBrands',
            'totalProducts',
            'totalCustomers',
            'totalOrders'
        ));
    }
}