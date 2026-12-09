<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $semesterFilter = $request->query('semester', 'all');

        $query = Auth::user()->subjects()->with('grades')->orderBy('name');
        if ($semesterFilter !== 'all' && in_array($semesterFilter, ['whole_year', '1', '2'], true)) {
            $query->where('semester', $semesterFilter);
        } else {
            $semesterFilter = 'all';
        }

        $subjects = $query->get();

        $summary = $subjects->map(function ($subject) {
            $average = $subject->average();
            $willPass = $subject->willPass();

            return (object) [
                'subject' => $subject,
                'grades' => $subject->grades,
                'average' => $average,
                'willPass' => $willPass,
                'needs' => $this->calculateNeeded($subject),
            ];
        });

        $stats = (object) [
            'subjectCount' => $subjects->count(),
            'gradeCount' => $subjects->sum(fn ($s) => $s->grades->count()),
            'overallAverage' => $this->overallAverage($subjects),
            'passingCount' => $summary->filter(fn ($s) => $s->willPass === true)->count(),
            'failingCount' => $summary->filter(fn ($s) => $s->willPass === false)->count(),
        ];

        return view('dashboard', compact('summary', 'subjects', 'stats', 'semesterFilter'));
    }

    private function overallAverage($subjects): ?float
    {
        $allGrades = $subjects->flatMap(fn ($s) => $s->grades);
        if ($allGrades->isEmpty()) {
            return null;
        }

        return round($allGrades->avg(fn ($g) => (float) $g->value), 2);
    }

    public function calculator(Request $request): View
    {
        $subjects = Auth::user()->subjects()->with('grades')->orderBy('name')->get();

        $validated = $request->validate([
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'what_if_value' => ['nullable', 'integer', 'between:1,10'],
        ]);

        $whatIfGrades = [];
        $whatIfAverage = null;

        if ($request->filled('subject_id') && $request->filled('what_if_value')) {
            $subject = Auth::user()->subjects()->with('grades')->findOrFail($validated['subject_id']);
            $whatIfGrades = $subject->grades->toArray();
            $whatIfGrades[] = [
                'value' => (int) $validated['what_if_value'],
                'description' => '(simulācija)',
            ];

            $whatIfAverage = round(
                collect($whatIfGrades)->avg(fn ($g) => (float) $g['value']),
                2,
            );
        }

        return view('calculator', compact('subjects', 'whatIfGrades', 'whatIfAverage'));
    }

    private function calculateNeeded(Subject $subject): ?float
    {
        if ($subject->grades->isEmpty()) {
            return null;
        }

        $gradeCount = $subject->grades->count();
        $gradeSum = $subject->grades->sum(fn ($g) => (float) $g->value);
        $needed = $subject->passing_grade * ($gradeCount + 1) - $gradeSum;

        return round($needed, 2);
    }
}
