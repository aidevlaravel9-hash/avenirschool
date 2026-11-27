<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }
    
    public function boot(): void
{
    // Bootstrap 5 pagination
    Paginator::useBootstrapFive();

    // Admin SMTP settings
    \App\Models\MailSetting::applyToConfig();

    // Frontend SEO settings from meta_data table
    \Illuminate\Support\Facades\View::composer(
        [
            'frontend.partials.header',
            'frontend.partials.footer',
        ],
        function ($view) {

            // Current route name
            $routeName = \Illuminate\Support\Facades\Route::currentRouteName();
            //dd($routeName);
            // Default SEO
            $defaults = [
                'metaTitle'       => 'Avenir International School',
                'metaKeyword'     => '',
                'metaDescription' => 'Avenir International School',
                'headCode'        => '',
                'bodyCode'        => '',
            ];

            // Existing page-specific SEO from controller
            $data = $view->getData();

            // Route name to Admin Page Name mapping
            $pageMap = [
                'home'             => 'home',
                'our-story'        => 'Our Story',
                'announcement'     => 'announcement',
                'announcement.show'=> 'announcement.show',
                'blog'             => 'blog',
                'blog.show'        => 'blog-detail',
                'contact-us'       => 'Contact Us',
            ];

            $pageName = $pageMap[$routeName] ?? $routeName;

            // Fetch SEO directly from database
            $meta = null;

            if (!empty($pageName)) {
                $meta = \Illuminate\Support\Facades\DB::table('meta_data')
                    ->where('pagename', $pageName)
                    ->first();
            }

            // Database column mapping
            $seoFields = [
                'metaTitle'       => 'metaTitle',
                'metaKeyword'     => 'metaKeyword',
                'metaDescription' => 'metaDescription',
                'headCode'        => 'head',
                'bodyCode'        => 'body',
            ];

            foreach ($seoFields as $variable => $column) {

                // Page-specific SEO gets first priority
                if (!empty($data[$variable])) {
                    continue;
                }

                // Admin database SEO is second priority
                if ($meta && !empty($meta->$column)) {
                    $defaults[$variable] = $meta->$column;
                }
            }

            // Apply default / Admin SEO values
            foreach ($defaults as $variable => $value) {

                if (empty($data[$variable])) {
                    $view->with($variable, $value);
                }
            }
        }
    );
}
    
}
