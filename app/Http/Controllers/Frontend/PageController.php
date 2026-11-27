<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Blog;
use App\Models\Campus;
use App\Models\CbseDisclosure;
use App\Models\EducationDetail;
use App\Models\FacultyStaff;
use App\Models\Faq;
use App\Models\NewsEvent;
use App\Models\PageMeta;
use App\Models\PhotoGallery;
use App\Models\PrincipalMessage;
use App\Models\SignatureProgram;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Models\VideoGallery;
use Illuminate\Http\Request;

/**
 * Front website pages.
 *
 * Every page keeps the original HTML design. Pages that show admin data
 * fall back to the original static content when nothing has been added
 * in the admin panel yet.
 */
class PageController extends Controller
{
    /** Static pages (no admin data). */
    public function page(string $page)
    {
        return view('frontend.pages.' . $page);
    }

    /** Home: sliders, education tabs, testimonials. */
    public function home()
    {
        return view('frontend.pages.index', [
            'sliders'          => Slider::active()->get(),
            'educationDetails' => EducationDetail::active()->orderBy('sort_order')->orderBy('id')->get(),
            'testimonials'     => Testimonial::active()->latest()->get(),
            // "Our Signature Programs": records marked "Show on home page", max 3
            'programs'         => SignatureProgram::active()->where('show_home', true)->take(3)->get(),
        ]);
    }

    public function photoGallery()
    {
        $galleries = PhotoGallery::active()
            ->with(['images' => fn($q) => $q->orderBy('id')])
            ->latest()
            ->get();

        return view('frontend.pages.photo-gallery', compact('galleries'));
    }

    public function videoGallery()
    {
        $videos = VideoGallery::active()->latest()->get();

        return view('frontend.pages.video-gallery', compact('videos'));
    }

    public function faqs()
    {
        // grouped by category: ['About Avenir' => [...], 'Admissions' => [...], 'Fees and Transport' => [...]]
        $faqGroups = Faq::active()->orderBy('id')->get()->groupBy('category');

        return view('frontend.pages.faqs', compact('faqGroups'));
    }

    /** Bulletin board: one type per tab. */
    public function announcement(Request $request)
    {
        // Announcements tab (default) = announcement, ?type=news = news, ?type=event = events
        $type = in_array($request->query('type'), ['news', 'event'], true) ? $request->query('type') : 'announcement';

        $items = NewsEvent::active()
            ->where('type', $type)
            ->orderByRaw('COALESCE(event_date, DATE(created_at)) DESC')
            ->orderByDesc('id')
            ->get();

        // Show static demo cards only when the admin has not added anything at all
        $hasAny = NewsEvent::active()->exists();

        return view('frontend.pages.announcement', compact('items', 'type', 'hasAny'));
    }

    public function announcementShow(string $slug)
    {
        $item = NewsEvent::active()->where('slug', $slug)->firstOrFail();

        return view('frontend.pages.announcement-show', compact('item'));
    }

    public function director()
    {
        //$principal = PrincipalMessage::first();
        return view('frontend.pages.director', [
            'principal' => null
        ]);
    }

    public function faculty()
    {
        $faculty = FacultyStaff::active()->orderBy('sort_order')->orderBy('id')->get();

        return view('frontend.pages.faculty', compact('faculty'));
    }

    /** Campus page: photos from Admin > Campus. */
    public function campus()
    {
        $campuses = Campus::active()->get();

        return view('frontend.pages.campus', compact('campuses'));
    }

    /** CBSE mandatory disclosure page, grouped by category. */
    public function cbse()
    {
        $groups = CbseDisclosure::active()->get()->groupBy('category');

        return view('frontend.pages.cbsc', compact('groups'));
    }

    public function blog()
    {
        $blogs = Blog::active()->latest()->get();   // main.js paginates the cards

        return view('frontend.pages.blog', compact('blogs'));
    }

    public function blogShow(string $slug)
    {
        $blog = Blog::active()->where('slug', $slug)->firstOrFail();
        $recent = Blog::active()->where('id', '!=', $blog->id)->latest()->take(3)->get();

        return view('frontend.pages.blog-detail', compact('blog', 'recent'));
    }

    /** Alumni page: records from Admin > Alumni (static stories when empty). */
    public function alumni()
    {
        $alumni = Alumni::active()->get();

        return view('frontend.pages.alumini', compact('alumni'));
    }

    /**
     * Terms & Conditions / Privacy Policy.
     * Content comes from Admin > Pages & SEO > Description (CKEditor).
     * If the Description is empty, the default text in
     * resources/views/frontend/pages/defaults/ is shown, so the page is never blank.
     *
     * Design rule (same as the static design pages):
     *   - everything before the first <h3> = introduction
     *   - every <h3> starts a new numbered card
     */
    public function contentPage(string $key)
    {
        $page = PageMeta::where('page_key', $key)->first();
        $title = $page->page_name ?? collect(PageMeta::PAGES)->firstWhere(0, $key)[1] ?? 'Page';

        $html = filled($page?->description) ? trim($page->description) : '';

        if ($html === '') {
            $file = resource_path('views/frontend/pages/defaults/' . $key . '.html');
            $html = is_file($file) ? trim(file_get_contents($file)) : '';
        }

        $parts = preg_split('/(?=<h3(?=[\s>]))/i', $html, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $intro = '';

        if (isset($parts[0]) && ! preg_match('/^\s*<h3(?=[\s>])/i', $parts[0])) {
            $intro = array_shift($parts);
        }

        // 'tc' = Terms & Conditions design, 'pp' = Privacy Policy design (classes in style.css)
        $prefix = $key === 'privacy-policy' ? 'pp' : 'tc';

        return view('frontend.pages.content-page', compact('page', 'title', 'intro', 'parts', 'prefix', 'key'));
    }
}
