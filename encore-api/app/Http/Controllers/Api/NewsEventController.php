<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsEventController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $query = NewsEvent::published()->latest();

            if ($request->has('category')) {
                $query->where('category', $request->category);
            }

            $newsEvents = $query->paginate($request->get('per_page', 10));

            return $this->successResponse($newsEvents);
        });
    }

    public function show($id): JsonResponse
    {
        return $this->handleTryCatch(function () use ($id) {
            $newsEvent = NewsEvent::published()->findOrFail($id);
            return $this->successResponse($newsEvent);
        });
    }
}
