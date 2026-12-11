<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\MenuItem;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    private function table(string $token): RestaurantTable
    {
        return RestaurantTable::where('token', $token)->firstOrFail();
    }

    // STEP 1: QR scan -> menu page (table number upar dikhega)
    public function menu(string $token)
    {
        $table = $this->table($token);
        $items = MenuItem::orderBy('category')->orderBy('name')->get()->groupBy('category');
        $order = $table->currentOrder();

        return view('customer.menu', compact('table', 'items', 'order'));
    }

    // STEP 2: Order bhejna (pehli baar ya dobara "aur order" - dono yahi)
    public function placeOrder(Request $request, string $token)
    {
        $table = $this->table($token);

        $data = $request->validate([
            'qty' => 'required|array',
            'qty.*' => 'nullable|integer|min:0|max:20',
        ]);

        $selected = collect($data['qty'])->filter(fn ($q) => (int) $q > 0);

        if ($selected->isEmpty()) {
            return back()->withErrors(['qty' => 'Kam se kam ek item chuniye.']);
        }

        $menu = MenuItem::whereIn('id', $selected->keys())->get();

        // Agar koi item khatam ho gaya ho to order na jaye
        $soldOut = $menu->where('is_available', false)->pluck('name');
        if ($soldOut->isNotEmpty()) {
            return back()->withInput()->withErrors([
                'qty' => 'Ye item khatam ho gaya hai: ' . $soldOut->join(', ') . '. Kripya doosra item chuniye.',
            ]);
        }

        DB::transaction(function () use ($table, $menu, $selected) {
            // Same table ka open order hai to usi me add hoga, warna naya bill banega
            $order = $table->currentOrder() ?? $table->orders()->create(['status' => 'open']);

            if ($order->status !== 'open') {
                $order->update(['status' => 'open']); // payment request ke baad aur order kiya
            }

            foreach ($menu as $m) {
                $order->items()->create([
                    'menu_item_id' => $m->id,
                    'name' => $m->name,
                    'price' => $m->price,
                    'quantity' => (int) $selected[$m->id],
                ]);
            }
        });

        return redirect()->route('customer.status', $token)->with('ok', 'Aapka order bhej diya gaya hai!');
    }

    // STEP 3: Order status + feedback + payment button ek hi page par
    public function status(string $token)
    {
        $table = $this->table($token);
        $order = $table->orders()->with('items')->latest('id')->first();

        return view('customer.status', compact('table', 'order'));
    }

    // STEP 4: Feedback
    public function feedback(Request $request, string $token)
    {
        $table = $this->table($token);

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $last = $table->orders()->latest('id')->first();

        Feedback::create([
            'restaurant_table_id' => $table->id,
            'order_id' => $last?->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        return back()->with('ok', 'Feedback ke liye dhanyavaad!');
    }

    // STEP 5: Jaane se pehle bill + payment
    public function pay(string $token)
    {
        $table = $this->table($token);
        $order = $table->currentOrder();

        if (! $order || $order->items()->count() === 0) {
            return redirect()->route('customer.menu', $token);
        }

        $order->load('items');

        return view('customer.pay', compact('table', 'order'));
    }

    public function processPayment(Request $request, string $token)
    {
        $table = $this->table($token);
        $order = $table->currentOrder();

        if (! $order) {
            return redirect()->route('customer.menu', $token);
        }

        $data = $request->validate(['method' => 'required|in:cash,online']);

        if ($data['method'] === 'cash') {
            // Waiter table par aakar cash lega aur admin panel me "Paid" karega
            $order->update(['status' => 'payment_requested', 'payment_method' => 'cash']);
            $msg = 'Payment request bhej di gayi. Staff aapke table par aa raha hai.';
        } else {
            // DEMO: yahan asli payment gateway (Razorpay etc.) lagana hai - README dekhein
            $order->update(['status' => 'paid', 'payment_method' => 'online', 'paid_at' => now()]);
            $msg = 'Payment ho gayi. Dhanyavaad, phir aaiyega!';
        }

        return redirect()->route('customer.status', $token)->with('ok', $msg);
    }
}
