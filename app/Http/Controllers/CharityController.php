<?php

namespace App\Http\Controllers;

use App\Models\Charity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CharityController extends Controller
{
      // Get All Charities with optional filters
    public function index(Request $request)
    {
        $query = Charity::query();

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        if ($request->has('receiver_id')) {
            $query->where('receiver_id', $request->receiver_id);
        }
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date_distributed', [$request->start_date, $request->end_date]);
        }
        if ($request->has('date')) {
            $query->whereDate('date_distributed', $request->date);
        }
        if ($request->has('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        return $query->get();
    }
    // Create Charity
    public function store(Request $request)
    {
        
        $request->validate([
            'type' => 'required|in:cash_assist,food_distribution,goods,other',
            'date_distributed' => 'required|date',
            'amount' => 'nullable|numeric',
            'quantity' => 'nullable|numeric',
        ]);

        $charity = Charity::create([
            'type' => $request->type,
            'description' => $request->description,
            'date_distributed' => $request->date_distributed,
            'amount' => $request->amount,
            'quantity' => $request->quantity,
            'receiver_id' => $request->receiver_id,
            'created_by' => Auth::id(),
        ]);

        return response()->json(['message' => 'Charity added successfully', 'data' => $charity], 201);
    }


    // Get Single Charity
    public function show($id)
    {
        return Charity::findOrFail($id);
    }

    // Update Charity
    public function update(Request $request, $id)
    {
        $charity = Charity::findOrFail($id);
        $charity->update($request->all());

        return response()->json(['message' => 'Charity updated successfully', 'data' => $charity]);
    }

    // Delete Charity
    public function destroy($id)
    {
        Charity::destroy($id);
        return response()->json(['message' => 'Charity deleted successfully']);
    }


    // Each charity record should be linked to a specific receiver. 
    public function getCharitiesByReceiver($id)
{
    $charities = Charity::where('receiver_id', $id)->with('receiver')->get();

    return response()->json([
        'receiver_id' => $id,
        'total_charities' => $charities->count(),
        'charities' => $charities
    ]);
}

}

