<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingRate;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShippingRateController extends Controller
{
    public function index()
    {
        return view('admin.shipping.index', [
            'rates' => ShippingRate::orderBy('city')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'city' => ['required', 'string', 'max:100', 'unique:shipping_rates,city'],
            'cost' => ['required', 'integer', 'min:0', 'max:500000'],
        ], [
            'city.required' => 'Nama kota wajib diisi.',
            'city.unique' => 'Kota ini sudah ada.',
            'cost.required' => 'Tarif wajib diisi.',
            'cost.integer' => 'Tarif harus berupa angka.',
        ]);

        ShippingRate::create($data + ['is_active' => true]);

        return back()->with('success', 'Kota ditambahkan.');
    }

    public function update(Request $request, ShippingRate $rate)
    {
        $data = $request->validate([
            'city' => ['required', 'string', 'max:100', Rule::unique('shipping_rates', 'city')->ignore($rate->id)],
            'cost' => ['required', 'integer', 'min:0', 'max:500000'],
        ]);

        $rate->update($data + ['is_active' => $request->boolean('is_active')]);

        return back()->with('success', 'Tarif disimpan.');
    }

    public function destroy(ShippingRate $rate)
    {
        $rate->delete();

        return back()->with('success', 'Kota dihapus.');
    }
}