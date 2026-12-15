<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    use ApiResponseTrait;

    /**
     * GET /api/v1/notifications
     */
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()->id; // IDOR protection

        $query = Notification::where('user_id', $userId);

        if ($request->boolean('unread')) {
            $query->unread();
        }

        if ($request->has('type')) {
            $query->byType($request->query('type'));
        }

        $notifications = $query->orderBy('is_read')
                               ->orderByDesc('created_at')
                               ->get();

        $unreadCount = Notification::where('user_id', $userId)->unread()->count();

        return $this->successResponse([
            'unread_count'  => $unreadCount,
            'notifications' => $notifications,
        ], 'Notifications retrieved.');
    }

    /**
     * GET /api/v1/notifications/{id}
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $userId = $request->user()->id; // IDOR protection

        $notification = Notification::where('user_id', $userId)->find($id);

        if (!$notification) {
            return $this->notFoundResponse('Notification');
        }

        return $this->successResponse($notification, 'Notification retrieved.');
    }

    /**
     * PATCH /api/v1/notifications/{id}/read
     */
    public function markAsRead(Request $request, string $id): JsonResponse
    {
        $userId = $request->user()->id; // IDOR protection

        $notification = Notification::where('user_id', $userId)->find($id);

        if (!$notification) {
            return $this->notFoundResponse('Notification');
        }

        $notification->markAsRead();

        return $this->successResponse($notification->fresh(), 'Notification marked as read.');
    }

    /**
     * DELETE /api/v1/notifications/{id}
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        $userId = $request->user()->id; // IDOR protection

        $notification = Notification::where('user_id', $userId)->find($id);

        if (!$notification) {
            return $this->notFoundResponse('Notification');
        }

        $notification->delete();

        return $this->successResponse(null, 'Notification deleted.');
    }
}