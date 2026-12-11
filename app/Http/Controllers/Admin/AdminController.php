<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // ---- Login ----
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate(['password' => 'required']);

        if (hash_equals((string) config('restaurant.admin_password'), (string) $request->password)) {
            $request->session()->put('is_admin', true);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['password' => 'Galat password.']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('is_admin');
        return redirect()->route('admin.login');
    }

    // ---- Live orders ----
    public function dashboard()
    {
        $orders = Order::with(['table', 'items'])
            ->where('status', '!=', 'paid')
            ->has('items')
            ->orderBy('id')
            ->get();

        return view('admin.dashboard', compact('orders'));
    }

    public function updateItem(Request $request, OrderItem $item)
    {
        $data = $request->validate(['status' => 'required|in:pending,preparing,served,cancelled']);
        $item->update($data);
        return back();
    }

    public function markPaid(Order $order)
    {
        $order->update([
            'status' => 'paid',
            'payment_method' => $order->payment_method ?? 'cash',
            'paid_at' => now(),
        ]);
        return back()->with('ok', 'Table ' . $order->table->number . ' ka bill paid mark ho gaya.');
    }

    // ---- Menu ----
    public function menu()
    {
        $items = MenuItem::orderBy('category')->orderBy('name')->get();
        return view('admin.menu', compact('items'));
    }

    public function menuStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
        ]);
        MenuItem::create($data + ['is_available' => true]);
        return back()->with('ok', 'Item add ho gaya.');
    }

    public function menuToggle(MenuItem $item)
    {
        $item->update(['is_available' => ! $item->is_available]);
        return back();
    }

    public function menuDestroy(MenuItem $item)
    {
        $item->delete();
        return back()->with('ok', 'Item delete ho gaya.');
    }

    // ---- Tables ----
    public function tables()
    {
        $tables = RestaurantTable::orderBy('id')->get();
        return view('admin.tables', compact('tables'));
    }

    public function tablesStore(Request $request)
    {
        $data = $request->validate(['number' => 'required|string|max:20|unique:restaurant_tables,number']);
        RestaurantTable::create(['number' => $data['number'], 'token' => Str::random(12)]);
        return back()->with('ok', 'Table add ho gaya.');
    }

    public function tablesDestroy(RestaurantTable $table)
    {
        $table->delete();
        return back()->with('ok', 'Table delete ho gaya.');
    }

    // ---- Feedback ----
    public function feedback()
    {
        $feedbacks = Feedback::with('table')->latest()->get();
        return view('admin.feedback', compact('feedbacks'));
    }
}
