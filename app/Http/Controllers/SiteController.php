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

        return back()->with('success', 'Thanks! Hearthlane will follow up within one business day.');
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
            'country-loaf' => [
                'title' => 'Country Loaf',
                'summary' => 'Naturally leavened country boules with open crumb.',
                'body' => 'Hearthlane tracks preferment age and bake slot so each country loaf lands with consistent crust.',
                'image' => 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=1600&q=80',
            ],
            'baguette' => [
                'title' => 'Daily Baguettes',
                'summary' => 'Same-day baguettes for counter and cafe sandwiches.',
                'body' => 'Baguette runs are timed to morning cafe loads so crumb stays fresh for lunch service.',
                'image' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1600&q=80',
            ],
            'seeded-batard' => [
                'title' => 'Seeded Batard',
                'summary' => 'Sesame and seed mixes for toast and cheese boards.',
                'body' => 'Seeded batards include mix notes so allergen-aware guests know what is in the crust.',
                'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1600&q=80',
            ],
            'focaccia-tray' => [
                'title' => 'Focaccia Tray',
                'summary' => 'Herb focaccia trays for catering and cafe slices.',
                'body' => 'Trays bake on reserved deck space with topping notes attached to the order.',
                'image' => 'https://images.unsplash.com/photo-1608198399988-341f712c3711?auto=format&fit=crop&w=1600&q=80',
            ],
            'cafe-wholesale' => [
                'title' => 'Cafe Wholesale Pack',
                'summary' => 'Pre-dawn loaf bags for Portland cafes.',
                'body' => 'Wholesale tickets list loaf mix, bag count, and dock contact for each stop.',
                'image' => 'https://images.unsplash.com/photo-1586444248902-2f64eddc13df?auto=format&fit=crop&w=1600&q=80',
            ],
            'bread-club' => [
                'title' => 'Weekly Bread Club',
                'summary' => 'Subscription loaves held for Division Street pickup.',
                'body' => 'Clubs keep bake planning steady so regulars get variety without oven chaos.',
                'image' => 'https://images.unsplash.com/photo-1517433670267-08bbd4be890f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
