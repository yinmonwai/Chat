<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashCardRequest;
use App\Models\DashCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class DashCardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $dash_cards = $request->search_item ? DashCard::where('card_label', 'LIKE', '%'.$request->search_item.'%')->paginate(5) : DashCard::paginate(5);
        return Inertia::render('Admin/DashCard', [
            'dash_cards' => $dash_cards,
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
    public function store(DashCardRequest $request)
    {
        DashCard::create($request->validated());
        return to_route('dash_card.index')->with('message', 'Created Successfully!');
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
    public function update(DashCardRequest $request, DashCard $dashCard)
    {
        if ($request->image_path) {
            if ($request->image_path != $dashCard->image_path) {
                $path = Storage::disk('public')->put('style_images', $request->image_path);
                $old = $request->image_path;
                if ($old) {
                    Storage::disk('public')->delete($old);
                }
            } else {
                $path = $request->image_path;
            }
        } else {
            $path = $dashCard->image_path;
        }
        $validatedData = $request->validated();
        $validatedData['image_path'] = $path;
        $dashCard->update($validatedData);
        return to_route('dash_card.index')->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
