<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\PortfolioItem;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $items = PortfolioItem::with('category')->ordered()->get();
        return view('admin.portfolio.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::active()->ordered()->get();
        return view('admin.portfolio.form', ['item' => new PortfolioItem(), 'mode' => 'create', 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name'        => 'required|string|max:255',
            'icon'        => 'required|string|max:100',
            'bg_from'     => 'required|string|max:20',
            'bg_to'       => 'required|string|max:20',
            'youtube_url' => 'nullable|url|max:500',
            'sort_order'  => 'nullable|integer|min:0',
        ]);
        $data['category']    = $request->input('category_id') ? Category::find($request->input('category_id'))?->name : '';
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active']   = $request->boolean('is_active', true);
        $data['sort_order']  = $data['sort_order'] ?? 0;

        PortfolioItem::create($data);
        return redirect()->route('admin.portfolio.index')->with('success', 'Item portofolio berhasil ditambahkan.');
    }

    public function edit(PortfolioItem $portfolio)
    {
        $categories = Category::active()->ordered()->get();
        return view('admin.portfolio.form', ['item' => $portfolio, 'mode' => 'edit', 'categories' => $categories]);
    }

    public function update(Request $request, PortfolioItem $portfolio)
    {
        $data = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name'        => 'required|string|max:255',
            'icon'        => 'required|string|max:100',
            'bg_from'     => 'required|string|max:20',
            'bg_to'       => 'required|string|max:20',
            'youtube_url' => 'nullable|url|max:500',
            'sort_order'  => 'nullable|integer|min:0',
        ]);
        $data['category']    = $request->input('category_id') ? Category::find($request->input('category_id'))?->name : '';
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active']   = $request->boolean('is_active', true);
        $data['sort_order']  = $data['sort_order'] ?? 0;

        $portfolio->update($data);
        return redirect()->route('admin.portfolio.index')->with('success', 'Item portofolio berhasil diperbarui.');
    }

    public function destroy(PortfolioItem $portfolio)
    {
        $portfolio->delete();
        return redirect()->route('admin.portfolio.index')->with('success', 'Item portofolio berhasil dihapus.');
    }
}
