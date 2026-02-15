<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogCategory\CreateRequest;
use App\Http\Requests\BlogCategory\UpdateRequest;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = BlogCategory::query();

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('slug', 'like', '%' . $request->search . '%');
        }

        $categories = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.blog_category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.blog_category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateRequest $request)
    {
        $data = $request->validated();

        $data['slug'] = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);

        try {
            BlogCategory::create($data);
        }
        catch (\Exception $exception){
            Log::error("Blog kategorisi oluşturulurken bir hata oluştu: " . $exception->getMessage(), $exception->getTrace());
            return redirect()->back()->withError("Beklenmeyen bir hata oluştu.");
        }

        return redirect()->route('admin.blog-categories.index')->withSuccess("Kategori başarıyla oluşturuldu.");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = BlogCategory::findOrFail($id);
        return view('admin.blog_category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $category = BlogCategory::findOrFail($id);

        $data = $request->validated();

        $data['slug'] = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);

        try {
            $category->update($data);
        }
        catch (\Exception $exception){
            Log::error("Blog kategorisi düzenlemedi: " . $exception->getMessage(), $exception->getTrace());
            return redirect()->back()->with("error", "Beklenmeyen bir hata oluştu.");
        }

        return redirect()->route('admin.blog-categories.index')->withSuccess("Kategori başarıyla güncellendi.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = BlogCategory::findOrFail($id);

        try {
            $category->delete();
        }
        catch (\Exception $exception){
            Log::error("Blog kategorisi silinemedi:". $exception->getMessage(), $exception->getTrace());
            return redirect()->back()->withError("Beklenmeyen bir hata oluştu.");
        }

        return redirect()->back()->withSuccess("Kategori başarıyla silindi.");
    }
}
