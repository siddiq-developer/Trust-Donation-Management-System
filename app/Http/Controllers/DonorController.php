<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    public function index() {
        return Donor::all();
    }

    public function store(Request $request) {
        $request->validate(['full_name'=>'required']);
        return Donor::create($request->all());
    }

    public function show($id) {
        return Donor::with('donations')->findOrFail($id);
    }

    public function update(Request $request, $id) {
        $donor = Donor::findOrFail($id);
        $donor->update($request->all());
        return $donor;
    }

    public function destroy($id) {
        Donor::destroy($id);
        return response()->json(['message'=>'Donor deleted successfully']);
    }
}
