<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    //
     public function index() {
        $feedbacks = Feedback::all();
        return view('admin.feedback.index', compact('feedbacks'));
    }

    public function updateStatus(Request $request, $id)
{
    // 1. Find the feedback or fail
    $feedback = Feedback::findOrFail($id);

    // 2. Update the status from the form dropdown
    $feedback->update([
        'status' => $request->status
    ]);

    // 3. Redirect back with a success message
    return redirect()->back()->with('success', 'Status updated successfully!');
}
}
