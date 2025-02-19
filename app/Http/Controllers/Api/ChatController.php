<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AnswerResource;
use App\Models\Answer;
use App\Models\Option;
use Illuminate\Http\Request;
class ChatController extends Controller
{
    public function chat(Request $request){
        $userInput = $request->message;
        $answer = null;

        if ($request->option) {

            $answer = Answer::with(['parent_category', 'child_category', 'sub_category', 'options'])->find(Option::find($request->option)->linkedAnswer_id);

        } else {
            //123


            $ooo_answer = Answer::with(['parent_category', 'child_category', 'sub_category', 'options'])
                ->where(function ($query) use ($userInput) {
                    $query->whereHas('parent_category', function ($query) use ($userInput) {
                        $query->whereRaw('REPLACE(?, " ", "") LIKE CONCAT("%", REPLACE(name, " ", ""), "%")', [$userInput]);
                    })
                        ->whereHas('child_category', function ($query) use ($userInput) {
                            $query->whereRaw('REPLACE(?, " ", "") LIKE CONCAT("%", REPLACE(name, " ", ""), "%")', [$userInput]);
                        })
                        ->whereHas('sub_category', function ($query) use ($userInput) {
                            $query->whereRaw('REPLACE(?, " ", "") LIKE CONCAT("%", REPLACE(name, " ", ""), "%")', [$userInput]);
                        });
                })->first();
            $answer = $ooo_answer;


            //12
            if ($answer == null) {
                $oon_answer = Answer::with(['parent_category', 'child_category', 'sub_category', 'options'])
                    ->where(function ($query) use ($userInput) {
                        $query->WhereHas('parent_category', function ($query) use ($userInput) {
                            $query->whereRaw('REPLACE(?, " ", "") LIKE CONCAT("%", REPLACE(name, " ", ""), "%")', [$userInput]);
                        })
                            ->WhereHas('child_category', function ($query) use ($userInput) {
                                $query->whereRaw('REPLACE(?, " ", "") LIKE CONCAT("%", REPLACE(name, " ", ""), "%")', [$userInput]);
                            })
                            ->whereDoesntHave('sub_category');
                    })->first();
                $answer = $oon_answer;
            }

            //13
            if ($answer == null) {
                $ono_answer = Answer::with(['parent_category', 'child_category', 'sub_category', 'options'])
                    ->where(function ($query) use ($userInput) {
                        $query->WhereHas('parent_category', function ($query) use ($userInput) {
                            $query->whereRaw('REPLACE(?, " ", "") LIKE CONCAT("%", REPLACE(name, " ", ""), "%")', [$userInput]);
                        })
                            ->whereDoesntHave('child_category')
                            ->WhereHas('sub_category', function ($query) use ($userInput) {
                                $query->whereRaw('REPLACE(?, " ", "") LIKE CONCAT("%", REPLACE(name, " ", ""), "%")', [$userInput]);
                            });
                    })->first();
                $answer = $ono_answer;
            }

            //23
            if ($answer == null) {
                $noo_answer = Answer::with(['parent_category', 'child_category', 'sub_category', 'options'])
                    ->where(function ($query) use ($userInput) {
                        $query->whereDoesntHave('parent_category')
                            ->WhereHas('child_category', function ($query) use ($userInput) {
                                $query->whereRaw('REPLACE(?, " ", "") LIKE CONCAT("%", REPLACE(name, " ", ""), "%")', [$userInput]);
                            })
                            ->WhereHas('sub_category', function ($query) use ($userInput) {
                                $query->whereRaw('REPLACE(?, " ", "") LIKE CONCAT("%", REPLACE(name, " ", ""), "%")', [$userInput]);
                            });
                    })->first();
                $answer = $noo_answer;
            }

            //1
            if ($answer == null) {
                $onn_answer = Answer::with(['parent_category', 'child_category', 'sub_category', 'options'])
                    ->where(function ($query) use ($userInput) {
                        $query->WhereHas('parent_category', function ($query) use ($userInput) {
                            $query->whereRaw('REPLACE(?, " ", "") LIKE CONCAT("%", REPLACE(name, " ", ""), "%")', [$userInput]);
                        })->whereDoesntHave('child_category')->whereDoesntHave('sub_category');
                    })->first();
                $answer = $onn_answer;
            }

            //2
            if ($answer == null) {
                $non_answer = Answer::with(['parent_category', 'child_category', 'sub_category', 'options'])
                    ->where(function ($query) use ($userInput) {
                        $query->whereDoesntHave('parent_category')
                            ->WhereHas('child_category', function ($query) use ($userInput) {
                                $query->whereRaw('REPLACE(?, " ", "") LIKE CONCAT("%", REPLACE(name, " ", ""), "%")', [$userInput]);
                            })
                            ->whereDoesntHave('sub_category');
                    })->first();
                $answer = $non_answer;
            }

            //3
            if ($answer == null) {

                $nno_answer = Answer::with(['parent_category', 'child_category', 'sub_category', 'options'])
                    ->where(function ($query) use ($userInput) {
                        $query->whereDoesntHave('parent_category')
                            ->whereDoesntHave('child_category')
                            ->WhereHas('sub_category', function ($query) use ($userInput) {
                                $query->whereRaw('REPLACE(?, " ", "") LIKE CONCAT("%", REPLACE(name, " ", ""), "%")', [$userInput]);
                            });
                    })->first();

                $answer = $nno_answer;
            }
        }

        $defaultMessage = "<span class='text-white'>လူကြီးမင်း သိလိုသော အကြောင်းအရာများအား စိုက်ပျိုးရေးဦးစီးဌာန၏ အောက်ဖော်ပြပါ</span>
        <a class='hover:underline' style='color: rgb(165 243 252);' href='tel:+9512399555'>01-2399555</a>
        <span class='text-white'>(သို့)</span>
        <a class='hover:underline' style='color: rgb(165 243 252);' href='viber://chat?number=+959764000841'>Viber</a>
        <span class='text-white'>သို့ ဆက်သွယ်ပြီး အသေးစိတ် မေးမြန်းစုံစမ်းနိုင်ပါတယ်။</span>";

        // $true_answer = $request->option ? ['name' => $answer->option_answer] : ($answer ?: ['name' => $defaultMessage]);


        $true_answer = $answer  ?  new  AnswerResource($answer)  : ['name' => $defaultMessage];
        // $true_answer = ( $answer  ?: ['name' => $defaultMessage]);

        return response()->json([
            'answer' => $true_answer,
        ]);


        return response()->json([
            'message' => $request->message,
            'answer' => $true_answer,
        ]);
    }

}
