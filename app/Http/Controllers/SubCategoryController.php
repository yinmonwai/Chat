<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubCategoryRequest;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sub_categories = $request->search_item ? SubCategory::where('name', 'LIKE', '%'.$request->search_item.'%')->paginate(5) : SubCategory::paginate(5);
        return Inertia::render('Admin/SubCategory', [
            'sub_categories' => $sub_categories,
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
    public function store(SubCategoryRequest $request)
    {
        SubCategory::create($request->validated());
        return to_route('sub_category.index')->with('message', 'Created Successfully!');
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
    public function update(Request $request, SubCategory $subCategory)
    {
        $subCategory->update(['name' => $request->name]);
        return to_route('sub_category.index')->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        if($id == 'all'){
            $sub_categories = SubCategory::all();
            foreach ($sub_categories as $category) {
                $category->delete();
            }
        } else if($id == 'param'){
            SubCategory::whereIn('id', $request->selected_ids)->delete();
        } else {
            SubCategory::where('id', $id)->delete();
        }
        return to_route('sub_category.index')->with('message', 'Deleted Successfully!');
    }
}
