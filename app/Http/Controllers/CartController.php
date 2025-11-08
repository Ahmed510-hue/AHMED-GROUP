<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Get or create session ID for cart.
     */
    private function getSessionId()
    {
        if (!Session::has('cart_session_id')) {
            Session::put('cart_session_id', uniqid('cart_', true));
        }
        return Session::get('cart_session_id');
    }

    /**
     * Add item to cart.
     */
    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string',
            'color' => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $sessionId = $this->getSessionId();

        // Check if item already exists in cart with same size and color
        $cartItem = CartItem::where('session_id', $sessionId)
            ->where('product_id', $product->id)
            ->where('size', $validated['size'] ?? null)
            ->where('color', $validated['color'] ?? null)
            ->first();

        if ($cartItem) {
            // Update quantity
            $cartItem->quantity += $validated['quantity'];
            $cartItem->save();
        } else {
            // Create new cart item
            CartItem::create([
                'session_id' => $sessionId,
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'size' => $validated['size'] ?? null,
                'color' => $validated['color'] ?? null,
                'price' => $product->price,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart!',
            'cart_count' => $this->getCartCount()
        ]);
    }

    /**
     * View cart.
     */
    public function viewCart()
    {
        $sessionId = $this->getSessionId();
        $cartItems = CartItem::where('session_id', $sessionId)
            ->with('product')
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->subtotal;
        });

        return view('cart', compact('cartItems', 'total'));
    }

    /**
     * Update cart item quantity.
     */
    public function updateCart(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $sessionId = $this->getSessionId();
        $cartItem = CartItem::where('session_id', $sessionId)
            ->where('id', $id)
            ->firstOrFail();

        $cartItem->quantity = $validated['quantity'];
        $cartItem->save();

        return response()->json([
            'success' => true,
            'message' => 'Cart updated!',
            'subtotal' => $cartItem->subtotal,
            'total' => $this->getCartTotal()
        ]);
    }

    /**
     * Remove item from cart.
     */
    public function removeFromCart($id)
    {
        $sessionId = $this->getSessionId();
        $cartItem = CartItem::where('session_id', $sessionId)
            ->where('id', $id)
            ->firstOrFail();

        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart!',
            'cart_count' => $this->getCartCount(),
            'total' => $this->getCartTotal()
        ]);
    }

    /**
     * Get cart count.
     */
    private function getCartCount()
    {
        $sessionId = $this->getSessionId();
        return CartItem::where('session_id', $sessionId)->sum('quantity');
    }

    /**
     * Get cart total.
     */
    private function getCartTotal()
    {
        $sessionId = $this->getSessionId();
        $cartItems = CartItem::where('session_id', $sessionId)->get();
        return $cartItems->sum(function ($item) {
            return $item->subtotal;
        });
    }

    /**
     * Clear cart.
     */
    public function clearCart()
    {
        $sessionId = $this->getSessionId();
        CartItem::where('session_id', $sessionId)->delete();

        return redirect()->route('shop')->with('success', 'Cart cleared successfully!');
    }
}
