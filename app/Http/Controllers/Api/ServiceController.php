<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => ServiceResource::collection(Service::active()->latest()->get()),
        ]);
    }

    public function show(Service $service): JsonResponse
    {
        return response()->json(['data' => new ServiceResource($service)]);
    }

    public function store(StoreServiceRequest $request): JsonResponse
    {
        $this->ensureAdmin($request);

        $service = Service::create($request->validated());

        return response()->json([
            'message' => 'Service created.',
            'data' => new ServiceResource($service),
        ], 201);
    }

    public function update(StoreServiceRequest $request, Service $service): JsonResponse
    {
        $this->ensureAdmin($request);
        $service->update($request->validated());

        return response()->json([
            'message' => 'Service updated.',
            'data' => new ServiceResource($service),
        ]);
    }

    public function destroy(Request $request, Service $service): JsonResponse
    {
        $this->ensureAdmin($request);
        $service->delete();

        return response()->json(['message' => 'Service deleted.']);
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()?->is_admin, 403, 'Admin access required.');
    }
}
