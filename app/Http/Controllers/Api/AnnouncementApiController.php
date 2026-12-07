<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AnnouncementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnnouncementApiController extends Controller
{
    public function __construct(private AnnouncementService $announcementService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to view announcements.');
        }

        $readIds = $this->announcementService->getReadAnnouncementIds((string) $user->id);
        $announcements = $this->announcementService->getActiveAnnouncements()
            ->map(function ($announcement) use ($readIds) {
                return [
                    'id' => $announcement->id,
                    'title' => $announcement->title,
                    'content_preview' => $announcement->content_preview,
                    'priority' => $announcement->priority,
                    'priority_label' => $announcement->priority_label,
                    'target' => $announcement->target,
                    'created_at' => $announcement->created_at?->toISOString(),
                    'scheduled_for' => $announcement->scheduled_for?->toISOString(),
                    'expires_at' => $announcement->expires_at?->toISOString(),
                    'is_read' => $this->announcementService->isRead((string) $announcement->id, $readIds),
                    'stats' => $announcement->stats ?? ['views' => 0, 'read' => 0],
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'announcements' => $announcements,
            'total' => $announcements->count(),
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to view announcement detail.');
        }

        $announcement = $this->announcementService->findAnnouncement($id);

        if (! $announcement) {
            return response()->json([
                'success' => false,
                'message' => 'Announcement not found.',
            ], 404);
        }

        if ($announcement->expires_at && $announcement->expires_at->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Announcement not available.',
            ], 404);
        }

        if ($announcement->scheduled_for && $announcement->scheduled_for->isFuture()) {
            return response()->json([
                'success' => false,
                'message' => 'Announcement not available yet.',
            ], 404);
        }

        $readIds = $this->announcementService->getReadAnnouncementIds((string) $user->id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $announcement->id,
                'title' => $announcement->title,
                'content' => $announcement->content,
                'content_html' => $announcement->content_html,
                'content_plain' => $announcement->content_plain,
                'priority' => $announcement->priority,
                'priority_label' => $announcement->priority_label,
                'target' => $announcement->target,
                'created_by' => $announcement->created_by,
                'created_by_name' => $announcement->created_by_name,
                'created_at' => $announcement->created_at?->toISOString(),
                'scheduled_for' => $announcement->scheduled_for?->toISOString(),
                'expires_at' => $announcement->expires_at?->toISOString(),
                'is_read' => $this->announcementService->isRead((string) $announcement->id, $readIds),
                'stats' => $announcement->stats ?? ['views' => 0, 'read' => 0],
            ],
        ]);
    }

    public function markRead(Request $request, string $id): JsonResponse
    {
        $user = $this->currentUser($request);

        if (! $user) {
            return $this->unauthenticated('Please log in to mark announcement as read.');
        }

        $announcement = $this->announcementService->findAnnouncement($id);

        if (! $announcement) {
            return response()->json([
                'success' => false,
                'message' => 'Announcement not found.',
            ], 404);
        }

        $this->announcementService->markAsRead($id, (string) $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Announcement marked as read.',
        ]);
    }

    private function currentUser(Request $request): ?User
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            return null;
        }

        return User::find((string) $userId);
    }

    private function unauthenticated(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 401);
    }
}
