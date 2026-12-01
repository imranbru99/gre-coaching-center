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

        return back()->with('success', 'Thanks! Quantgrove will follow up within one business day.');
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
            'gre-baseline-diagnostic' => [
                'title' => 'GRE Baseline Diagnostic',
                'summary' => 'GRE Baseline Diagnostic with ERP-tracked enrollments.',
                'body' => 'Quantgrove gre baseline diagnostic desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80',
            ],
            'quant-foundations-track' => [
                'title' => 'Quant Foundations Track',
                'summary' => 'Quant Foundations Track with ERP-tracked enrollments.',
                'body' => 'Quantgrove quant foundations track desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=1600&q=80',
            ],
            'verbal-strategy-cohort' => [
                'title' => 'Verbal Strategy Cohort',
                'summary' => 'Verbal Strategy Cohort with ERP-tracked enrollments.',
                'body' => 'Quantgrove verbal strategy cohort desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80',
            ],
            'adaptive-drill-pack' => [
                'title' => 'Adaptive Drill Pack',
                'summary' => 'Adaptive Drill Pack with ERP-tracked enrollments.',
                'body' => 'Quantgrove adaptive drill pack desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80',
            ],
            'full-length-mock-lab' => [
                'title' => 'Full-Length Mock Lab',
                'summary' => 'Full-Length Mock Lab with ERP-tracked enrollments.',
                'body' => 'Quantgrove full-length mock lab desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80',
            ],
            'grad-school-app-planning' => [
                'title' => 'Grad School App Planning',
                'summary' => 'Grad School App Planning with ERP-tracked enrollments.',
                'body' => 'Quantgrove grad school app planning desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
