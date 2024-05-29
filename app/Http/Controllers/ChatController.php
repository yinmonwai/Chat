<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\HistoryChat;
use App\Models\HistoryDate;
use App\Models\HistoryTopic;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

use function PHPUnit\Framework\isEmpty;

class ChatController extends Controller
{
    public function index(Request $request){
        $history_topic = HistoryTopic::where('id', $request->topic_id)->where('user_id', auth()->user()->id)->first();
        $history_topic ? $history_chat = HistoryChat::where('history_topic_id', $history_topic->id)->get() : $history_chat = null;
        $message = session('message');
        $answer = session('answer');
        $topic_id = session('topic_id');
        session()->forget(['message', 'answer', 'topic_id']);
        return Inertia::render('Dashboard', [
            'history_date' => HistoryDate::with(['topics' => fn ($query) => $query->orderByDesc('id')])->orderByDesc('date')->get(),
            'topic_id' => $topic_id,
            'history_chat' => $history_chat,
            'message' => $message,
            'answer' => $answer,
        ]);
    }

    public function chat(Request $request){

        $answer = Answer::whereRaw("
                    MATCH(keyword) AGAINST(? IN NATURAL LANGUAGE MODE)
                    OR SOUNDEX(keyword) = SOUNDEX(?)
                ", [$request->message, $request->message])
                ->orderByRaw("MATCH(keyword) AGAINST(?) DESC", [$request->message])
                ->first();

        if ($request->url == 'dashboard') {
            $user_id = auth()->user()->id;
            $chat_messages = $request->chatMessages;

            $history_date = HistoryDate::where('user_id', $user_id)->whereDate('date', Carbon::today())->first();

            if(!$history_date){
                $history_date = HistoryDate::create([
                    'date' => Carbon::today(),
                    'user_id' => $user_id,
                ]);
            } else if($chat_messages) {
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
                'answer' => $answer ? $answer->name : "တောင်းပန်ပါတယ်၊ မင်းရဲ့မေးခွန်းကို ငါနားမလည်ဘူး။",
                'history_topic_id' => $history_topic->id,
            ]);

            return to_route('dashboard')->with([
                'message' => $request->message,
                'answer' => $answer ? $answer->name : "တောင်းပန်ပါတယ်၊ မင်းရဲ့မေးခွန်းကို ငါနားမလည်ဘူး။",
                'topic_id' => $history_topic->id,
            ]);
        } else {
            return to_route('guest')->with([
                'message' => $request->message,
                'answer' => $answer ? $answer->name : "တောင်းပန်ပါတယ်၊ မင်းရဲ့မေးခွန်းကို ငါနားမလည်ဘူး။"
            ]);
        }
    }

    public function delete_topic(Request $request){
        $history_topic = HistoryTopic::where('id', $request->topic_id)->first();
        $history_topic_count = HistoryTopic::where('history_date_id', $history_topic->history_date_id)->count();
        if ($history_topic_count == 1) {
            HistoryDate::where('id', $history_topic->history_date_id)->delete();
        } else {
            HistoryTopic::where('id', $request->topic_id)->delete();
        }
        return to_route('dashboard');
    }

    public function update_topic(Request $request){
        HistoryTopic::where('id', $request->topic_id)->update([
            'topics' => $request->topic_name,
        ]);

        return to_route('dashboard');
    }
}
