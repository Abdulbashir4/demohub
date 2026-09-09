<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        if ($request->session()->get('admin_authenticated') === true) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $adminEmail = env('ADMIN_EMAIL', 'admin@example.com');
        $adminHash = env('ADMIN_PASSWORD_HASH');

        // Prevent Laravel's BcryptHasher from throwing an exception
        // when an invalid/placeholder hash is present in .env.
        $hashInfo = $adminHash ? password_get_info($adminHash) : [];

        if (
            $credentials['email'] !== $adminEmail ||
            empty($adminHash) ||
            (($hashInfo['algo'] ?? 0) !== PASSWORD_BCRYPT) ||
            !Hash::check($credentials['password'], $adminHash)
        ) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Invalid admin credentials.');
        }

        $request->session()->regenerate();
        $request->session()->put('admin_authenticated', true);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_authenticated');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        return view('admin.dashboard', [
            'projects' => Project::count(),
            'orders' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'sales' => Order::where('status', 'completed')->sum('amount'),
        ]);
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,paid,completed,cancelled'],
        ]);

        $order->update(['status' => $data['status']]);

        return back()->with('success', 'Order status updated.');
    }
}
