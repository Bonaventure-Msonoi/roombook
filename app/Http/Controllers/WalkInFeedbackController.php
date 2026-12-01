<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeclineWalkInSurveyRequest;
use App\Http\Requests\StoreWalkInFeedbackRequest;
use App\Models\WalkInFeedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WalkInFeedbackController extends Controller
{
    public function create(): View
    {
        return view('walk-in.feedback', [
            'defaultVisitedAt' => now()->format('Y-m-d\TH:i'),
            'satisfactionOptions' => WalkInFeedback::SATISFACTION_LABELS,
            'satisfactionEmojis' => WalkInFeedback::SATISFACTION_EMOJIS,
        ]);
    }

    public function decline(DeclineWalkInSurveyRequest $request): RedirectResponse
    {
        WalkInFeedback::create([
            'client_name' => $request->string('client_name')->trim(),
            'client_email' => $request->string('client_email')->trim(),
            'client_phone' => $request->string('client_phone')->trim(),
            'visited_at' => $request->date('visited_at'),
            'survey_completed' => false,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('walk-in.feedback.create')
            ->with('feedback_declined', true);
    }

    public function store(StoreWalkInFeedbackRequest $request): RedirectResponse
    {
        WalkInFeedback::create([
            'client_name' => $request->string('client_name')->trim(),
            'client_email' => $request->string('client_email')->trim(),
            'client_phone' => $request->string('client_phone')->trim(),
            'visited_at' => $request->date('visited_at'),
            'survey_completed' => true,
            'recommend_score' => $request->integer('recommend_score'),
            'rating_reason' => $request->filled('rating_reason')
                ? $request->string('rating_reason')->trim()
                : null,
            'satisfaction_level' => $request->integer('satisfaction_level'),
            'improvement_suggestions' => $request->filled('improvement_suggestions')
                ? $request->string('improvement_suggestions')->trim()
                : null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('walk-in.feedback.create')
            ->with('feedback_submitted', true);
    }
}