<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use App\Models\AiProvider;
use App\Models\AiApiKey;
use App\Models\Subscription;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin,super_admin']);
    }

    public function index()
    {
        $totalUsers = User::count();
        $totalPosts = Post::count();
        $totalSubscriptions = Subscription::count();
        $revenue = User::whereNotNull('subscription_id')->count() * 100; // Mock calculation
        $recentUsers = User::with('subscription')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalUsers', 'totalPosts', 'totalSubscriptions', 'revenue', 'recentUsers'));
    }

    public function users()
    {
        $users = User::with('subscription')->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function settings()
    {
        $providers = AiProvider::where('category', 'visual')
            ->with('apiKeys')
            ->orderBy('priority', 'asc')
            ->get();
        return view('admin.settings.index', compact('providers'));
    }

    public function storeApiKey(Request $request)
    {
        $request->validate([
            'ai_provider_id' => 'required|exists:ai_providers,id',
            'api_key' => 'required|string|max:255',
        ]);

        $key = AiApiKey::create([
            'ai_provider_id' => $request->ai_provider_id,
            'api_key' => $request->api_key,
            'is_active' => true
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'API Key added successfully.', 'key' => $key]);
        }

        return back()->with('success', 'API Key added successfully.');
    }

    public function toggleApiKey(Request $request, AiApiKey $key)
    {
        $key->update(['is_active' => !$key->is_active]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'API Key status updated.', 'is_active' => $key->is_active]);
        }
        
        return back()->with('success', 'API Key status updated.');
    }
    
    public function deleteApiKey(Request $request, AiApiKey $key)
    {
        $key->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'API Key deleted.']);
        }

        return back()->with('success', 'API Key deleted.');
    }

    public function toggleProvider(Request $request, AiProvider $provider)
    {
        $currentStatus = (bool) $provider->status;
        $newStatus = !$currentStatus;
        
        $provider->status = $newStatus;
        $provider->save();
        
        // Log for debugging
        \Illuminate\Support\Facades\Log::info("Provider {$provider->id} ({$provider->name}) toggled. Old: " . ($currentStatus ? 'true' : 'false') . ", New: " . ($newStatus ? 'true' : 'false'));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true, 
                'message' => 'Provider status updated.', 
                'is_active' => $newStatus,
                'provider_id' => $provider->id
            ]);
        }
        
        return back()->with('success', 'Provider status updated.');
    }

    public function updateProvider(Request $request, AiProvider $provider)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'priority' => 'required|integer|min:1',
        ]);

        $provider->update([
            'name'     => $request->name,
            'priority' => $request->priority,
        ]);

        return back()->with('success', 'Provider updated successfully.');
    }

    public function restoreDefaults()
    {
        \Illuminate\Support\Facades\Artisan::call('db:seed', [
            '--class' => 'AiProvidersSeeder',
            '--force' => true
        ]);

        return back()->with('success', 'AI servisleri varsayılan listeye başarıyla geri döndürüldü.');
    }

    public function updateOrder(Request $request)
    {
        $order = $request->input('order'); // Array of IDs in new order
        
        if (!is_array($order)) {
            return response()->json(['success' => false, 'message' => 'Invalid order data.'], 400);
        }

        foreach ($order as $index => $id) {
            AiProvider::where('id', $id)->update(['priority' => $index + 1]);
        }

        return response()->json(['success' => true, 'message' => 'Servis sıralaması güncellendi.']);
    }
}
