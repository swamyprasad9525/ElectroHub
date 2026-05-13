<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::customers()->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->paginate(20)->withQueryString();
        
        // Manual count to avoid MongoDB driver compatibility issues
        $userIds = $users->pluck('_id')->toArray();
        $orderCounts = \App\Models\Order::whereIn('user_id', $userIds)
            ->get(['user_id'])
            ->groupBy('user_id')
            ->map->count();

        foreach ($users as $user) {
            $user->orders_count = $orderCounts[(string)$user->_id] ?? 0;
        }

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load('addresses');
        $orders = $user->orders()->with('items')->latest()->paginate(10);

        return view('admin.users.show', compact('user', 'orders'));
    }

    public function toggleBlock(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->back()->with('error', 'Cannot block an admin user.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'unblocked' : 'blocked';

        return redirect()->back()->with('success', "User has been {$status}.");
    }
}
