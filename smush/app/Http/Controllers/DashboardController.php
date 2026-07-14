<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WorkLog;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index(Request $request) {
        $user = Auth::user();

        // ✅ FILTER VALUE (from dropdown)
        $filterUserId = $request->input('user_id');

        // ✅ BASE QUERY (ALL USERS)
        $query = WorkLog::with('user');

        // ✅ APPLY FILTER IF SELECTED
        if ($filterUserId) {
            $query->where('user_id', $filterUserId);
        }

        $logs = $query->orderBy('date', 'desc')->get();

        // ✅ KEEP THESE FOR "MY RECORDS" ONLY
        $myLogs = WorkLog::where('user_id', $user->id)->get();

        $totalDays = $myLogs->count();
        $recentDays = $myLogs->where('date', '>=', now()->subDays(14))->count();
        $amountOwed = $recentDays * 150;
        $totalEarned = $myLogs->sum('amount_earned');
        $totalPaid = Payment::where('user_id', $user->id)->sum('amount');
        $remainingBalance = $totalEarned - $totalPaid;

        // ✅ GET ALL USERS FOR DROPDOWN
        $users = \App\Models\User::all();

        return view('dashboard', compact(
            'logs',
            'users',
            'filterUserId',
            'totalDays',
            'recentDays',
            'amountOwed',
            'totalEarned',
            'totalPaid',
            'remainingBalance'
        ));
    }
}
