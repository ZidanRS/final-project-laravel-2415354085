<?php
declare (strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $status = $request->query("status");
        $query = Service::query();

        if ($status !== null) {
            $query->where("status", filter_var($status, FILTER_VALIDATE_BOOLEAN));
        }

        return response()->json([
            "success" => true,
            "message" => "Services retrieved successfully",
            "data" => $query->latest()->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            "name" => ["required", "string"],
            "price" => ["required", "integer", "min:0"],
            "description" => ["nullable", "string"],
            "status" => ["nullable", "boolean"],
        ]);

        $data["status"] = $data["status"] ?? true;
        return response()->json([
            "success" => true,
            "message" => "Service created successfully",
            "data" => Service::query()->create($data),
        ], 201);
    }

    public function show(int $service): JsonResponse
    {
        $service = Service::query()->find($service);
        if (!$service) return response()->json(["success" => false, "message" => "Service not found"], 404);

        return response()->json(["success" => true, "data" => $service]);
    }

    public function update(Request $request, int $service): JsonResponse
    {
        $service = Service::query()->find($service);
        if (!$service) return response()->json(["success" => false, "message" => "Service not found"], 404);

        $service->update($request->validate([
            "name" => ["sometimes", "string"],
            "price" => ["sometimes", "integer", "min:0"],
            "description" => ["nullable", "string"],
            "status" => ["nullable", "boolean"],
        ]));

        return response()->json(["success" => true, "data" => $service]);
    }

    public function destroy(int $service): JsonResponse
    {
        $service = Service::query()->find($service);
        if (!$service) return response()->json(["success" => false, "message" => "Service not found"], 404);
        
        $service->delete();
        return response()->json(["success" => true, "message" => "Service deleted successfully"]);
    }

    public function changeStatus(Request $request, int $id): JsonResponse
    {
        $service = Service::findOrFail($id);
        $request->validate(['status' => 'required|boolean']);
        $service->update(['status' => $request->status]);

        return response()->json([
            "success" => true,
            "message" => "Status updated successfully",
            "data" => $service
        ]);
    }

    public function activate(int $service): JsonResponse
    {
        $service = Service::query()->findOrFail($service);
        $service->update(["status" => true]);
        return response()->json(["success" => true, "data" => $service]);
    }

    public function deactivate(int $service): JsonResponse
    {
        $service = Service::query()->findOrFail($service);
        $service->update(["status" => false]);
        return response()->json(["success" => true, "data" => $service]);
    }
}