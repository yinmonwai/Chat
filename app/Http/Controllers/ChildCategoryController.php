<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChildCategoryRequest;
use App\Models\ChildCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ChildCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $child_categories = $request->search_item ? ChildCategory::where('name', 'LIKE', '%'.$request->search_item.'%')->paginate(5) : ChildCategory::paginate(5);
        return Inertia::render('Admin/ChildCategory', [
            'child_categories' => $child_categories,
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
    public function store(ChildCategoryRequest $request)
    {
        ChildCategory::create($request->validated());
        return to_route('child_category.index')->with('message', 'Created Successfully!');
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
    public function update(Request $request, ChildCategory $childCategory)
    {
        $childCategory->update(['name' => $request->name]);
        return to_route('child_category.index')->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        if($id == 'all'){
            $child_categories = ChildCategory::all();
            foreach ($child_categories as $category) {
                $category->delete();
            }
        } else if($id == 'param'){
            ChildCategory::whereIn('id', $request->selected_ids)->delete();
        } else {
            ChildCategory::where('id', $id)->delete();
        }
        return to_route('child_category.index')->with('message', 'Deleted Successfully!');
    }
}
