<?php

namespace App\Http\Controllers;

use App\Models\Receiver;
use Illuminate\Http\Request;

class ReceiverController extends Controller
{
    public function index() {
        return Receiver::all();
    }

    public function store(Request $request) {
        $request->validate(['full_name'=>'required']);
        return Receiver::create($request->all());
    }

    public function show($id) {
        return Receiver::with('charities')->findOrFail($id);
    }

    public function update(Request $request, $id) {
        $receiver = Receiver::findOrFail($id);
        $receiver->update($request->all());
        return $receiver;
    }

    public function destroy($id) {
        Receiver::destroy($id);
        return response()->json(['message'=>'Receiver deleted successfully']);
    }
}

