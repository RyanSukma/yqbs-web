<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Contracts\View\View;

class AcademicController extends Controller
{
    /**
     * Valid program types and their display labels.
     *
     * @var array<string, string>
     */
    private const PROGRAM_TYPES = [
        'tahfidz'         => "Program Tahfidzul Qur'an",
        'kurikulum'       => 'Kurikulum & Kitab Salaf',
        'ekstrakurikuler' => 'Kegiatan Ekstrakurikuler',
    ];

    /**
     * Display a list of programs filtered by type (slug).
     */
    public function show(string $slug): View
    {
        if (! array_key_exists($slug, self::PROGRAM_TYPES)) {
            abort(404);
        }

        $programs = Program::published()
            ->type($slug)
            ->orderBy('sort_order', 'asc')
            ->get();

        $pageTitle = self::PROGRAM_TYPES[$slug];

        return view('akademik.show', [
            'programs'  => $programs,
            'pageTitle' => $pageTitle,
            'activeType' => $slug,
            'programTypes' => self::PROGRAM_TYPES,
        ]);
    }
}
