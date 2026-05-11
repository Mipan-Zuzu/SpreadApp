<?php

namespace App\Http\Controllers;

use App\Models\Authentication;
use App\Models\Note;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index(string $userId): JsonResponse
    {
        $email = request()->query('email');
        if (!is_string($email) || $email === '') {
            return response()->json(['message' => 'Email is required.'], 422);
        }

        $auth = Authentication::query()->where('email', $email)->first();
        if (!$auth) {
            return response()->json([]);
        }

        $notes = Note::query()
            ->where('authentication_id', $auth->id)
            ->where('user_id', $userId)
            ->orderBy('scheduled_at')
            ->get();

        return response()->json($notes);
    }

    public function store(Request $request, string $userId): JsonResponse
    {
        $payload = $request->validate([
            'email' => ['required', 'email:rfc'],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'scheduled_at' => ['nullable', 'date'],
            'color' => ['nullable', 'string', 'max:30'],
        ]);

        $auth = Authentication::query()->firstOrCreate([
            'email' => strtolower($payload['email']),
        ]);

        $note = Note::create([
            'authentication_id' => $auth->id,
            'user_id' => $userId,
            'title' => $payload['title'],
            'body' => $payload['body'] ?? '',
            'scheduled_at' => isset($payload['scheduled_at'])
                ? Carbon::parse($payload['scheduled_at'])->timezone(config('app.timezone'))
                : null,
            'color' => $payload['color'] ?? 'blue',
        ]);

        return response()->json($note->fresh(), 201);
    }

    public function update(Request $request, string $userId, Note $note): JsonResponse
    {
        if ($note->user_id !== $userId) {
            abort(404);
        }

        $payload = $request->validate([
            'email' => ['required', 'email:rfc'],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'scheduled_at' => ['nullable', 'date'],
            'color' => ['nullable', 'string', 'max:30'],
        ]);

        $auth = Authentication::query()->where('email', strtolower($payload['email']))->first();
        if (!$auth || $note->authentication_id !== $auth->id) {
            abort(404);
        }

        $note->update([
            'title' => $payload['title'],
            'body' => $payload['body'] ?? '',
            'scheduled_at' => isset($payload['scheduled_at'])
                ? Carbon::parse($payload['scheduled_at'])->timezone(config('app.timezone'))
                : null,
            'color' => $payload['color'] ?? 'blue',
        ]);

        return response()->json($note->fresh());
    }

    public function destroy(Request $request, string $userId, Note $note): JsonResponse
    {
        if ($note->user_id !== $userId) {
            abort(404);
        }

        $payload = $request->validate([
            'email' => ['required', 'email:rfc'],
        ]);

        $auth = Authentication::query()->where('email', strtolower($payload['email']))->first();
        if (!$auth || $note->authentication_id !== $auth->id) {
            abort(404);
        }

        $note->delete();

        return response()->json(['success' => true]);
    }
}
