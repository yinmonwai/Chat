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
    // Helper function to calculate relevance
    protected function calculateRelevance($categoryName, $userInput)
    {
            /* similar text method */
        similar_text($categoryName, $userInput, $percent);
        return $percent;

            /* cosine similarity */
        // $tokens1 = explode(' ', $categoryName);
        // $tokens2 = explode(' ', $userInput);

        // $vector1 = array_count_values($tokens1);
        // $vector2 = array_count_values($tokens2);

        // $dotProduct = 0;
        // $magnitude1 = 0;
        // $magnitude2 = 0;

        // foreach ($vector1 as $term => $count) {
        //     $dotProduct += $count * ($vector2[$term] ?? 0);
        //     $magnitude1 += $count * $count;
        // }

        // foreach ($vector2 as $term => $count) {
        //     $magnitude2 += $count * $count;
        // }

        // $magnitude1 = sqrt($magnitude1);
        // $magnitude2 = sqrt($magnitude2);

        // if ($magnitude1 == 0 || $magnitude2 == 0) {
        //     return 0; // Handle division by zero
        // }

        // return $dotProduct / ($magnitude1 * $magnitude2);

            /* levenshtein similarity */
        // $distance = levenshtein($categoryName, $userInput);
        // $max_length = max(strlen($categoryName), strlen($userInput));
        // $similarity = 1 - ($distance / $max_length);
        // return $similarity * 100; // return similarity as a percentage

            /* Jaccard Similarity */
        // $set1 = array_flip(explode(' ', $categoryName));
        // $set2 = array_flip(explode(' ', $userInput));

        // $intersection = count(array_intersect_key($set1, $set2));
        // $union = count($set1) + count($set2) - $intersection;

        // if ($union == 0) {
        //     return 0; // Handle division by zero
        // }

        // return $intersection / $union;
    }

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

        $userInput = $request->message;

        $answers = Answer::with(['parent_category', 'child_category', 'sub_category'])
                    ->where(function ($query) use ($userInput) {
                        $query->whereHas('parent_category', function ($query) use ($userInput) {
                            $query->whereRaw("MATCH(name) AGAINST(? IN NATURAL LANGUAGE MODE) > 0", [$userInput]);
                        })
                        ->WhereHas('child_category', function ($query) use ($userInput) {
                            $query->whereRaw("MATCH(name) AGAINST(? IN NATURAL LANGUAGE MODE) > 0", [$userInput]);
                        })
                        ->WhereHas('sub_category', function ($query) use ($userInput) {
                            $query->whereRaw("MATCH(name) AGAINST(? IN NATURAL LANGUAGE MODE) > 0", [$userInput]);
                        });
                    })
                    ->get();

        // Calculate relevance score
        $answers = $answers->map(function($answer) use ($userInput) {
            $relevanceScore = 0;

            if ($answer->parent_category) {
                $relevanceScore += $this->calculateRelevance($answer->parent_category->name, $userInput);
            }
            if ($answer->child_category) {
                $relevanceScore += $this->calculateRelevance($answer->child_category->name, $userInput);
            }
            if ($answer->sub_category) {
                $relevanceScore += $this->calculateRelevance($answer->sub_category->name, $userInput);
            }

            $answer->relevance_score = $relevanceScore;
            return $answer;
        });

        // Sort by relevance score
        $answers = $answers->sortByDesc('relevance_score');

        // Get the first answer
        $answer = $answers->first();

        // dd($answers);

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
