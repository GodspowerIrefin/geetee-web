<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    /**
     * Display a listing of all active programs.
     */
    public function index()
    {
        $programs = Program::active()
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(12);

        return view('programs.index', compact('programs'));
    }

    /**
     * Display the specified program by slug.
     */
    public function show($slug)
    {
        $program = Program::where('slug', $slug)
            ->active()
            ->firstOrFail();

        // Get related programs (same category or similar)
        $relatedPrograms = Program::where('id', '!=', $program->id)
            ->active()
            ->limit(3)
            ->get();

        return view('programs.show', compact('program', 'relatedPrograms'));
    }
}