<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function razorpay(Request $request)
    {
        if (!session('user_logged_in')) {
            return redirect()->route('login');
        }

        $booking = session('pending_booking');
        if (!$booking) {
            return redirect()->route('home');
        }

        return view('payments.razorpay', compact('booking'));
    }

    public function stripe(Request $request)
    {
        if (!session('user_logged_in')) {
            return redirect()->route('login');
        }

        $booking = session('pending_booking');
        if (!$booking) {
            return redirect()->route('home');
        }

        return view('payments.stripe', compact('booking'));
    }

    public function success()
    {
        session()->forget('pending_booking');
        return view('payments.success');
    }

    public function cancel()
    {
        session()->forget('pending_booking');
        return view('payments.cancel');
    }
}