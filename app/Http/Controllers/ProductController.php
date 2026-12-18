<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $profile = $request->user()->skinProfile;

        $budget = $request->integer('anggaran', (int) $profile->monthly_budget);
        $budget = $budget > 0 ? $budget : (int) $profile->monthly_budget;

        $sort = in_array($request->query('urutkan'), ['termurah', 'termahal', 'nama'], true)
            ? $request->query('urutkan')
            : 'termurah';

        $query = Product::with('category')->suitableFor($profile->skin_type);

        match ($sort) {
            'termahal' => $query->orderByDesc('price'),
            'nama' => $query->orderBy('name'),
            default => $query->orderBy('price'),
        };

        $products = $query->get();

        // Harga termurah yang cocok pada setiap kategori (rutinitas dasar)
        $cheapest = [];
        $missing = collect();

        foreach (Category::orderBy('step_order')->get() as $category) {
            $price = Product::where('category_id', $category->id)
                ->suitableFor($profile->skin_type)
                ->min('price');

            $price === null ? $missing->push($category) : $cheapest[$category->id] = (int) $price;
        }

        $total = array_sum($cheapest);

        // Tandai produk yang membuat total rutinitas melewati anggaran
        $products->each(function (Product $product) use ($cheapest, $total, $budget) {
            $routineTotal = $total - ($cheapest[$product->category_id] ?? 0) + $product->price;
            $product->setAttribute('within_budget', $routineTotal <= $budget);
        });

        $budgetOptions = collect([100000, 200000, 300000, 500000, 1000000, (int) $profile->monthly_budget, $budget])
            ->unique()
            ->sort()
            ->values();

        return view('products.index', [
            'profile' => $profile,
            'products' => $products,
            'budget' => $budget,
            'budgetOptions' => $budgetOptions,
            'sort' => $sort,
            'stepCount' => count($cheapest),
            'total' => $total,
            'missing' => $missing,
        ]);
    }

    public function show(Request $request, Product $product): View
    {
        $profile = $request->user()->skinProfile;

        // Satu produk untuk tiap langkah rutinitas. Produk yang dipilih menggantikan kategorinya.
        $items = Category::orderBy('step_order')->get()->map(function (Category $category) use ($product, $profile) {
            if ($product->category_id === $category->id) {
                return $product->setRelation('category', $category);
            }

            return Product::with('category')
                ->where('category_id', $category->id)
                ->suitableFor($profile->skin_type)
                ->orderBy('price')
                ->first();
        })->filter()->values();

        return view('products.show', ['items' => $items]);
    }
}