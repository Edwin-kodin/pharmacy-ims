<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use Illuminate\Http\Request;

class DrugController extends Controller
{
    public function storeDrug(Request $request)
    {
        $data = $request->validate([
            'drug_name' => 'required',
            'category' => 'required',
            'supplier' => 'required',
            'batch_no' => 'required',
            'manufacturing_date' => 'required|date',
            'expiry_date' => 'required|date',
            'cost_price' => 'required',
            'selling_price' => 'required',
            'stock_quantity' => 'required',
        ]);
        Drug::create($data);
        return redirect('/inventory')->with('success', 'drug created successfully');
    }
    public function getDrugView()
    {
        $durgs = Drug::all();
        return view('layouts.inventory', ['drugs' => $durgs]);
    }

    public function destroycontent($id)
    {


        $user = Drug::findOrFail($id);
        $user->delete();

        return redirect()->route('public.inventory')->with('success', 'drug deleted successfully!');
    }
}
