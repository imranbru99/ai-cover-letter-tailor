<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function workspace(): View
    {
        return view('pages.workspace');
    }

    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! RidgeAiDeck will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'ai-cover-letter-tailor-workspace' => [
                'title' => 'AI Cover Letter Tailor Workspace',
                'summary' => 'Primary visual tool screen with guided steps.',
                'body' => 'RidgeAiDeck keeps AI Cover Letter Tailor work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=80',
            ],
            'ai-cover-letter-tailor-batch' => [
                'title' => 'Batch Queue',
                'summary' => 'Stack multiple jobs and watch progress.',
                'body' => 'RidgeAiDeck keeps AI Cover Letter Tailor work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1504639725590-34d0984388bd?auto=format&fit=crop&w=1200&q=80',
            ],
            'ai-cover-letter-tailor-presets' => [
                'title' => 'Presets Library',
                'summary' => 'Saved defaults for repeatable outcomes.',
                'body' => 'RidgeAiDeck keeps AI Cover Letter Tailor work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
            ],
            'ai-cover-letter-tailor-export' => [
                'title' => 'Export Center',
                'summary' => 'Download, share links, and retention windows.',
                'body' => 'RidgeAiDeck keeps AI Cover Letter Tailor work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80',
            ],
            'ai-cover-letter-tailor-analytics' => [
                'title' => 'Usage Analytics',
                'summary' => 'Admin overview metrics for every run.',
                'body' => 'RidgeAiDeck keeps AI Cover Letter Tailor work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=1400&q=80',
            ],
            'ai-cover-letter-tailor-support' => [
                'title' => 'Guided Support',
                'summary' => 'KB articles and AI FAQ for common blockers.',
                'body' => 'RidgeAiDeck keeps AI Cover Letter Tailor work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1400&q=80',
            ],
        ];
    }
}
