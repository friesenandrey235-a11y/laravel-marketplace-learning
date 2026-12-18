<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductFormRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Coordinate the product catalog's seven CRUD pages and their responses.
 */
class ProductController extends Controller
{
    /**
     * Show the latest listings with their categories for the catalog table.
     */
    public function index(): View
    {
        return view('products.index', [
            // Eager loading fetches categories together instead of once per product row.
            'products' => Product::query()->with(['category', 'seller'])->latest()->paginate(10),
        ]);
    }

    /**
     * Display a blank listing form and the available category choices.
     */
    public function create(): View
    {
        return view('products.create', [
            'product' => new Product(),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Save only validated listing fields, then show the new catalog item.
     */
    public function store(ProductFormRequest $request): RedirectResponse
    {
        // Creating through the signed-in user's relation sets seller_id from the session.
        $product = $request->user()->products()->create($request->validated());

        return redirect()
            ->route('products.show', $product)
            ->with('status', 'Your product listing has been created.');
    }

    /**
     * Show one listing resolved from its URL by route model binding.
     */
    public function show(Product $product): View
    {
        $product->load(['category', 'seller']);

        return view('products.show', [
            'product' => $product,
        ]);
    }

    /**
     * Put the selected listing into the same form used by the create page.
     */
    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);

        return view('products.edit', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Apply validated changes and return to the listing that was edited.
     */
    public function update(ProductFormRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $product->update($request->validated());

        return redirect()
            ->route('products.show', $product)
            ->with('status', 'Your product listing has been updated.');
    }

    /**
     * Delete the selected listing and return to the remaining catalog items.
     */
    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('status', 'Your product listing has been deleted.');
    }
}
