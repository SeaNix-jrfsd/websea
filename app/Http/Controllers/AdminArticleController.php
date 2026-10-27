<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\PushSubscription;
use App\Services\PushService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class AdminArticleController extends Controller
{
    public const TOPICS = ['Technology', 'Science', 'Psychology', 'Business', 'Philosophy', 'Lifestyle'];
    public const FORMATS = ['Briefing', 'Explainer', 'Analysis', 'Prediction', 'Opinion', 'Story'];

    public function loginForm()
    {
        return session('websea_admin') ? redirect()->route('admin.new') : view('admin.login');
    }

    public function login(Request $request)
    {
        $expected = (string) config('websea.admin_password');

        if ($expected === '') {
            return back()->withErrors(['password' => 'Set WEBSEA_ADMIN_PASSWORD in .env first.']);
        }

        if (! hash_equals($expected, (string) $request->input('password'))) {
            return back()->withErrors(['password' => 'Incorrect password.']);
        }

        $request->session()->regenerate();
        $request->session()->put('websea_admin', true);

        return redirect()->route('admin.new');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('websea_admin');

        return redirect()->route('home');
    }

    public function create()
    {
        return view('admin.new', ['topics' => self::TOPICS, 'formats' => self::FORMATS]);
    }

    public function store(Request $request, PushService $push)
    {
        $data = $request->validate([
            'title' => 'required|string|max:160',
            'topic' => ['required', Rule::in(self::TOPICS)],
            'format' => ['required', Rule::in(self::FORMATS)],
            'excerpt' => 'required|string|max:300',
            'body' => 'required|string',
            'action' => ['required', Rule::in(['publish', 'publish_push'])],
        ]);

        $base = Str::slug($data['title']) ?: 'article';
        $slug = $base;
        for ($i = 2; Article::where('slug', $slug)->exists(); $i++) {
            $slug = $base . '-' . $i;
        }

        $article = Article::create([
            'title' => $data['title'],
            'slug' => $slug,
            'topic' => $data['topic'],
            'format' => $data['format'],
            'excerpt' => $data['excerpt'],
            'body' => $data['body'],
            'read_minutes' => max(1, (int) ceil(str_word_count($data['body']) / 200)),
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => now(),
        ]);

        $message = 'Published “' . $article->title . '”.';

        if ($data['action'] === 'publish_push') {
            $sent = 0;
            $failed = 0;

            try {
                foreach (PushSubscription::all() as $sub) {
                    $ok = $push->sendToSubscription($sub, [
                        'title' => 'WEBSEA 🌊',
                        'body' => $article->title . ' — ' . $article->excerpt,
                        'url' => '/magazine/' . $article->slug,
                        'tag' => 'websea-article-' . $article->id,
                    ]);
                    $ok ? $sent++ : $failed++;
                }
                $message .= " Notification sent to {$sent} device(s)" . ($failed ? ", {$failed} failed." : '.');
            } catch (Throwable $e) {
                report($e);
                $message .= ' The article is live, but sending the notification failed. Check the log.';
            }
        }

        return redirect()->route('admin.new')->with('status', $message);
    }
}
