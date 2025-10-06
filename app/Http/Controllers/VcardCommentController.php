<?php

namespace App\Http\Controllers;

use App\Models\VcardComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VcardCommentController extends Controller
{
    /**
     * Store a new comment.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'vcard_id' => 'required|exists:vcards,id', // Ensure vcard_id exists in vcards table
            'comment' => 'required|string|max:255',
        ]);

        try {
            // Save the comment to the database
            $comment = VcardComment::create([
                'vcard_id' => $request->vcard_id,
                'comment' => $request->comment,
            ]);

            // Return success response
            return response()->json([
                'message' => 'Comment added successfully!',
                'data' => $comment,
            ], 200);
        } catch (\Exception $e) {
            // Log any errors for debugging
            Log::error('Error adding comment: ' . $e->getMessage());

            return response()->json([
                'error' => 'Failed to save comment.',
            ], 500);
        }
    }

    /**
     * Retrieve comments for a specific vCard.
     *
     * @param $vcardId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getComments($vcardId)
    {
        try {
            $comments = VcardComment::where('vcard_id', $vcardId)->latest()->get();

            return response()->json([
                'message' => 'Comments retrieved successfully!',
                'data' => $comments,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error fetching comments: ' . $e->getMessage());

            return response()->json([
                'error' => 'Failed to retrieve comments.',
            ], 500);
        }
    }
}
