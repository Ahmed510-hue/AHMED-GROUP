<?php

namespace App\Http\Controllers;

use App\Models\CustomOrder;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function dashboard()
    {
        $stats = [
            'total_orders' => CustomOrder::count(),
            'pending_orders' => CustomOrder::where('status', 'pending')->count(),
            'completed_orders' => CustomOrder::where('status', 'completed')->count(),
            'in_progress_orders' => CustomOrder::where('status', 'in_progress')->count(),
            'total_products' => Product::count(),
            'available_products' => Product::where('is_available', true)->where('stock', '>', 0)->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
        ];

        // Get recent orders
        $recentOrders = CustomOrder::orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboard', compact('stats', 'recentOrders'));
    }

    /**
     * Display all feedback.
     *
     * @return \Illuminate\Http\Response
     */
    public function feedbackIndex()
    {
        $feedbacks = \App\Models\Feedback::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.feedback.index', compact('feedbacks'));
    }

    /**
     * Display a single feedback (AJAX).
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function feedbackShow($id)
    {
        $feedback = \App\Models\Feedback::findOrFail($id);
        
        // Mark as read
        if (!$feedback->is_read) {
            $feedback->is_read = true;
            $feedback->save();
        }
        
        return response()->json($feedback);
    }

    /**
     * Delete feedback.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function feedbackDestroy($id)
    {
        $feedback = \App\Models\Feedback::findOrFail($id);
        $feedback->delete();
        
        return response()->json(['success' => true, 'message' => 'Feedback deleted successfully']);
    }

    /**
     * Mark feedback as read.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function feedbackMarkRead($id)
    {
        $feedback = \App\Models\Feedback::findOrFail($id);
        $feedback->is_read = true;
        $feedback->save();
        
        return response()->json(['success' => true]);
    }
}
