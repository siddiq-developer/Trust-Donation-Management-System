<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Charity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel; // For CSV Export

class ReportController extends Controller
{
    // ✅ Total Incoming Donations vs Outgoing Charity
    public function summary()
    {
        $totalIncoming = Donation::sum('amount');
        $totalOutgoing = Charity::sum('amount');

        return response()->json([
            'total_incoming_donations' => $totalIncoming,
            'total_outgoing_charity' => $totalOutgoing,
            'balance_remaining' => $totalIncoming - $totalOutgoing,
        ]);
    }

    // ✅ Summary by Type (food, cash, goods etc.)
    public function typeSummary()
    {
        $summary = Charity::select('type',
            DB::raw('SUM(amount) as total_amount'),
            DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('type')
            ->get();

        return response()->json($summary);
    }

    // ✅ Date Wise Report
    public function dateFilter(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $data = Charity::whereBetween('date_distributed', [$request->start_date, $request->end_date])->get();

        return response()->json($data);
    }

   // 4. Export CSV
    public function exportCSV()
    {
        $fileName = 'charity_report.csv';
        $data = Charity::all();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];

        $columns = ['charity_id', 'type', 'description', 'date_distributed', 'amount', 'quantity'];

        $callback = function() use ($data, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($data as $row) {
                fputcsv($file, [
                    $row->charity_id,
                    $row->type,
                    $row->description,
                    $row->date_distributed,
                    $row->amount,
                    $row->quantity,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

        // 5. Export PDF
    public function exportPDF()
    {
        $data = Charity::with('receiver')->get();
        $pdf = Pdf::loadView('reports.charity_pdf', compact('data'));

        return $pdf->download('charity_report.pdf');
    }

 

// public function exportPDF()
// {
//     $data = Charity::with('receiver')->get();

//     // Direct raw HTML inside controller (no Blade file needed)
//     $html = '
//         <h2 style="text-align:center;">Charity Report</h2>
//         <table width="100%" border="1" cellspacing="0" cellpadding="5">
//             <thead>
//                 <tr>
//                     <th>Type</th>
//                     <th>Description</th>
//                     <th>Date</th>
//                     <th>Amount</th>
//                     <th>Quantity</th>
//                     <th>Receiver</th>
//                 </tr>
//             </thead>
//             <tbody>';

//     foreach ($data as $charity) {
//         $html .= '
//             <tr>
//                 <td>' . $charity->type . '</td>
//                 <td>' . ($charity->description ?? 'N/A') . '</td>
//                 <td>' . $charity->date_distributed . '</td>
//                 <td>' . ($charity->amount ?? '0') . '</td>
//                 <td>' . ($charity->quantity ?? '0') . '</td>
//                 <td>' . ($charity->receiver->full_name ?? 'N/A') . '</td>
//             </tr>';
//     }

//     $html .= '
//             </tbody>
//         </table>';

//     $pdf = Pdf::loadHTML($html);
//     return $pdf->download('charity_report.pdf');
// }

}
