<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function home()
    {
        $feedbacks = Feedback::latest()->take(5)->get(); // show last 5 feedback

        return view('home', compact('feedbacks'));
    }

    public function about()
    {
        return view('about');
    }

    public function create()
    {
        return view('feedback.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string|max:1000',
        ]);

        Feedback::create($validated);

        return redirect()->back()->with('success', 'Feedback submitted successfully!');
    }

    public function index()
    {
        $feedbacks = Feedback::all();
        return view('admin.index', compact('feedbacks'));
    }

    public function edit($id)
    {
        $feedback = Feedback::findOrFail($id);
        return view('admin.edit', compact('feedback'));
    }

    public function update(Request $request, $id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->update($request->all());
        return redirect()->route('feedback.index')->with('success', 'Feedback updated!');
    }

    public function destroy($id)
    {
        Feedback::destroy($id);
        return redirect()->route('feedback.index')->with('success', 'Feedback deleted!');
    }
}
