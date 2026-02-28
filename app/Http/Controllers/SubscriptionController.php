<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin,super_admin']);
    }

    public function index()
    {
        $subscriptions = Subscription::orderBy('sort_order')->orderBy('price')->get();
        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function create()
    {
        $providers = \App\Models\AiProvider::all();
        return view('admin.subscriptions.create', compact('providers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:100',
            'plan_type'     => 'required|in:free,own_key,system_ai,premium',
            'price'         => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'post_limit'    => 'nullable|integer|min:0',
            'story_limit'   => 'nullable|integer|min:0',
            'reel_limit'    => 'nullable|integer|min:0',
            'carousel_limit'=> 'nullable|integer|min:0',
        ]);

        $data = $request->only([
            'name', 'plan_type', 'price', 'billing_cycle', 'duration_days',
            'post_limit', 'story_limit', 'reel_limit', 'carousel_limit',
            'ai_generation_limit', 'ai_edit_limit', 'is_active',
        ]);
        $data['allowed_ai_providers'] = $request->allowed_ai_providers ?? [];
        $data['features']             = array_values(array_filter($request->features ?? []));
        $data['has_welcome_dm']       = $request->boolean('has_welcome_dm');

        Subscription::create($data);

        return redirect()->route('admin.subscriptions.index')->with('success', 'Paket oluşturuldu.');
    }

    public function edit(Subscription $subscription)
    {
        $providers = \App\Models\AiProvider::all();
        return view('admin.subscriptions.edit', compact('subscription', 'providers'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $request->validate([
            'name'          => 'required|string|max:100',
            'price'         => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
        ]);

        $data = $request->only([
            'name', 'plan_type', 'price', 'billing_cycle', 'duration_days',
            'post_limit', 'story_limit', 'reel_limit', 'carousel_limit',
            'ai_generation_limit', 'ai_edit_limit', 'is_active', 'sort_order',
        ]);
        $data['allowed_ai_providers'] = $request->allowed_ai_providers ?? [];
        $data['features']             = array_values(array_filter($request->features ?? []));
        $data['has_welcome_dm']       = $request->boolean('has_welcome_dm');

        $subscription->update($data);

        return redirect()->route('admin.subscriptions.index')->with('success', 'Paket güncellendi.');
    }

    public function destroy(Subscription $subscription)
    {
        if ($subscription->users()->count() > 0) {
            return back()->with('error', 'Bu pakete sahip kullanıcılar var, silemezsiniz.');
        }
        $subscription->delete();
        return redirect()->route('admin.subscriptions.index')->with('success', 'Paket silindi.');
    }
}
