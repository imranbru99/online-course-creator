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

        return back()->with('success', 'Thanks! Lumenpath will follow up within one business day.');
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
            'curriculum-design' => [
                'title' => 'Curriculum Design',
                'summary' => 'Outcome maps, module outlines, and assessment plans.',
                'body' => 'Lumenpath freezes learning outcomes early so production and marketing do not rewrite the course mid-shoot.',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80',
            ],
            'video-production-pack' => [
                'title' => 'Video Production Pack',
                'summary' => 'Script, shoot, edit, and caption packages for module drops.',
                'body' => 'Production packs log shot lists and asset folders on the engagement so rewrites stay billed.',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80',
            ],
            'cohort-launch' => [
                'title' => 'Cohort Launch',
                'summary' => 'Waitlist, kickoff, community rituals, and office-hour slots.',
                'body' => 'Cohort jobs track seat caps and kickoff dates so support is not improvising on day one.',
                'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80',
            ],
            'membership-funnel' => [
                'title' => 'Membership Funnel',
                'summary' => 'Evergreen drip paths with offer pages and onboarding sequences.',
                'body' => 'Membership builds keep content gates and invoices aligned with the same student record.',
                'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1600&q=80',
            ],
            'student-success-retainer' => [
                'title' => 'Student Success Retainer',
                'summary' => 'Office hours, progress check-ins, and ticket triage on retainer hours.',
                'body' => 'Success retainers log coaching time against the course so creators see support load, not mystery DMs.',
                'image' => 'https://images.unsplash.com/photo-1588196749598-78bd1ebae6d0?auto=format&fit=crop&w=1600&q=80',
            ],
            'course-audit' => [
                'title' => 'Course Audit',
                'summary' => 'Completion funnel review with rewrite priorities.',
                'body' => 'Audits document drop-off points before the next cohort rebuild.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
