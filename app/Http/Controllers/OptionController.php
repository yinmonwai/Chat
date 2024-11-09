<?php

namespace App\Http\Controllers;

use App\Http\Requests\OptionRequest;
use App\Models\Option;
use Illuminate\Http\Request;

class OptionController extends Controller
{


    public function store(OptionRequest $request)
    {   
        // dd($request);

        
        Option::create($request->all());


        return to_route('answer.index')->with('message', 'Option Created Successfully!');
    }

    public function update(Option $option, Request $request)
    {

        // dd($request);



        $option->name = $request->name;
        $option->linkedAnswer_id = $request->linkedAnswer_id;
        $option->update();
        return to_route('answer.index')->with('message', 'Option Updated Successfully!');
    }



    public function destroy(Request $request, $id)

    {
        // $option->delete();
        // return to_route('answer.index')->with('message', 'Option Deleted Successfully!');

        if ($id == 'all') {
            $options = Option::all();
            foreach ($options as $option) {
                $option->delete();
            }
        } else if ($id == 'param') {
            Option::whereIn('id', $request->selected_ids)->delete();
        } else {
            Option::where('id', $id)->delete();
        }
        return to_route('answer.index')->with('message', 'Deleted Successfully!');
    }
}
