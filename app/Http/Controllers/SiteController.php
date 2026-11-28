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

        return back()->with('success', 'Thanks! Ironrift will follow up within one business day.');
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
            'class-wod' => [
                'title' => 'Class WOD',
                'summary' => 'Coached group workouts with capacity caps.',
                'body' => 'Ironrift WODs publish movements and barbell needs before athletes arrive.',
                'image' => 'https://images.unsplash.com/photo-1517963879433-6ad2b056d944?auto=format&fit=crop&w=1600&q=80',
            ],
            'open-gym' => [
                'title' => 'Open Gym',
                'summary' => 'Supervised self-directed blocks.',
                'body' => 'Open gym hours require active membership or drop-in.',
                'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1600&q=80',
            ],
            'fundamentals' => [
                'title' => 'Fundamentals',
                'summary' => 'Onboarding series for new athletes.',
                'body' => 'Fundamentals unlock class WODs after skill checks.',
                'image' => 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80',
            ],
            'personal-programming' => [
                'title' => 'Personal Programming',
                'summary' => 'Custom cycles for competition prep.',
                'body' => 'Programming includes check-ins logged in the ERP.',
                'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1600&q=80',
            ],
            'drop-in' => [
                'title' => 'Drop-In',
                'summary' => 'Visitor day rates with waiver and intro.',
                'body' => 'Drop-ins get a coach intro and equipment orientation.',
                'image' => 'https://images.unsplash.com/photo-1599058945522-28d584b6f14f?auto=format&fit=crop&w=1600&q=80',
            ],
            'youth-strength' => [
                'title' => 'Youth Strength',
                'summary' => 'Ages 12–16 strength and gymnastics basics.',
                'body' => 'Youth blocks track attendance and parental waivers.',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
