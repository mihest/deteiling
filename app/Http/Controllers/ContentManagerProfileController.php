<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class ContentManagerProfileController extends Controller
{
    public function overview()
    {
        $moderationReviews = Feedback::with(['order.auto.user', 'order.auto.model.brand'])
            ->whereNull('date_public')
            ->whereNull('cause')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $moderationCount = Feedback::whereNull('date_public')->whereNull('cause')->count();

        return view('profile.content-manager.overview', [
            'moderationCount'   => $moderationCount,
            'moderationReviews' => $moderationReviews,
        ]);
    }

    public function news()
    {
        return view('profile.content-manager.news');
    }

    public function portfolio()
    {
        return view('profile.content-manager.portfolio');
    }

    public function reviews()
    {
        $all = Feedback::with(['order.auto.user', 'order.auto.model.brand'])
            ->orderByDesc('created_at')
            ->get();

        $moderation = $all->filter(fn ($f) => $f->date_public === null && $f->cause === null)->values();
        $published = $all->filter(fn ($f) => $f->date_public !== null && $f->cause === null)->values();
        $rejected = $all->filter(fn ($f) => $f->cause !== null)->values();

        return view('profile.content-manager.reviews', compact('moderation', 'published', 'rejected'));
    }

    public function approveReview(Feedback $feedback)
    {
        $feedback->date_public = now()->toDateTimeString();
        $feedback->cause = null;
        $feedback->moderated_by_user_id = auth()->id();
        $feedback->save();

        $feedback->load(['order.auto.user']);
        $user = $feedback->order->auto->user ?? null;
        $author = $user ? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) : 'Клиент';
        $orderNum = $feedback->order ? '#' . $feedback->order->id : '';

        return response()->json([
            'success' => true,
            'message' => 'Отзыв опубликован',
            'feedback' => [
                'id'          => $feedback->id,
                'author'      => $author,
                'created_at'  => $feedback->created_at->format('d.m.Y H:i'),
                'date_public' => $feedback->date_public ? \Carbon\Carbon::parse($feedback->date_public)->format('d.m.Y') : '',
                'rating'      => $feedback->rating,
                'text'        => $feedback->text,
                'order_num'   => $orderNum,
            ],
        ]);
    }

    public function rejectReview(Request $request, Feedback $feedback)
    {
        $data = $request->validate([
            'cause'   => ['required', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        $causeLabels = [
            'inappropriate_language' => 'Некорректные выражения',
            'false_information'     => 'Недостоверная информация',
            'advertising'           => 'Рекламный характер',
            'spam'                  => 'Спам',
            'other'                 => 'Другая причина',
        ];

        $feedback->cause = $data['cause'];
        $feedback->rejection_message = $data['message'] ?? null;
        $feedback->date_public = null;
        $feedback->moderated_by_user_id = auth()->id();
        $feedback->save();

        $feedback->load(['order.auto.user']);
        $user = $feedback->order->auto->user ?? null;
        $author = $user ? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) : 'Клиент';
        $orderNum = $feedback->order ? '#' . $feedback->order->id : '';
        $causeLabel = $causeLabels[$feedback->cause] ?? $feedback->cause;

        return response()->json([
            'success' => true,
            'message' => 'Отзыв отклонён',
            'feedback' => [
                'id'          => $feedback->id,
                'author'      => $author,
                'created_at'  => $feedback->created_at->format('d.m.Y H:i'),
                'rating'      => $feedback->rating,
                'text'        => $feedback->text,
                'order_num'   => $orderNum,
                'cause'       => $feedback->cause,
                'cause_label'  => $causeLabel,
            ],
        ]);
    }

    public function services()
    {
        return view('profile.content-manager.services');
    }

    public function contacts()
    {
        return view('profile.content-manager.contacts');
    }

    public function advantages()
    {
        return view('profile.content-manager.advantages');
    }

    public function settings()
    {
        return view('profile.content-manager.settings');
    }
}
