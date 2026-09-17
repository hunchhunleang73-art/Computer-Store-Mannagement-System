<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Get recent invoice notifications for admin.
     */
    public function notifications(Request $request): JsonResponse
    {
        try {

            $notifications = InvoiceNotification::with([
                'invoice.user:id,name',
            ])
            ->latest()
            ->take(20)
            ->get()
            ->map(function ($notification) {

                $invoice = $notification->invoice;

                return [
                    'id' => $notification->id,
                    'invoice_id' => $invoice?->id,
                    'invoice_no' => $invoice?->invoice_no,
                    'cashier_name' => $invoice?->user?->name ?? 'Unknown',
                    'total_amount' => $invoice?->total_amount ?? 0,
                    'created_at' => optional($notification->created_at)
                        ->timezone(config('app.timezone'))
                        ->format('Y-m-d H:i:s'),
                    'read' => (bool) $notification->read,
                ];
            })
            ->filter(fn ($notification) => $notification['invoice_id'] !== null)
            ->values();

            return response()->json([
                'success' => true,
                'notifications' => $notifications,
            ]);

        } catch (\Throwable $e) {

            \Log::error(
                'Admin notification error',
                [
                    'message' =>
                        $e->getMessage(),
                    'file' =>
                        $e->getFile(),
                    'line' =>
                        $e->getLine(),
                ]
            );

            return response()->json([
                'success' => false,
                'message' =>
                    'Unable to load notifications.',
                'notifications' => [],
            ], 500);
        }
    }

    public function markAsRead(int $id): JsonResponse
    {
        $notification = InvoiceNotification::find($id);

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        $notification->update([
            'read' => true,
            'read_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read.',
        ]);
    }

    public function markAllAsRead(): JsonResponse
    {
        InvoiceNotification::where('read', false)->update([
            'read' => true,
            'read_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notifications marked as read.',
        ]);
    }
}