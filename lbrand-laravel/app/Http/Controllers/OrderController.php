<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Mail\OrderThanksMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;


class OrderController extends Controller
{
    public function confirmorder(Request $request)
    {
        $order = Order::create([
            'omail' => $request->omail,
            'oname' => $request->oname,
            'oprice' => $request->oprice,
            'ocolor' => $request->ocolor,
            'osize' => $request->osize,
            'oquant' => $request->oquant,
            'message' => $request->message,
        ]);
        Mail::to($order->omail)->send(new OrderThanksMail($order));
        return response()->json(['msg' => "Order confirmed & email sent"]);
    }
    public function showodrers()
    {
        $orders = Order::all();
        return response()->json(['orders' => $orders]);
    }
    public function showorder($email)
    {
        $order = Order::where('omail', $email)->first();
        if (!$order) {
            return response()->json(['error' => "order not found"]);
        }
        return response()->json(['order' => $order]);
    }
    public function deleteorder($id)
    {
        $order = Order::find($id);
        $order->delete();
        return response()->json(['msg' => "Order deleted successfully"]);
    }
    public function updateorder(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['msg' => 'Order not found'], 404);
        }

        $order->update([
            'status' => $request->status,
        ]);

        return response()->json(['msg' => "Order status updated"]);
    }
}
