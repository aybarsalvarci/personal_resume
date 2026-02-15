<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectCategory\CreateRequest;
use App\Http\Requests\ProjectCategory\UpdateRequest;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProjectCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ProjectCategory::query();

        if($request->search){
            $query->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('slug', 'like', '%'.$request->search.'%');
        }

        $categories = $query->orderBy('created_at', 'DESC')
            ->paginate(10)
            ->withQueryString();

        return view('admin.project_category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.project_category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateRequest $request)
    {
        $data = $request->validated();

        $data['slug'] = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);

        try{
            ProjectCategory::create($data);
        }
        catch (\Exception $exception){
            Log::error("Proje kategorisi oluşturulamadı: " . $exception->getMessage(), $exception->getTrace());
            return redirect()->back()->withError("Beklenmeyen bir hata oluştu.")->withInput();
        }

        return redirect()->route('admin.project-categories.index')->with('success', "Kategori başarıyla oluşturuldu");

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = ProjectCategory::findOrFail($id);
        return view('admin.project_category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $category = ProjectCategory::findOrFail($id);

        $data = $request->validated();

        $data['slug'] = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);

        try{
            $category->update($data);
        }
        catch (\Exception $exception){
            Log::error("Proje kategorisi düzenlenemedi: " . $exception->getMessage(), $exception->getTrace());
        }

        return redirect()->route('admin.project-categories.index')->withSuccess("Değişiklikler kaydedildi.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = ProjectCategory::findOrFail($id);

        try{
            $category->delete();
        }
        catch (\Exception $exception){
            Log::error("Proje kategorisi silinirken bir hata oluştu: " . $exception->getMessage(), $exception->getTrace());
            return redirect()->back()->with('error', 'Proje kategorisi silinirken bir hata oluştu.');
        }

        return redirect()->back()->with('success', 'Proje kategorisi silindi.');

    }
}
