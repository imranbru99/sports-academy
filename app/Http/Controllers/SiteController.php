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

        return back()->with('success', 'Thanks! Arenapeak will follow up within one business day.');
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
            'arena-training-tour' => [
                'title' => 'Arena & Training Tour',
                'summary' => 'Arena & Training Tour intake with ERP tracking.',
                'body' => 'Arenapeak arena & training tour desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1600&q=80',
            ],
            'athlete-academy-enrollment' => [
                'title' => 'Athlete Academy Enrollment',
                'summary' => 'Athlete Academy Enrollment intake with ERP tracking.',
                'body' => 'Arenapeak athlete academy enrollment desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1461897237936-1d37d5ac5c95?auto=format&fit=crop&w=1600&q=80',
            ],
            'strength-conditioning-block' => [
                'title' => 'Strength & Conditioning Block',
                'summary' => 'Strength & Conditioning Block intake with ERP tracking.',
                'body' => 'Arenapeak strength & conditioning block desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1517644539941-c7cc4a5c9e03?auto=format&fit=crop&w=1600&q=80',
            ],
            'parent-coach-conference' => [
                'title' => 'Parent Coach Conference',
                'summary' => 'Parent Coach Conference intake with ERP tracking.',
                'body' => 'Arenapeak parent coach conference desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'recovery-sports-science-lab' => [
                'title' => 'Recovery & Sports Science Lab',
                'summary' => 'Recovery & Sports Science Lab intake with ERP tracking.',
                'body' => 'Arenapeak recovery & sports science lab desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1534438327276-14e5d6d05d48?auto=format&fit=crop&w=1600&q=80',
            ],
            'summer-elite-camp' => [
                'title' => 'Summer Elite Camp',
                'summary' => 'Summer Elite Camp intake with ERP tracking.',
                'body' => 'Arenapeak summer elite camp desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1546519633-9e8836e25f98?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
