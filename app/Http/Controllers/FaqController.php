<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FaqController extends Controller
{
    /**
     * Display a listing of FAQs
     */
    public function index(Request $request)
    {
        $query = Faq::active();

        // Search functionality
        if ($request->filled('search')) {
            $query->where('question', 'like', '%' . $request->search . '%')
                  ->orWhere('answer', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        $faqs = $query->ordered()->paginate(12);
        $categories = Faq::active()->distinct()->pluck('category')->filter();
        $featuredFaqs = Faq::active()->featured()->ordered()->limit(5)->get();

        return view('faqs.index', compact('faqs', 'categories', 'featuredFaqs'));
    }

    /**
     * Show the form for creating a new FAQ
     */
    public function create()
    {
        $categories = Faq::distinct()->pluck('category')->filter();
        return view('faqs.create', compact('categories'));
    }

    /**
     * Store a newly created FAQ in storage
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'category' => 'nullable|string|max:100',
            'status' => 'boolean',
            'featured' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $data = $validator->validated();
        $data['status'] = $request->has('status') ? true : false;
        $data['featured'] = $request->has('featured') ? true : false;
        $data['sort_order'] = $data['sort_order'] ?? (Faq::max('sort_order') + 1);

        Faq::create($data);

        return redirect()->route('faqs.index')
                        ->with('success', 'FAQ created successfully!');
    }

    /**
     * Display the specified FAQ
     */
    public function show(Faq $faq)
    {
        if (!$faq->status) {
            abort(404);
        }

        $relatedFaqs = Faq::active()
                          ->where('id', '!=', $faq->id)
                          ->where('category', $faq->category)
                          ->ordered()
                          ->limit(5)
                          ->get();

        return view('faqs.show', compact('faq', 'relatedFaqs'));
    }

    /**
     * Show the form for editing the specified FAQ
     */
    public function edit(Faq $faq)
    {
        $categories = Faq::distinct()->pluck('category')->filter();
        return view('faqs.edit', compact('faq', 'categories'));
    }

    /**
     * Update the specified FAQ in storage
     */
    public function update(Request $request, Faq $faq)
    {
        $validator = Validator::make($request->all(), [
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'category' => 'nullable|string|max:100',
            'status' => 'boolean',
            'featured' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $data = $validator->validated();
        $data['status'] = $request->has('status') ? true : false;
        $data['featured'] = $request->has('featured') ? true : false;

        $faq->update($data);

        return redirect()->route('faqs.index')
                        ->with('success', 'FAQ updated successfully!');
    }

    /**
     * Remove the specified FAQ from storage
     */
    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('faqs.index')
                        ->with('success', 'FAQ deleted successfully!');
    }

    /**
     * Get FAQs by category (AJAX)
     */
    public function getByCategory(Request $request)
    {
        $category = $request->get('category');
        
        $faqs = Faq::active()
                   ->when($category, function($query, $category) {
                       return $query->byCategory($category);
                   })
                   ->ordered()
                   ->get();

        return response()->json($faqs);
    }
}