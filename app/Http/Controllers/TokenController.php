<?php

namespace App\Http\Controllers;

use App\Models\Token;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class TokenController extends Controller
{
    // ✅ Token generate karna
    public function generateToken(Request $request)
    {
        $request->validate([
            'event_type' => 'required|string',
            'donation_type' => 'required|string',
            'event_date' => 'required|date',
            'event_name' => 'nullable|string',
            'receiver_name' => 'nullable|string',
            'assigned_to_receiver_id' => 'nullable|exists:receivers,receiver_id',
        ]);

        // Sequential token number
        $lastToken = Token::orderBy('id', 'desc')->first();
        $nextNumber = $lastToken ? str_pad($lastToken->id + 1, 3, '0', STR_PAD_LEFT) : '001';

        $token = Token::create([
            'token_number' => $nextNumber,
            'event_type' => $request->event_type,
            'event_name' => $request->event_name,
            'donation_type' => $request->donation_type,
            'event_date' => $request->event_date,
            'receiver_name' => $request->receiver_name,
            'assigned_to_receiver_id' => $request->assigned_to_receiver_id,
            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Token generated successfully!',
            'token' => $token,
        ]);
    }

    //    // ✅ Step 2: Token Print / PDF Generate
    // public function printToken($id)
    // {
    //     $token = Token::findOrFail($id); // Token fetch karo

    //     $organizationName = "Helping Hands Foundation"; // Static org name

    //     $pdf = Pdf::loadView('tokens.print', [
    //         'organizationName' => $organizationName,
    //         'token' => $token
    //     ]);

    //     return $pdf->download('token_'.$token->token_number.'.pdf');
    // }
// =============================================
      // ✅ Step 2: Token Print / PDF Generate - WITHOUT VIEW
    // public function printToken($id)
    // {
    //     $token = Token::findOrFail($id);
    //     $organizationName = "Helping Hands Foundation";

    //     // Direct HTML content banayein view ke bina
    //     $html = "
    //     <!DOCTYPE html>
    //     <html>
    //     <head>
    //         <title>Token #{$token->token_number}</title>
    //         <style>
    //             body { font-family: Arial, sans-serif; margin: 20px; }
    //             .token-card { border: 2px solid #333; padding: 20px; margin: 10px; }
    //             .header { text-align: center; margin-bottom: 20px; }
    //             .org-name { font-size: 24px; font-weight: bold; color: #2c3e50; }
    //             .token-no { font-size: 20px; color: #e74c3c; margin: 15px 0; }
    //             .details { font-size: 16px; margin: 8px 0; }
    //             .footer { margin-top: 20px; text-align: center; font-size: 12px; color: #7f8c8d; }
    //         </style>
    //     </head>
    //     <body>
    //         <div class='header'>
    //             <div class='org-name'>{$organizationName}</div>
    //             <div class='token-no'>TOKEN #{$token->token_number}</div>
    //         </div>
            
    //         <div class='token-card'>
    //             <div class='details'><strong>Event Type:</strong> {$token->event_type}</div>
    //             <div class='details'><strong>Donation Type:</strong> {$token->donation_type}</div>
    //             <div class='details'><strong>Event Name:</strong> " . ($token->event_name ?? 'N/A') . "</div>
    //             <div class='details'><strong>Receiver Name:</strong> " . ($token->receiver_name ?? 'N/A') . "</div>
    //             <div class='details'><strong>Event Date:</strong> " . date('d M, Y', strtotime($token->event_date)) . "</div>
    //             <div class='details'><strong>Generated On:</strong> " . date('d M, Y h:i A') . "</div>
    //         </div>
            
    //         <div class='footer'>
    //             This is an computer generated token. No signature required.
    //         </div>
    //     </body>
    //     </html>
    //     ";

    //     $pdf = Pdf::loadHTML($html);
    //     return $pdf->download('token_'.$token->token_number.'.pdf');
    // }
    // =====================================
    // ✅ Alternative: JSON mein token data return karein
public function printToken($id)
{
    $token = Token::findOrFail($id);
    
    return response()->json([
        'message' => 'Token ready for printing',
        'print_data' => [
            'organization_name' => "Helping Hands Foundation",
            'token_number' => $token->token_number,
            'event_type' => $token->event_type,
            'donation_type' => $token->donation_type,
            'event_name' => $token->event_name,
            'receiver_name' => $token->receiver_name,
            'event_date' => $token->event_date,
            'print_date' => now()->format('Y-m-d H:i:s')
        ]
    ]);
}

// =========================================
 // ✅ Token Assign to Receiver
    public function assignToken(Request $request, $id)
    {
        $request->validate([
            'assigned_to_receiver_id' => 'required|exists:receivers,receiver_id',
        ]);

        $token = Token::findOrFail($id);
        $token->assigned_to_receiver_id = $request->assigned_to_receiver_id;
        $token->status = 'assigned';
        $token->save();

        return response()->json([
            'message' => 'Token assigned successfully!',
            'token' => $token
        ]);
    }

    // ✅ Mark Token as Used (Distributed)
    public function markUsed($id)
    {
        $token = Token::findOrFail($id);

        // Check if already used
        if ($token->status === 'used') {
            return response()->json(['message' => 'Token already marked as used.'], 400);
        }

        $token->status = 'used';
        $token->save();

        return response()->json([
            'message' => 'Token marked as used successfully!',
            'token' => $token
        ]);
    }

}
