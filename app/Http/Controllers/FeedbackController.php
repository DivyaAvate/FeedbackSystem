<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use Illuminate\Support\Facades\Auth; // Best practice to use the full namespace

class FeedbackController extends Controller
{
    //
    public function create() {
        return view('feedback.create');
    }

    public function store(Request $request) {
        $request->validate([
            'subject' => 'required|min:5',
            'message' => 'required|min:10',
        ]);

        Feedback::create([
            'user_id' => Auth::id(),
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return redirect()->route('feedback.create')->with('success', 'Feedback Submitted Successfully!');
    }

    public function index() {
        $feedbacks = Feedback::where('user_id', Auth::id())->get();
        return view('feedback.index', compact('feedbacks'));
    }

    // --- NEW EDIT FUNCTION ---
    public function edit($id)
    {
        // Find the feedback only if it belongs to the logged-in user
        $feedback = Feedback::where('id', $id)
                            ->where('user_id', Auth::id())
                            ->firstOrFail();

        return view('feedback.edit', compact('feedback'));
    }

    // --- NEW UPDATE FUNCTION ---
    public function update(Request $request, $id)
    {
        $request->validate([
            'subject' => 'required|min:5',
            'message' => 'required|min:10',
        ]);

        // Find the feedback only if it belongs to the logged-in user
        $feedback = Feedback::where('id', $id)
                            ->where('user_id', Auth::id())
                            ->firstOrFail();

        $feedback->update([
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return redirect()->route('dashboard')->with('success', 'Feedback Updated Successfully!');
    }
}
