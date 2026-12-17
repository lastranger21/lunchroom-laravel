<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::with('merchant');

        if ($request->filled('location')) {
            $location = $request->location;
            $query->whereHas('merchant', function ($q) use ($location) {
                 $q ->Where('address', 'like', "%{$location}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhereHas('merchant', function ($mq) use ($keyword) {
                      $mq->where('company_name', 'like', "%{$keyword}%");
                  });
            });
        }

        $menus = $query->latest()->get();
        $categories = Menu::select('category')->distinct()->pluck('category');

        return view('customer.marketplace', compact('menus', 'categories'));
    }
}
