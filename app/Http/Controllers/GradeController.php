<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(?Subject $subject = null): View
    {
        if ($subject && $subject->exists) {
            $subject = Auth::user()->subjects()->findOrFail($subject->id);
        }

        $grades = Auth::user()->grades()->with('subject');

        if ($subject) {
            $grades->where('subject_id', $subject->id);
        }

        $grades = $grades->latest()->get();
        $subjects = Auth::user()->subjects()->orderBy('name')->get();

        return view('grades.index', compact('grades', 'subjects', 'subject'));
    }

    public function create(?Subject $subject = null): View
    {
        $subjects = Auth::user()->subjects()->orderBy('name')->get();

        if ($subject && $subject->exists) {
            $subject = $subjects->firstWhere('id', $subject->id) ?? abort(404);
        }

        return view('grades.create', compact('subjects', 'subject'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'value' => 'required|integer|between:1,10',
            'description' => 'nullable|string|max:255',
            'date' => 'nullable|date',
        ]);

        Auth::user()->subjects()->findOrFail($validated['subject_id'])->grades()->create($validated);

        return redirect()->route('grades.index')->with('success', 'Atzīme pievienota!');
    }

    public function edit(Grade $grade): View
    {
        $grade = $this->userGrade($grade);
        $subjects = Auth::user()->subjects()->orderBy('name')->get();

        return view('grades.edit', compact('grade', 'subjects'));
    }

    public function update(Request $request, Grade $grade): RedirectResponse
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'value' => 'required|integer|between:1,10',
            'description' => 'nullable|string|max:255',
            'date' => 'nullable|date',
        ]);

        Auth::user()->subjects()->findOrFail($validated['subject_id']);
        $this->userGrade($grade)->update($validated);

        return redirect()->route('grades.index')->with('success', 'Atzīme atjaunināta!');
    }

    public function destroy(Grade $grade): RedirectResponse
    {
        $this->userGrade($grade)->delete();

        return redirect()->route('grades.index')->with('success', 'Atzīme dzēsta!');
    }

    private function userGrade(Grade $grade): Grade
    {
        return Auth::user()->grades()->findOrFail($grade->id);
    }
}
