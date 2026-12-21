<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Service;
use App\Models\Program;
use App\Models\Faq;
use App\Models\Gallery;

class SearchController extends Controller
{
    /**
     * Provide typeahead suggestions across site resources.
     */
    public function suggest(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
        $results = [];

        // Blog posts
        $posts = Post::where('status', 'published')
            ->where(function ($query) use ($like) {
                $query->where('title', 'LIKE', $like)
                      ->orWhere('content', 'LIKE', $like)
                      ->orWhere('excerpt', 'LIKE', $like)
                      ->orWhere('meta_keywords', 'LIKE', $like);
            })
            ->latest('published_at')
            ->limit(5)
            ->get(['title', 'slug', 'excerpt']);
        foreach ($posts as $post) {
            $results[] = [
                'title' => $post->title,
                'url' => route('blog.show', $post->slug),
                'type' => 'Blog Post',
                'snippet' => $post->excerpt,
            ];
        }

        // Services
        $services = Service::active()
            ->where(function ($query) use ($like) {
                $query->where('title', 'LIKE', $like)
                      ->orWhere('short_description', 'LIKE', $like)
                      ->orWhere('description', 'LIKE', $like);
            })
            ->ordered()
            ->limit(5)
            ->get(['title', 'slug', 'short_description']);
        foreach ($services as $service) {
            $results[] = [
                'title' => $service->title,
                'url' => route('services.show', $service->slug),
                'type' => 'Service',
                'snippet' => $service->short_description,
            ];
        }

        // Programs
        $programs = Program::active()
            ->where(function ($query) use ($like) {
                $query->where('title', 'LIKE', $like)
                      ->orWhere('short_description', 'LIKE', $like)
                      ->orWhere('description', 'LIKE', $like);
            })
            ->orderBy('sort_order')
            ->latest('start_date')
            ->limit(5)
            ->get(['title', 'slug', 'short_description']);
        foreach ($programs as $program) {
            $results[] = [
                'title' => $program->title,
                'url' => route('programs.show', $program->slug),
                'type' => 'Program',
                'snippet' => $program->short_description,
            ];
        }

        // FAQs
        $faqs = Faq::active()
            ->where('question', 'LIKE', $like)
            ->ordered()
            ->limit(5)
            ->get(['id', 'question']);
        foreach ($faqs as $faq) {
            $results[] = [
                'title' => $faq->question,
                'url' => route('faqs.index', ['search' => $q]),
                'type' => 'FAQ',
                'snippet' => null,
            ];
        }

        // Gallery
        $galleries = Gallery::active()
            ->where(function ($query) use ($like) {
                $query->where('title', 'LIKE', $like)
                      ->orWhere('caption', 'LIKE', $like)
                      ->orWhere('description', 'LIKE', $like);
            })
            ->ordered()
            ->limit(5)
            ->get(['title', 'slug', 'caption']);
        foreach ($galleries as $g) {
            $results[] = [
                'title' => $g->title,
                'url' => route('gallery'),
                'type' => 'Gallery',
                'snippet' => $g->caption,
            ];
        }

        // Static pages and sections
        $staticPages = [
            ['title' => 'About Us', 'url' => route('about'), 'keywords' => ['about', 'team', 'mission']],
            ['title' => 'Services', 'url' => route('services.index'), 'keywords' => ['services', 'offerings']],
            ['title' => 'Programs', 'url' => route('programs.index'), 'keywords' => ['programs', 'training']],
            ['title' => 'Events', 'url' => route('events'), 'keywords' => ['events', 'upcoming', 'past']],
            ['title' => 'Gallery', 'url' => route('gallery'), 'keywords' => ['gallery', 'photos', 'pictures']],
            ['title' => 'Portfolio', 'url' => route('portfolio.index'), 'keywords' => ['portfolio', 'projects']],
            ['title' => 'Blog', 'url' => route('blog.index'), 'keywords' => ['blog', 'posts']],
            ['title' => 'Contact', 'url' => route('contact'), 'keywords' => ['contact', 'address']],
        ];
        foreach ($staticPages as $page) {
            if (stripos($page['title'], $q) !== false || collect($page['keywords'])->contains(fn($kw) => stripos($kw, $q) !== false)) {
                $results[] = [
                    'title' => $page['title'],
                    'url' => $page['url'],
                    'type' => 'Page',
                    'snippet' => null,
                ];
            }
        }

        // Limit overall suggestions to avoid overflow
        $results = array_slice($results, 0, 20);

        return response()->json(['results' => $results]);
    }
}

