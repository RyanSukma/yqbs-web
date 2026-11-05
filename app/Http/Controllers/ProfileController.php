<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\Page;
use App\Models\Staff;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class ProfileController extends Controller
{
    /**
     * Allowed profile slugs and their corresponding view partials.
     *
     * @var array<string, string>
     */
    private const ALLOWED_SLUGS = [
        'sejarah'      => 'profil.sejarah',
        'visi-misi'    => 'profil.visi-misi',
        'kepengurusan' => 'profil.kepengurusan',
        'fasilitas'    => 'profil.fasilitas',
    ];

    /**
     * Display a profile page based on the given slug.
     */
    public function show(string $slug): View|Response
    {
        if (! array_key_exists($slug, self::ALLOWED_SLUGS)) {
            abort(404);
        }

        $viewData = $this->loadViewData($slug);

        return view(self::ALLOWED_SLUGS[$slug], $viewData);
    }

    /**
     * Load the data required for a given profile slug.
     *
     * @return array<string, mixed>
     */
    private function loadViewData(string $slug): array
    {
        return match ($slug) {
            'sejarah'      => $this->sejarahData(),
            'visi-misi'    => $this->visiMisiData(),
            'kepengurusan' => $this->kepengurusanData(),
            'fasilitas'    => $this->fasilitasData(),
            default        => [],
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function sejarahData(): array
    {
        $page = Page::where('slug', 'sejarah')->first();

        return ['page' => $page];
    }

    /**
     * @return array<string, mixed>
     */
    private function visiMisiData(): array
    {
        $page = Page::where('slug', 'visi-misi')->first();

        return ['page' => $page];
    }

    /**
     * @return array<string, mixed>
     */
    private function kepengurusanData(): array
    {
        $staffByGroup = Staff::active()
            ->orderBy('sort_order', 'asc')
            ->get()
            ->groupBy('group');

        // Ensure a consistent group order: pengasuh → pengurus → pengajar
        $groupOrder = ['pengasuh', 'pengurus', 'pengajar'];
        $orderedStaff = collect($groupOrder)
            ->mapWithKeys(fn (string $group) => [
                $group => $staffByGroup->get($group, collect()),
            ])
            ->filter(fn ($group) => $group->isNotEmpty());

        return ['staffByGroup' => $orderedStaff];
    }

    /**
     * @return array<string, mixed>
     */
    private function fasilitasData(): array
    {
        $fasilitasCategory = GalleryCategory::where('slug', 'fasilitas')->first();

        $fasilitasPhotos = $fasilitasCategory
            ? Gallery::published()
                ->where('gallery_category_id', $fasilitasCategory->id)
                ->orderBy('sort_order', 'asc')
                ->get()
            : collect();

        return [
            'fasilitasCategory' => $fasilitasCategory,
            'fasilitasPhotos'   => $fasilitasPhotos,
        ];
    }
}
