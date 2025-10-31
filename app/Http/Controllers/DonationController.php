<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    // Get Donations with Filters
public function index(Request $request)
{
    $query = Donation::query();

    // Filter by donation type
    if ($request->has('type')) {
        $query->where('type', $request->type);
    }

    // Filter by donor
    if ($request->has('donor_id')) {
        $query->where('donor_id', $request->donor_id);
    }

    // Filter by date range
    if ($request->has('start_date') && $request->has('end_date')) {
        $query->whereBetween('date_received', [$request->start_date, $request->end_date]);
    }

    // Filter by single date
    if ($request->has('date')) {
        $query->whereDate('date_received', $request->date);
    }

    // Search by description keyword
    if ($request->has('search')) {
        $query->where('description', 'like', '%' . $request->search . '%');
    }

    return $query->get();
}

    // Add Donation (Create)
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:cash,goods,food,other',
            'date_received' => 'required|date',
            'amount' => 'nullable|numeric',
            'quantity' => 'nullable|numeric',
        ]);

        $donation = Donation::create([
            'type' => $request->type,
            'description' => $request->description,
            'date_received' => $request->date_received,
            'amount' => $request->amount,
            'quantity' => $request->quantity,
            'donor_id' => $request->donor_id,
            'created_by' => Auth::id(),
        ]);

        return response()->json(['message' => 'Donation added successfully', 'data' => $donation], 201);
    }

   
    // Get Single Donation
    public function show($id)
    {
        return Donation::findOrFail($id);
    }

    // Update Donation
    public function update(Request $request, $id)
    {
        $donation = Donation::findOrFail($id);
        $donation->update($request->all());

        return response()->json(['message' => 'Donation updated successfully', 'data' => $donation]);
    }

    // Delete Donation
    public function destroy($id)
    {
        Donation::destroy($id);
        return response()->json(['message' => 'Donation deleted successfully']);
    }

     // Each donation record should be linked to a specific donor
    public function getDonationsByDonor($id)
{
    $donations = Donation::where('donor_id', $id)->with('donor')->get();

    return response()->json([
        'donor_id' => $id,
        'total_donations' => $donations->count(),
        'donations' => $donations
    ]);
}

}

