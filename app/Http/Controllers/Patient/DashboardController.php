<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $patient = $user->patient;
        
        if (!$patient) {
            return redirect()->route('profile.edit')->with('error', 'Please complete your patient profile.');
        }

        // Get patient statistics
        $stats = [
            'active_subscriptions' => $patient->activeSubscriptions()->count(),
            'total_payments' => $patient->payments()->count(),
            'total_spent' => $patient->payments()->sum('amount'),
            'days_until_surgery' => $patient->daysUntilSurgery(),
        ];

        // Get active subscriptions
        $active_subscriptions = $patient->activeSubscriptions()
            ->with('product')
            ->get();

        // Get recent payments
        $recent_payments = $patient->payments()
            ->latest()
            ->take(5)
            ->get();

        // Get notifications
        $notifications = $user->notifications()
            ->latest()
            ->take(10)
            ->get();

        $unread_count = $user->unreadNotificationsCount();

        return view('patient.dashboard', compact('stats', 'active_subscriptions', 'recent_payments', 'patient', 'notifications', 'unread_count'));
    }
}