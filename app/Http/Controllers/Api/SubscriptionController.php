<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with(['user', 'service'])->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Subscriptions retrieved successfully',
            'data' => $subscriptions
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'service_id' => 'required|exists:services,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $subscription = Subscription::create([
            'user_id' => $request->user_id,
            'service_id' => $request->service_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_active' => $request->is_active ?? true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Subscription created successfully',
            'data' => $subscription
        ], 201);
    }

    public function show(Subscription $subscription)
    {
        return response()->json([
            'success' => true,
            'data' => $subscription->load(['user', 'service'])
        ]);
    }

    public function update(Request $request, Subscription $subscription)
    {
        $request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'service_id' => 'sometimes|exists:services,id',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after_or_equal:start_date',
            'is_active' => 'sometimes|boolean',
        ]);

        $subscription->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Subscription updated successfully',
            'data' => $subscription
        ]);
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return response()->json([
            'success' => true,
            'message' => 'Subscription deleted successfully'
        ]);
    }

    public function activate(Subscription $subscription)
    {
        $subscription->update(['is_active' => true]);
        
        return response()->json([
            'success' => true,
            'message' => 'Subscription activated successfully',
            'data' => $subscription
        ]);
    }

    public function deactivate(Subscription $subscription)
    {
        $subscription->update(['is_active' => false]);
        
        return response()->json([
            'success' => true,
            'message' => 'Subscription deactivated successfully',
            'data' => $subscription
        ]);
    }
}