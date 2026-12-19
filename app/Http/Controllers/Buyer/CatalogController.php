<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Umkm;
use App\Models\Product;

class CatalogController extends Controller
{
    public function landing()
    {
        $umkms = Umkm::where('verification_status', 'verified')
            ->with(['activeProducts'])
            ->take(4)
            ->get();

        $featuredProducts = Product::where('availability_status', 'available')
            ->where('stock', '>', 0)
            ->whereHas('umkm', function ($q) {
                $q->where('verification_status', 'verified');
            })
            ->with('umkm')
            ->take(4)
            ->get();

        $stats = [
            'umkm_count' => Umkm::where('verification_status', 'verified')->count(),
            'product_count' => Product::where('availability_status', 'available')->count(),
        ];

        return view('landing', compact('umkms', 'featuredProducts', 'stats'));
    }

    public function index(Request $request)
    {
        $search = $request->query('search');
        $category = $request->query('category');
        $status = $request->query('status'); // open or closed

        $umkmQuery = Umkm::query()
            ->where('verification_status', 'verified');

        if ($search) {
            $umkmQuery->where(function ($q) use ($search) {
                $q->where('business_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhereHas('products', function ($pq) use ($search) {
                      $pq->where('product_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($category && $category !== 'all') {
            $umkmQuery->where('category', $category);
        }

        if ($status) {
            $umkmQuery->where('opening_status', $status);
        }

        $umkms = $umkmQuery->with(['activeProducts'])->paginate(8)->withQueryString();

        // Also fetch featured products
        $featuredProducts = Product::where('availability_status', 'available')
            ->where('stock', '>', 0)
            ->whereHas('umkm', function ($q) {
                $q->where('verification_status', 'verified');
            })
            ->with('umkm')
            ->inRandomOrder()
            ->take(6)
            ->get();

        $categories = Umkm::where('verification_status', 'verified')
            ->distinct()
            ->pluck('category');

        return view('buyer.catalog.index', compact('umkms', 'featuredProducts', 'categories', 'search', 'category', 'status'));
    }

    public function umkmDetail($id)
    {
        $umkm = Umkm::where('verification_status', 'verified')
            ->with(['products' => function ($q) {
                $q->orderBy('availability_status', 'asc')->orderBy('product_name', 'asc');
            }, 'seller'])
            ->findOrFail($id);

        $categories = $umkm->products->pluck('category')->unique();

        return view('buyer.catalog.umkm', compact('umkm', 'categories'));
    }

    public function productDetail($id)
    {
        $product = Product::with('umkm')->findOrFail($id);
        return response()->json([
            'id' => $product->id,
            'product_name' => $product->product_name,
            'price' => $product->price,
            'formatted_price' => 'Rp ' . number_format($product->price, 0, ',', '.'),
            'stock' => $product->stock,
            'description' => $product->description,
            'category' => $product->category,
            'umkm_name' => $product->umkm->business_name,
            'umkm_id' => $product->umkm_id,
            'availability_status' => $product->availability_status,
        ]);
    }
}
