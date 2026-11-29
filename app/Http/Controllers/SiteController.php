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

        return back()->with('success', 'Thanks! Shutterquay will follow up within one business day.');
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
            'intake-brief' => [
                'title' => 'Intake Brief',
                'summary' => 'Genres, skill band, and light goals.',
                'body' => 'Shutterquay stores mentor windows and the first critique hold on one board.',
                'image' => 'https://images.unsplash.com/photo-1452587925148-ce544e77eef1?auto=format&fit=crop&w=1600&q=80',
            ],
            'mentor-match-desk' => [
                'title' => 'Mentor Match Desk',
                'summary' => 'Instructors sequenced for the circuit.',
                'body' => 'Match jobs publish shoot times and protocol notes.',
                'image' => 'https://images.unsplash.com/photo-1492693422560-2217c75128bf?auto=format&fit=crop&w=1600&q=80',
            ],
            'workshop-itinerary' => [
                'title' => 'Workshop Itinerary',
                'summary' => 'Days sequenced by critique pace.',
                'body' => 'Workshop jobs store light notes and schedule backups.',
                'image' => 'https://images.unsplash.com/photo-1493863641943-9b698ee4e4e0?auto=format&fit=crop&w=1600&q=80',
            ],
            'gear-packet' => [
                'title' => 'Gear Packet',
                'summary' => 'Kits, lenses, and handoffs.',
                'body' => 'Gear jobs publish delivery windows and inventory credits.',
                'image' => 'https://images.unsplash.com/photo-1506157786151-b37430bbf66b?auto=format&fit=crop&w=1600&q=80',
            ],
            'critique-lodging' => [
                'title' => 'Critique Lodging',
                'summary' => 'Hotel and mentor windows.',
                'body' => 'Lodging jobs attach maps and quiet-room holds.',
                'image' => 'https://images.unsplash.com/photo-1488459716781-31db52582fe9?auto=format&fit=crop&w=1600&q=80',
            ],
            'travel-week-support' => [
                'title' => 'Travel-Week Support',
                'summary' => 'Day-of changes with status boards.',
                'body' => 'Support jobs flag urgency and the next operator callback.',
                'image' => 'https://images.unsplash.com/photo-1488900128323-21503983a07e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
