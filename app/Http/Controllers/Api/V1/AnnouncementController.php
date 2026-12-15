<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AnnouncementController extends Controller
{
    use ApiResponseTrait;

    /**
     * GET /api/v1/announcements
     */
    public function index(Request $request): JsonResponse
    {
        $query = Announcement::with('user:id,name,role')->active();

        if ($request->has('category')) {
            $query->byCategory($request->query('category'));
        }

        if ($request->boolean('pinned')) {
            $query->pinned();
        }

        $announcements = $query
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at')
            ->get();

        return $this->successResponse($announcements, 'Announcements retrieved successfully.');
    }

    /**
     * GET /api/v1/announcements/{id}
     */
    public function show(string $id): JsonResponse
    {
        $announcement = Announcement::with('user:id,name,role')->find($id);

        if (!$announcement) {
            return $this->notFoundResponse('Announcement');
        }

        return $this->successResponse($announcement, 'Announcement retrieved successfully.');
    }

    /**
     * POST /api/v1/announcements
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'body'       => 'required|string',
            'category'   => 'required|string|max:100',
            'priority'   => 'sometimes|in:low,medium,high',
            'is_pinned'  => 'sometimes|boolean',
            'expires_at' => 'sometimes|date|nullable',
        ]);

        $announcement = Announcement::create(array_merge($validated, [
            'user_id'   => $request->user()->id, // ✅ Uses authenticated user
            'is_pinned' => $validated['is_pinned'] ?? false,
            'priority'  => $validated['priority'] ?? 'medium',
        ]));

        $announcement->load('user:id,name,role');

        return $this->successResponse($announcement, 'Announcement created successfully.', 201);
    }

    /**
     * PUT /api/v1/announcements/{id}
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $announcement = Announcement::find($id);

        if (!$announcement) {
            return $this->notFoundResponse('Announcement');
        }

        $validated = $request->validate([
            'title'      => 'sometimes|string|max:255',
            'body'       => 'sometimes|string',
            'category'   => 'sometimes|string|max:100',
            'priority'   => 'sometimes|in:low,medium,high',
            'is_pinned'  => 'sometimes|boolean',
            'expires_at' => 'sometimes|date|nullable',
        ]);

        $announcement->update($validated);
        $announcement->load('user:id,name,role');

        return $this->successResponse($announcement, 'Announcement updated successfully.');
    }

    /**
     * DELETE /api/v1/announcements/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        $announcement = Announcement::find($id);

        if (!$announcement) {
            return $this->notFoundResponse('Announcement');
        }

        $title = $announcement->title;
        $announcement->delete();

        return $this->successResponse(null, "Announcement \"{$title}\" deleted successfully.");
    }
}