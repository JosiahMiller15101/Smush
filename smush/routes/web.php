<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Models\WorkLog;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/payments', function (Request $request) {

    Payment::create([
        'user_id' => Auth::id(),
        'amount' => $request->amount,
        'date_paid' => $request->date_paid
    ]);

    return back();
});

Route::post('/logs', function (Request $request) {

    $request->validate([
        'date' => 'required|date'
    ]);

    WorkLog::create([
        'user_id' => Auth::id(),
        'client_name' => $request->client_name,
        'date' => $request->date,
        'daily_rate' => 150, 
        'amount_earned' => 150 
    ]);

    return back();
});

Route::delete('/logs/{id}', function ($id) {
    \App\Models\WorkLog::findOrFail($id)->delete();
    return back();
});

Route::put('/logs/{id}', function (Request $request, $id) {
    $log = \App\Models\WorkLog::findOrFail($id);

    $log->update([
        'client_name' => $request->client_name,
        'date' => $request->date
    ]);

    return back();
});

Route::get('/josiah', function () {
    $logs = WorkLog::where('user_id', Auth::id())->get();
    $payments = Payment::where('user_id', Auth::id())->get();

    $totalDays = $logs->count();
    $totalEarned = $logs->sum('amount_earned');
    $totalPaid = $payments->sum('amount');
    $remainingBalance = $totalEarned - $totalPaid;

    $logRecords = $logs->map(function ($log) {
        return [
            'type' => 'log',
            'date' => $log->date,
            'amount' => $log->amount_earned,
            'label' => 'Work Day'
        ];
    });

    $paymentRecords = $payments->map(function ($payment) {
        return [
            'type' => 'payment',
            'date' => $payment->date_paid,
            'amount' => $payment->amount,
            'label' => 'Payment'
        ];
    });

    $records = $logRecords
        ->concat($paymentRecords)
        ->sortBy('date')
        ->values(); // reindex (important)

    return view('josiah', compact(
        'totalDays',
        'totalEarned',
        'totalPaid',
        'remainingBalance',
        'records'
    ));

})->name('josiah');


Route::get('miriam', function () {
    
    $logs = WorkLog::where('client_name', 'John Miller')->get();
    $payments = Payment::where('user_id', Auth::id())->get();

    $totalDays = $logs->count();
    $totalEarned = $logs->sum('amount_earned');
    $totalPaid = $payments->sum('amount');
    $remainingBalance = $totalEarned - $totalPaid;

    return view('miriam', compact(
        'totalDays',
        'totalEarned',
        'totalPaid',
        'remainingBalance'
    ));

})->name('miriam');

require __DIR__.'/auth.php';
