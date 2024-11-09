<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnswerRequest;
use App\Models\Answer;
use App\Models\ChildCategory;
use App\Models\Option;
use App\Models\ParentCategory;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AnswerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $parent_categories = ParentCategory::get();
        $child_categories = ChildCategory::get();
        $sub_categories = SubCategory::get();
        $options = Option::get();
        $answers = $request->search_item
            ? Answer::with(['parent_category', 'child_category', 'sub_category', 'options'])
            ->where('keyword', 'LIKE', '%' . $request->search_item . '%')
            ->orWhereHas('parent_category', function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search_item . '%');
            })
            ->orWhereHas('child_category', function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search_item . '%');
            })
            ->orWhereHas('sub_category', function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search_item . '%');
            })->paginate(5)
            : Answer::with(['parent_category', 'child_category', 'sub_category'])->paginate(5);
          $notPaginateAnswers = 
          Answer::with([
            'parent_category' => function ($query) {
                $query->select('id', 'name');
            },
            'child_category' => function ($query) {
                $query->select('id', 'name');
            },
            'sub_category' => function ($query) {
                $query->select('id', 'name');
            },
            'options' => function ($query) {
                $query->select('linkedAnswer_id', 'answer_id');  // Only select the required fields
            }
        ])
        ->select('id', 'keyword', 'parent_category_id', 'child_category_id', 'sub_category_id')
        ->get() ;
        
            
        return Inertia::render('Admin/Answer', [
            'notPaginateAnswers'=> $notPaginateAnswers,
            'answers' => $answers,
            'parent_categories' => $parent_categories,
            'child_categories' => $child_categories,
            'sub_categories' => $sub_categories,
            'options' => $options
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
    public function store(AnswerRequest $request)
    {
        Answer::create($request->validated());
        return to_route('answer.index')->with('message', 'Created Successfully!');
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
    public function update(AnswerRequest $request, Answer $answer)
    {
        $answer->update($request->validated());
        return to_route('answer.index')->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        if ($id == 'all') {
            $answers = Answer::all();
            foreach ($answers as $answer) {
                $answer->delete();
            }
        } else if ($id == 'param') {
            Answer::whereIn('id', $request->selected_ids)->delete();
        } else {
            Answer::where('id', $id)->delete();
        }
        return to_route('answer.index')->with('message', 'Deleted Successfully!');
    }
}
