<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);

        $validated = $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique(Category::class, 'name')->where('tenant_id', $request->user()->tenant_id),
            ],
        ]);

        Category::create($validated);

        return back()->with('status', 'category-created');
    }
}
