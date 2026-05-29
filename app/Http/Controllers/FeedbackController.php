<?php

namespace App\Http\Controllers;   // must match folder path

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        return Feedback::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        return Feedback::create($validated);
    }

    public function show($id)
    {
        return Feedback::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $feedback = Feedback::findOrFail($id);

        $validated = $request->validate([
            'customer_name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email',
            'message' => 'sometimes|string',
        ]);

        $feedback->update($validated);
        return $feedback;
    }

    public function destroy($id)
    {
        Feedback::destroy($id);
        return response()->json(['message' => 'Feedback deleted']);
    }
}
