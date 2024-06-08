<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParentCategoryRequest;
use App\Models\ParentCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ParentCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $parent_categories = $request->search_item ? ParentCategory::where('name', 'LIKE', '%'.$request->search_item.'%')->paginate(5) : ParentCategory::paginate(5);
        return Inertia::render('Admin/ParentCategory', [
            'parent_categories' => $parent_categories,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ParentCategoryRequest $request)
    {
        ParentCategory::create($request->validated());
        return to_route('parent_category.index')->with('message', 'Created Successfully!');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ParentCategory $parentCategory)
    {
        $parentCategory->update(['name' => $request->name]);
        return to_route('parent_category.index')->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        if($id == 'all'){
            $parent_categories = ParentCategory::all();
            foreach ($parent_categories as $category) {
                $category->delete();
            }
        } else if($id == 'param'){
            ParentCategory::whereIn('id', $request->selected_ids)->delete();
        } else {
            ParentCategory::where('id', $id)->delete();
        }
        return to_route('parent_category.index')->with('message', 'Deleted Successfully!');
    }
}
