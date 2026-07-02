<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer','product'])
                    ->orderBy('o_id','desc')
                    ->paginate(5);

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::all();

        return view('orders.create', compact('customers','products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'c_id' => 'required',
            'p_id' => 'required',
            'qty' => 'required|integer|min:1',
            'order_date' => 'required|date',
            'status' => 'required'
        ]);

        // Find selected product
        $product = Product::findOrFail($request->p_id);

        // Calculate total price
        $total = $product->price * $request->qty;
        Order::create([
            'c_id' => $request->c_id,
            'p_id' => $request->p_id,
            'qty' => $request->qty,
            'total_price' => $total,
            'order_date' => $request->order_date,
            'status' => $request->status
        ]);

        return redirect()->route('orders.index')
                         ->with('success','Order Created Successfully');
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $customers = Customer::all();
        $products = Product::all();

        return view('orders.edit',
            compact('order','customers','products'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'c_id' => 'required',
            'p_id' => 'required',
            'qty' => 'required|integer|min:1',
            'order_date' => 'required|date',
            'status' => 'required'
        ]);

        $order = Order::findOrFail($id);

        $product = Product::findOrFail($request->p_id);

        $total = $product->price * $request->qty;

        $order->update([
            'c_id' => $request->c_id,
            'p_id' => $request->p_id,
            'qty' => $request->qty,
            'total_price' => $total,
            'order_date' => $request->order_date,
            'status' => $request->status
        ]);

        return redirect()->route('orders.index')
                         ->with('success','Order Updated Successfully');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        $order->delete();

        return redirect()->route('orders.index')
                         ->with('success','Order Deleted Successfully');
    }
}