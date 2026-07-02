<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('c_id','desc')->paginate(5);//1 2 3 4 Next

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|max:100',
            'phone' => 'required|max:20',
            'email' => 'required|email|max:100'
        ]);

        Customer::create([
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'email' => $request->email
        ]);

        return redirect()->route('customers.index')
                         ->with('success','Customer Created Successfully');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'full_name' => 'required|max:100',
            'phone' => 'required|max:20',
            'email' => 'required|email|max:100'
        ]);

        $customer = Customer::findOrFail($id);

        $customer->update([
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'email' => $request->email
        ]);

        return redirect()->route('customers.index')
                         ->with('success','Customer Updated Successfully');
    }

    public function destroy($id)
{
    $customer = Customer::findOrFail($id);

    if ($customer->orders()->count() > 0) {
        return redirect()->route('customers.index')
                         ->with('error', 'Cannot delete this customer because it has orders.');
    }

    $customer->delete();

    return redirect()->route('customers.index')
                     ->with('success','Customer Deleted Successfully');
}
}