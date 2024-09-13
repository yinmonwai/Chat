<?php

namespace App\Http\Controllers;

use App\Models\Option;
use Illuminate\Http\Request;

class OptionController extends Controller
{


    public function store(Request $request)
    {

        Option::create(
            [
                'name' => $request->name,
                'option_answer' => $request->option_answer,
                'answer_id' => $request->answer_id
            ]
        );
    }

    public function update(Option $option, Request $request)
    {

        $option->name = $request->name;
        $option->option_answer = $request->option_answer;
        $option->update();
    }



    public function destroy(Option $option)
    {
        $option->delete();
    }
}
