<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = auth()->user()
            ->wishlist()
            ->with('product.primaryImage')
            ->get();

        return view('customer.account.wishlist', compact('wishlist'));
    }

    public function toggle(Product $product)
    {
        $user = auth()->user();

        $existing = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $added = false;
        } else {
            Wishlist::create(['user_id' => $user->id, 'product_id' => $product->id]);
            $added = true;
        }

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'added'   => $added,
                'message' => $added ? 'Added to wishlist!' : 'Removed from wishlist.',
                'count'   => $user->wishlist()->count(),
            ]);
        }

        $message = $added ? 'Added to wishlist!' : 'Removed from wishlist.';
        return redirect()->back()->with('success', $message);
    }

    public function remove(Wishlist $wishlist)
    {
        if ($wishlist->user_id !== auth()->id()) {
            abort(403);
        }

        $wishlist->delete();

        return redirect()->back()->with('success', 'Removed from wishlist.');
    }
}
