<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerGroup;
use App\Models\Order;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('customerGroup')
            ->where('is_admin', false)
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = $request->string('q');
                $q->where(fn ($sq) => $sq->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")->orWhere('phone', 'like', "%{$s}%"));
            })
            ->when($request->filled('group_id'), fn ($q) => $q->where('customer_group_id', $request->integer('group_id')))
            ->latest();

        return view('admin.customers.index', [
            'customers' => $query->paginate(20)->withQueryString(),
            'groups' => CustomerGroup::orderBy('name')->get(),
        ]);
    }

    public function show(User $customer): View
    {
        $customer->load(['addresses', 'customerGroup', 'wishlists.product']);
        $orders = Order::where('user_id', $customer->id)->orWhere('customer_email', $customer->email)->latest()->get();

        return view('admin.customers.show', [
            'customer' => $customer,
            'orders' => $orders,
            'groups' => CustomerGroup::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'customer_group_id' => ['nullable', 'exists:customer_groups,id'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $customer = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'customer_group_id' => $data['customer_group_id'] ?? null,
            'password' => Hash::make($data['password']),
            'is_admin' => false,
            'status' => 'active',
        ]);

        AuditLogService::log('customer.created', 'customers', "Created customer {$customer->email}", $customer);

        return back()->with('success', "Customer '{$customer->name}' created.");
    }

    public function update(Request $request, User $customer): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:active,blocked'],
            'customer_group_id' => ['nullable', 'exists:customer_groups,id'],
            'tags_csv' => ['nullable', 'string'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $tags = array_values(array_filter(array_map('trim', explode(',', (string) ($data['tags_csv'] ?? '')))));

        $customer->update([
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'status' => $data['status'],
            'customer_group_id' => $data['customer_group_id'] ?? null,
            'tags' => $tags,
            'admin_notes' => $data['admin_notes'] ?? null,
        ]);

        AuditLogService::log('customer.updated', 'customers', "Updated customer {$customer->email}", $customer);

        return back()->with('success', 'Customer profile & CRM notes updated.');
    }

    public function exportCsv(): StreamedResponse
    {
        $customers = User::with('customerGroup')->where('is_admin', false)->orderBy('id')->get();

        return response()->streamDownload(function () use ($customers) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Email', 'Phone', 'Group', 'Status', 'Tags', 'Joined']);
            foreach ($customers as $c) {
                fputcsv($out, [
                    $c->id,
                    $c->name,
                    $c->email,
                    $c->phone,
                    $c->customerGroup?->name,
                    $c->status,
                    implode('|', $c->tags ?? []),
                    $c->created_at?->toDateString(),
                ]);
            }
            fclose($out);
        }, 'customers-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }
}
