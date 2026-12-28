<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\PlaceOrderService;
use Illuminate\Http\Request;
use Illuminate\Session\Store;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $order = Order::visibleTo($request->user())
        ->with('items.product')
        ->latest()
        ->paginate(10);

        return response()->json(
            ['order'=>OrderResource::collection($order)],
            200,
            [],
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request , PlaceOrderService $service)
    {
       $order = $service->handle($request->validated('items') , $request->user());
 
       return response()->json(
        ['order'=>new OrderResource($order)],
        201,
        [],
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
       );
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return response()->json(
            ['order'=>new OrderResource($order)],
            200,
            [],
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request , Order $order )
    {
        $order->update($request->validated());
     
        return response()->json(
            ['order'=>new OrderResource($order)],
            200,
            [],
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        );

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return response()->noContent();
    }
}
