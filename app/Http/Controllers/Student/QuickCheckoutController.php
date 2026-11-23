<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\FoodItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuickCheckoutController extends Controller
{
    /**
     * Show UPI payment page for the selected dish.
     */
    public function show(Request $request, FoodItem $foodItem): View|RedirectResponse
    {
        $foodItem->load('category');

        if (! $foodItem->is_available || ! optional($foodItem->category)->is_active) {
            return redirect()
                ->route('student.home')
                ->with('error', 'यह डिश अभी उपलब्ध नहीं है।');
        }

        $qty = max(1, min(20, (int) $request->query('qty', 1)));
        $totalAmount = round((float) $foodItem->price * $qty, 2);

        return view('student.upi-checkout', compact('foodItem', 'qty', 'totalAmount'));
    }

    /**
     * Save UPI payment & confirm order in database.
     */
    public function confirm(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'food_item_id' => ['required', 'integer', 'exists:food_items,id'],
            'qty'          => ['required', 'integer', 'min:1', 'max:20'],
            'upi_id'       => ['required', 'string', 'max:100'],
        ], [
            'upi_id.required' => 'कृपया अपनी UPI ID डालें (जैसे demo@upi या student@oksbi)।',
        ]);

        $foodItem = FoodItem::with('category')->findOrFail($validated['food_item_id']);

        if (! $foodItem->is_available || ! optional($foodItem->category)->is_active) {
            return redirect()
                ->route('student.home')
                ->with('error', 'यह डिश अभी Out of Stock है।');
        }

        $qty = (int) $validated['qty'];
        $unitPrice = (float) $foodItem->price;
        $totalAmount = round($unitPrice * $qty, 2);
        $upiId = trim($validated['upi_id']);

        $order = DB::transaction(function () use ($foodItem, $qty, $unitPrice, $totalAmount) {
            $nextNumber = (Order::max('id') ?? 0) + 101;
            $tokenNumber = 'ORD-' . $nextNumber;

            $order = Order::create([
                'user_id'            => Auth::id(),
                'token_number'       => $tokenNumber,
                'total_amount'       => $totalAmount,
                'payment_method'     => 'UPI',
                'payment_status'     => 'paid',
                'payment_screenshot' => null,
                'order_status'       => 'pending',
            ]);

            OrderItem::create([
                'order_id'     => $order->id,
                'food_item_id' => $foodItem->id,
                'quantity'     => $qty,
                'price'        => $unitPrice,
            ]);

            return $order;
        });

        session()->put('student_canteen_last_upi', $upiId);

        return redirect()
            ->route('student.checkout.show', ['foodItem' => $foodItem->id, 'qty' => $qty])
            ->with('confirmed_order', [
                'token_number' => $order->token_number,
                'dish_name'    => $foodItem->name,
                'qty'          => $qty,
                'total_amount' => number_format($totalAmount, 0),
                'upi_id'       => $upiId,
                'status'       => $order->order_status,
            ])
            ->with('success', 'Order Confirmed! आपका ऑर्डर कन्फर्म हो गया है — Token: ' . $order->token_number);
    }
}