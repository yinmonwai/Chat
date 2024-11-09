<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\DashCard;
use App\Models\HistoryChat;
use App\Models\HistoryDate;
use App\Models\HistoryTopic;
use App\Models\Option;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ChatController extends Controller
{
    // Helper function to calculate relevance
    protected function calculateRelevance($categoryName, $userInput)
    {
        /* similar text method */
        similar_text($categoryName, $userInput, $percent);
        return $percent;
    }

    public function index(Request $request)
    {
        $history_topic = HistoryTopic::where('id', $request->topic_id)->where('user_id', auth()->user()->id)->first();
        $history_topic ? $history_chat = HistoryChat::where('history_topic_id', $history_topic->id)->get() : $history_chat = null;
        $dash_cards = DashCard::get();
        $message = session('message');
        $answer = session('answer');
        $topic_id = session('topic_id');
        session()->forget(['message', 'answer', 'topic_id']);
        return Inertia::render('Dashboard', [
            'history_date' => HistoryDate::with(['topics' => fn($query) => $query->orderByDesc('id')])->orderByDesc('date')->get(),
            'topic_id' => $topic_id,
            'history_chat' => $history_chat,
            'message' => $message,
            'answer' => $answer,
            'dash_cards' => $dash_cards,
        ]);
    }

    public function chat(Request $request)
    {
        
        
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

        if ($request->url == 'dashboard') {
            
            $user_id = auth()->user()->id;
            $chat_messages = $request->chatMessages;

            $history_date = HistoryDate::where('user_id', $user_id)->whereDate('date', Carbon::today())->first();

            if (!$history_date) {
                $history_date = HistoryDate::create([
                    'date' => Carbon::today(),
                    'user_id' => $user_id,
                ]);
            } else if ($chat_messages) {
                $history_topic = HistoryTopic::where('id', $chat_messages[0]['topicID'])->first();
            }

            if (empty($chat_messages)) {
                $history_topic = HistoryTopic::create([
                    'topics' => $request->message,
                    'history_date_id' => $history_date->id,
                    'user_id' => $user_id,
                ]);
            }

            HistoryChat::create([
                'question' => $request->message,
                'answer' => $answer ? $answer->name : "<span class='text-white'>လူကြီးမင်း သိလိုသော အကြောင်းအရာများအား စိုက်ပျိုးရေးဦးစီးဌာန၏ အောက်ဖော်ပြပါ</span> <a class='hover:underline' style='color: rgb(165 243 252);' href='tel:+9512399555'>01-2399555</a> <span class='text-white'>(သို့)</span> <a class='hover:underline' style='color: rgb(165 243 252);' href='viber://chat?number=+959764000841'>Viber</a> <span class='text-white'>သို့ ဆက်သွယ်ပြီး အသေးစိတ် မေးမြန်းစုံစမ်းနိုင်ပါတယ်။</span>",
                'history_topic_id' => $history_topic->id,
            ]);

            return to_route('dashboard')->with([
                'message' => $request->message,
                'answer' => $answer ? $answer->name : "<span class='text-white'>လူကြီးမင်း သိလိုသော အကြောင်းအရာများအား စိုက်ပျိုးရေးဦးစီးဌာန၏ အောက်ဖော်ပြပါ</span> <a class='hover:underline' style='color: rgb(165 243 252);' href='tel:+9512399555'>01-2399555</a> <span class='text-white'>(သို့)</span> <a class='hover:underline' style='color: rgb(165 243 252);' href='viber://chat?number=+959764000841'>Viber</a> <span class='text-white'>သို့ ဆက်သွယ်ပြီး အသေးစိတ် မေးမြန်းစုံစမ်းနိုင်ပါတယ်။</span>",
                'topic_id' => $history_topic->id,
            ]);
        } else {
            $defaultMessage = "<span class='text-white'>လူကြီးမင်း သိလိုသော အကြောင်းအရာများအား စိုက်ပျိုးရေးဦးစီးဌာန၏ အောက်ဖော်ပြပါ</span>
            <a class='hover:underline' style='color: rgb(165 243 252);' href='tel:+9512399555'>01-2399555</a>
            <span class='text-white'>(သို့)</span>
            <a class='hover:underline' style='color: rgb(165 243 252);' href='viber://chat?number=+959764000841'>Viber</a>
            <span class='text-white'>သို့ ဆက်သွယ်ပြီး အသေးစိတ် မေးမြန်းစုံစမ်းနိုင်ပါတယ်။</span>";
            
            // $true_answer = $request->option ? ['name' => $answer->option_answer] : ($answer ?: ['name' => $defaultMessage]);
            $true_answer = ($answer ?: ['name' => $defaultMessage]);
            // dd($true_answer);
            return to_route('guest')->with([
                'message' => $request->message,
                'answer' => $true_answer,
            ]);
        }
    }

    public function delete_topic(Request $request)
    {
        $history_topic = HistoryTopic::where('id', $request->topic_id)->first();
        $history_topic_count = HistoryTopic::where('history_date_id', $history_topic->history_date_id)->count();
        if ($history_topic_count == 1) {
            HistoryDate::where('id', $history_topic->history_date_id)->delete();
        } else {
            HistoryTopic::where('id', $request->topic_id)->delete();
        }
        return to_route('dashboard');
    }

    public function update_topic(Request $request)
    {
        HistoryTopic::where('id', $request->topic_id)->update([
            'topics' => $request->topic_name,
        ]);

        return to_route('dashboard');
    }
}
