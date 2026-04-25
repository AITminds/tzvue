<?php

namespace App\Http\Controllers;

use App\Factories\FeedbackSaveFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'appeal' => ['required', 'string'],
            'target' => ['required', 'in:database,email'],
        ]);

        $savedFeedback = FeedbackSaveFactory::make($validated['target'])->save($validated);

        return response()->json([
            'message' => 'Feedback received successfully.',
            'data' => $savedFeedback,
        ]);
    }
}
