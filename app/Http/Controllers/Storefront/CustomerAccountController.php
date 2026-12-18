<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\ReturnRequest;
use App\Models\SystemNotification;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerAccountController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $orders = Order::where('user_id', $user->id)->orWhere('customer_email', $user->email)->latest()->limit(10)->get();
        $addresses = CustomerAddress::where('user_id', $user->id)->orderByDesc('is_default_shipping')->get();
        $wishlist = Wishlist::with('product.primaryCategory', 'product.variants')->where('user_id', $user->id)->latest()->get();

        return view('storefront.account.dashboard', [
            'user' => $user,
            'orders' => $orders,
            'addresses' => $addresses,
            'wishlist' => $wishlist,
        ]);
    }

    public function orderDetail(Request $request, string $orderNumber): View
    {
        $user = $request->user();
        $order = Order::with(['items', 'timelines' => fn ($q) => $q->where('is_customer_visible', true), 'returnRequests'])
            ->where('order_number', $orderNumber)
            ->where(fn ($q) => $q->where('user_id', $user->id)->orWhere('customer_email', $user->email))
            ->firstOrFail();

        return view('storefront.account.order-detail', ['order' => $order]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = ['name' => $data['name'], 'phone' => $data['phone'] ?? null];
        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }
        $user->update($payload);

        return back()->with('success', 'Profile preferences updated.');
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'line1' => ['required', 'string', 'max:255'],
            'line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country_code' => ['nullable', 'string', 'max:5'],
        ]);

        if ($request->boolean('is_default_shipping')) {
            CustomerAddress::where('user_id', $request->user()->id)->update(['is_default_shipping' => false]);
        }

        CustomerAddress::create([
            'user_id' => $request->user()->id,
            'label' => $data['label'] ?: 'Home',
            'recipient_name' => $data['recipient_name'],
            'phone' => $data['phone'],
            'line1' => $data['line1'],
            'line2' => $data['line2'] ?? null,
            'city' => $data['city'],
            'state' => $data['state'],
            'postal_code' => $data['postal_code'],
            'country_code' => $data['country_code'] ?? 'IN',
            'is_default_shipping' => $request->boolean('is_default_shipping'),
        ]);

        return back()->with('success', 'Address saved to your address book.');
    }

    public function destroyAddress(Request $request, CustomerAddress $address): RedirectResponse
    {
        abort_unless($address->user_id === $request->user()->id, 403);
        $address->delete();

        return back()->with('success', 'Address removed.');
    }

    public function requestReturn(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();
        abort_unless($order->user_id === $user->id || $order->customer_email === $user->email, 403);

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:180'],
            'customer_notes' => ['nullable', 'string', 'max:1000'],
            'resolution_type' => ['required', 'in:refund,replacement,store_credit'],
        ]);

        $oldStatus = $order->status;
        $ret = ReturnRequest::create([
            'return_number' => 'RET-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
            'order_id' => $order->id,
            'user_id' => $user->id,
            'status' => 'requested',
            'reason' => $data['reason'],
            'customer_explanation' => $data['customer_notes'] ?? null,
            'resolution_type' => $data['resolution_type'],
            'refund_amount' => $order->grand_total,
        ]);

        $order->update(['status' => 'return_requested']);
        $order->timelines()->create([
            'status_from' => $oldStatus,
            'status_to' => 'return_requested',
            'title' => 'Return Requested by Customer',
            'note' => $data['reason'],
            'is_customer_visible' => true,
        ]);

        SystemNotification::create([
            'audience' => 'admin',
            'event_type' => 'return_requested',
            'title' => "Return Requested: {$ret->return_number}",
            'message' => "Order {$order->order_number} requested {$data['resolution_type']} ({$data['reason']}).",
            'action_url' => '/admin/orders/'.$order->id,
            'created_at' => now(),
        ]);

        return back()->with('success', "Return request {$ret->return_number} submitted.");
    }

    public function trackOrder(Request $request): View
    {
        $order = null;
        if ($request->filled('order_number') && $request->filled('contact')) {
            $contact = trim((string) $request->query('contact'));
            $order = Order::with(['items', 'timelines' => fn ($q) => $q->where('is_customer_visible', true)])
                ->where('order_number', trim((string) $request->query('order_number')))
                ->where(fn ($q) => $q->where('customer_email', $contact)->orWhere('customer_phone', $contact))
                ->first();
        }

        return view('storefront.track-order', ['order' => $order]);
    }
}
