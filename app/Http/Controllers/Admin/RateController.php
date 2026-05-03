<?php
// app/Http/Controllers/Admin/RateController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rate;
use Illuminate\Http\Request;

class RateController extends Controller
{
    public function index()
    {
        $rates = Rate::orderBy('origin_city')->orderBy('destination_city')->paginate(15);
        $cities = Rate::select('origin_city')->distinct()->pluck('origin_city');
        
        return view('admin.rates.index', compact('rates', 'cities'));
    }

    public function create()
    {
        $cities = Rate::select('origin_city')->distinct()->pluck('origin_city');
        
        return view('admin.rates.create', compact('cities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'origin_city' => 'required|string',
            'destination_city' => 'required|string|different:origin_city',
            'price_per_kg' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'service_type' => 'required|in:reguler,express,one_day,cargo',
        ]);
        
        Rate::create($request->all());
        
        return redirect()->route('admin.rates.index')->with('success', 'Tarif berhasil ditambahkan');
    }

    public function edit($id)
    {
        $rate = Rate::findOrFail($id);
        $cities = Rate::select('origin_city')->distinct()->pluck('origin_city');
        
        return view('admin.rates.edit', compact('rate', 'cities'));
    }

    public function update(Request $request, $id)
    {
        $rate = Rate::findOrFail($id);
        
        $request->validate([
            'origin_city' => 'required|string',
            'destination_city' => 'required|string',
            'price_per_kg' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'service_type' => 'required|in:reguler,express,one_day,cargo',
        ]);
        
        $rate->update($request->all());
        
        return redirect()->route('admin.rates.index')->with('success', 'Tarif berhasil diperbarui');
    }

    public function destroy($id)
    {
        $rate = Rate::findOrFail($id);
        $rate->delete();
        
        return redirect()->route('admin.rates.index')->with('success', 'Tarif berhasil dihapus');
    }
}