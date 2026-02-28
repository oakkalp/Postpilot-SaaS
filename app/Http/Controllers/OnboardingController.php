<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('onboarding.index');
    }

    public function saveBizInfo(Request $request)
    {
        $request->validate([
            'business_name'        => 'nullable|string|max:100',
            'business_type'        => 'nullable|string|max:50',
            'business_description' => 'nullable|string|max:500',
            'target_audience'      => 'nullable|string|max:200',
            'city'                 => 'nullable|string|max:100',
        ]);

        Auth::user()->update($request->only([
            'business_name',
            'business_type',
            'business_description',
            'target_audience',
            'city',
        ]));

        return response()->json(['success' => true]);
    }

    public function complete()
    {
        Auth::user()->update(['onboarding_completed_at' => now()]);
        return response()->json(['success' => true]);
    }
}
