<?php

namespace App\Http\Controllers;

use App\Models\TestimonialComment;
use App\Models\Vcard;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class TestimonialCommentController extends Controller
{
    public function store(Request $request, Vcard $vcard): JsonResponse
    {
        \Log::info('Received request data:', $request->all()); // ✅ Log request data
    
        $validator = Validator::make($request->all(), [
            'comment' => 'required|string|min:2|max:500',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
    
        $testimonialComment = TestimonialComment::create([
            'vcard_id' => $vcard->id,
            'name' => $vcard->name, // ✅ Store vcard name in 'name' column
            'comment' => $request->comment,
        ]);
    
        \Log::info('Comment saved:', $testimonialComment->toArray()); // ✅ Log saved data
    
        return response()->json(['message' => __('messages.placeholder.comment_added')]);
    }
    
    

    public function index(Vcard $vcard): JsonResponse
    {
        $comments = TestimonialComment::where('vcard_id', $vcard->id)->latest()->get();
        return response()->json($comments);
    }
}
