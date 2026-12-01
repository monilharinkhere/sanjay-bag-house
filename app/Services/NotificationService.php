<?php

namespace App\Services;

use App\Models\EmailTemplate;
use App\Models\Order;
use App\Models\SystemNotification;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function __construct(private readonly SettingsService $settings) {}

    public function notifyOrderEvent(string $eventKey, Order $order, string $adminTitle, string $adminMessage, string $severity = 'info'): void
    {
        // 1. Admin In-App Notification
        SystemNotification::create([
            'audience' => 'admin',
            'event_type' => $eventKey,
            'title' => $adminTitle,
            'message' => $adminMessage,
            'action_url' => '/admin/orders/'.$order->id,
            'severity' => $severity,
            'created_at' => now(),
        ]);

        // 2. Customer In-App Notification (if registered user)
        if ($order->user_id) {
            SystemNotification::create([
                'user_id' => $order->user_id,
                'audience' => 'customer',
                'event_type' => $eventKey,
                'title' => $adminTitle,
                'message' => $adminMessage,
                'action_url' => '/account/orders/'.$order->order_number,
                'severity' => $severity,
                'created_at' => now(),
            ]);
        }

        // 3. Customizable Email Template Dispatch (if enabled & SMTP configured)
        $tpl = EmailTemplate::where('event_key', $eventKey)->where('is_enabled', true)->first();
        if (! $tpl || ! $tpl->send_email || ! $this->settings->get('smtp_enabled', false)) {
            return;
        }

        $vars = [
            '{{store_name}}' => (string) $this->settings->get('store_name', 'Storefront'),
            '{{order_number}}' => $order->order_number,
            '{{customer_name}}' => $order->customer_name,
            '{{order_total}}' => $this->settings->formatMoney((float) $order->grand_total),
            '{{order_status}}' => Order::STATUSES[$order->status] ?? ucfirst($order->status),
            '{{tracking_number}}' => (string) ($order->tracking_number ?? ''),
        ];

        $subject = strtr($tpl->subject, $vars);
        $heading = strtr((string) $tpl->heading, $vars);
        $body = strtr($tpl->body_html, $vars);

        try {
            Mail::html(
                "<div style='font-family:sans-serif;max-width:600px;margin:0 auto;padding:24px;border:1px solid #e5e7eb'><h2>{$heading}</h2>{$body}</div>",
                function ($msg) use ($order, $subject) {
                    $msg->to($order->customer_email, $order->customer_name)->subject($subject);
                }
            );
        } catch (\Throwable) {
            // Never fail checkout/status transition if upstream SMTP server is unreachable
        }
    }

    public function notifyAdmins(
        string $eventKey,
        string $title,
        string $message,
        ?string $actionUrl = null,
        string $severity = 'info'
    ): SystemNotification {
        return SystemNotification::create([
            'audience' => 'admin',
            'event_type' => $eventKey,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'severity' => $severity,
            'created_at' => now(),
        ]);
    }
}
