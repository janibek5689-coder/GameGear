<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'icon' => ['nullable', 'string', 'max:50', 'regex:/^bi-[a-z0-9-]+$/'],
        ]);
        $data['icon'] = $data['icon'] ?: 'bi-controller';

        Category::create($data);

        return back()->with('success', __('Санат қосылды.'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'icon' => ['nullable', 'string', 'max:50', 'regex:/^bi-[a-z0-9-]+$/'],
        ]);
        $data['icon'] = $data['icon'] ?: 'bi-controller';

        $category->update($data);

        return back()->with('success', __('Санат жаңартылды.'));
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->with('error', __('Санатта тауарлар бар — алдымен оларды көшіріңіз.'));
        }
        $category->delete();

        return back()->with('success', __('Санат жойылды.'));
    }
}
