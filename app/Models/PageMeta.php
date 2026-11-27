<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Admin > Page SEO (edit only). One row per website page; page_key = route name.
 * Meta title / keyword / description and Head / Body code are added to that page.
 */
class PageMeta extends Model
{
    protected $table = 'page_metas';

    protected $fillable = ['description', 'meta_title', 'meta_keyword', 'meta_description', 'head_code', 'body_code'];

    /** [route name, page name] - the rows created by the SQL / migration */
    public const PAGES = [
        ['home', 'Home'],
        ['our-story', 'Our Story'],
        ['vision-mission', 'Vision & Mission'],
        ['why-choose', 'Why Choose Avenir'],
        ['director', "Directors' Perspective"],
        ['faculty', 'Faculty & Staff'],
        ['accreditations-affiliations', 'Accreditations & Affiliations'],
        ['alumini', 'Alumni'],
        ['academic-approach', 'Academic Approach'],
        ['curriculum-overview', 'Curriculum Overview'],
        ['pre-primary', 'Pre-Primary'],
        ['primary-middle', 'Primary & Middle'],
        ['secondary', 'Secondary'],
        ['senior-secondary', 'Senior Secondary'],
        ['signature-program', 'Signature Programs'],
        ['campus', 'Campus'],
        ['photo-gallery', 'Photo Gallery'],
        ['video-gallery', 'Video Gallery'],
        ['criteria-process', 'Admission Criteria & Process'],
        ['admission-enquiry', 'Admission Enquiry'],
        ['apply-admission', 'Apply for Admission'],
        ['schedule-visit', 'Schedule a Visit'],
        ['faqs', 'FAQs'],
        ['cbsc', 'CBSE'],
        ['announcement', 'Bulletin Board (Announcements / News / Events)'],
        ['blog', 'Blog'],
        ['career', 'Career'],
        ['contact-us', 'Contact Us'],
        ['terms-and-conditions', 'Terms & Conditions'],
        ['privacy-policy', 'Privacy Policy'],
    ];

    /** Pages whose "Description" (CKEditor) is shown as the page content on the website. */
    public const CONTENT_PAGES = ['terms-and-conditions', 'privacy-policy'];

    public function hasContent(): bool
    {
        return in_array($this->page_key, self::CONTENT_PAGES, true);
    }

    /** Detail pages use the SEO of their list page as fallback. */
    private const FALLBACK = ['announcement.show' => 'announcement', 'blog.show' => 'blog'];

    public static function forRoute(?string $routeName): ?self
    {
        if (! $routeName) {
            return null;
        }

        try {
            if (! Schema::hasTable('page_metas')) {
                return null;
            }

            return static::where('page_key', self::FALLBACK[$routeName] ?? $routeName)->first();
        } catch (Throwable) {
            return null;
        }
    }
}
