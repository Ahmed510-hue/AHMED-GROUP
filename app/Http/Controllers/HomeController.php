<?php

namespace App\Http\Controllers;

use App\Models\CustomOrder;
use App\Models\Feedback;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    /**
     * Display the home page.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('Index');
    }

    /**
     * Display the about page.
     *
     * @return \Illuminate\Http\Response
     */
    public function about()
    {
        return view('About');
    }

    /**
     * Display the shop page.
     *
     * @return \Illuminate\Http\Response
     */
    public function shop(Request $request)
    {
        $gender = $request->get('gender', 'Men');
        $category = $request->get('category');

        $query = Product::where('gender', $gender);

        if ($category) {
            $query->where('category', $category);
        }

        $products = $query->orderBy('created_at', 'desc')->get();

        $menCategories = Product::getMenCategories();
        $womenCategories = Product::getWomenCategories();

        return view('shop', compact('products', 'gender', 'category', 'menCategories', 'womenCategories'));
    }

    /**
     * Display a single product.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showProduct($id)
    {
        $product = Product::findOrFail($id);
        
        // Get related products (same category, different product)
        $relatedProducts = Product::where('category', $product->category)
            ->where('gender', $product->gender)
            ->where('id', '!=', $product->id)
            ->where('is_available', true)
            ->where('stock', '>', 0)
            ->take(4)
            ->get();

        return view('product-detail', compact('product', 'relatedProducts'));
    }

    /**
     * Show the custom order form.
     *
     * @return \Illuminate\Http\Response
     */
    public function customOrder()
    {
        return view('customer-order');
    }

    /**
     * Store a custom order request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeCustomOrder(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:Male,Female',
            'garment_type' => 'required|string|max:255',
            'measurement_details' => 'required|string',
            'fabric' => 'nullable|string|max:255',
            'delivery_date' => 'nullable|date',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle image uploads
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('custom-orders', 'public');
                $imagePaths[] = $path;
            }
        }

        // Store the custom order in database
        CustomOrder::create([
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'gender' => $validated['gender'],
            'garment_type' => $validated['garment_type'],
            'measurement_details' => $validated['measurement_details'],
            'fabric' => $validated['fabric'] ?? null,
            'delivery_date' => $validated['delivery_date'] ?? null,
            'images' => !empty($imagePaths) ? $imagePaths : null,
            'status' => 'pending',
        ]);

        return redirect()->route('custom-order')
            ->with('success', 'Your custom order request has been submitted successfully! We will contact you soon.');
    }

    /**
     * Submit feedback from the about page.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function submitFeedback(Request $request)
    {
        // Validate the feedback form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Store feedback in database
        Feedback::create($validated);

        // Optional: Send email notification to admin
        // Mail::to('admin@bizuena.test')->send(new FeedbackReceived($validated));

        return redirect()->route('about')
            ->with('feedback_success', 'Thank you for your feedback! We will get back to you soon.');
    }
}
