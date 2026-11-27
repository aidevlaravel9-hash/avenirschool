<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- SEO TITLE --}}
    <title>{{ $metaTitle ?? 'Avenir International School' }}</title>

    {{-- SEO DESCRIPTION --}}
    <meta name="description" content="{{ strip_tags($metaDescription ?? 'Avenir International School') }}">

    <meta name="keywords" content="{{ $metaKeyword ?? '' }}">
        @if(
            !empty($headCode) &&
            preg_match(
                '~\A\s*(?:(?:<meta\b[^>]*>|<link\b[^>]*>|<script\b[^>]*>.*?</script\s*>|<style\b[^>]*>.*?</style\s*>|<!--.*?-->)\s*)+\z~is',
                $headCode
            )
        )
    {!! $headCode !!}
    @endif
    
    
    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
    <!-- =========================
        TOP BAR START
    ========================= -->

    <div class="avenir-topbar">

        <div class="avenir-topbar-info">

            <div class="avenir-topbar-info-inner">

                <!-- EMAIL -->
                <a href="mailto:enquiry@avenirschool.org" class="avenir-topbar-email">
                    <i class="fa-regular fa-envelope"></i>

                    <span>
                        enquiry@avenirschool.org
                    </span>
                </a>


                <!-- DIVIDER -->
                <span class="avenir-topbar-divider"></span>


                <!-- SOCIAL MEDIA -->
                <div class="avenir-topbar-social">

                    <span class="avenir-follow-text">
                        Follow Us
                    </span>


                    <a href="https://www.facebook.com/avenirinternationalschool26" target="blank" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>


                    <a href="https://www.instagram.com/avenir_school_sciencecity/" target="blank" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>

 
                    <a href="https://www.youtube.com/@AvenirInternationalSchool" target="blank" aria-label="YouTube">
                        <i class="fa-brands fa-youtube"></i>
                    </a>


                    <a href="https://www.linkedin.com/company/avenir-international-school/home/" target="blank" aria-label="LinkedIn">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>
    <!-- =========================
     TOP BAR END
========================= -->
    <!-- =========================================================
     MAIN HEADER START
========================================================= -->
    <header class="avenir-main-header" id="avenirMainHeader">
        <div class="avenir-header-container">
            <div class="avenir-header-inner">
                <!-- =============================================
                 LOGO
            ============================================== -->
                <div class="avenir-header-brand">
                    <a href="{{ route('home') }}" class="avenir-brand-link">
                        <img src="{{ asset('assets/images/Avenir-Logo.png') }}" alt="Avenir International School">
                    </a>
                </div>
                <!-- =============================================
                 NAVIGATION
            ============================================== -->
                <nav class="avenir-nav" id="avenirNav">
                    <ul class="avenir-nav-list">
                        <!-- =====================================
                            ABOUT
                        ====================================== -->
                        <li class="avenir-nav-item avenir-has-dropdown {{ in_array(Route::currentRouteName(), ['our-story', 'vision-mission', 'why-choose', 'director', 'faculty', 'accreditations-affiliations']) ? 'active' : '' }}">
                            <a href="" class="avenir-nav-link avenir-dropdown-toggle">
                                <span>About</span>
                                <i class="fa-solid fa-angle-down"></i>
                            </a>
                            <div class="avenir-dropdown">
                                <div class="avenir-dropdown-card">
                                    <!-- Dropdown Links -->
                                    <div class="avenir-dropdown-links">
                                        <a href="{{ route('our-story') }}" class="{{ Route::currentRouteName() == 'our-story' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                
                                                <span class="avenir-link-title">
                                                    Our Story
                                                </span>
                                            </span>
                                           
                                        </a>
                                        
                                        <a href="{{ route('our-story') }}#about-avenir-school">
                                            <span class="avenir-dropdown-link-left">
                                                
                                                <span class="avenir-link-title">
                                                    About Us
                                                </span>
                                            </span>
                                            
                                        </a>
                                        <a href="{{ route('our-story') }}#our-ideology" >
                                            <span class="avenir-dropdown-link-left">
                                                
                                                <span class="avenir-link-title">
                                                    Our Ideology
                                                </span>
                                            </span>
                                            
                                        </a>
                                        <a href="{{ route('vision-mission') }}" class="{{ Route::currentRouteName() == 'vision-mission' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                               
                                                <span class="avenir-link-title">
                                                    Vision, Mission & Values
                                                </span>
                                            </span>
                                           
                                        </a>
                                        <a href="{{ route('why-choose') }}" class="{{ Route::currentRouteName() == 'why-choose' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                               
                                                <span class="avenir-link-title">
                                                    Why Choose Avenir 
                                                </span>
                                            </span>
                                            
                                        </a>
                                        <a href="{{ route('director') }}" class="{{ Route::currentRouteName() == 'director' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                                
                                                <span class="avenir-link-title">
                                                    Directors' Perspective
                                                </span>
                                            </span>
                                           
                                        </a>
                                        <!-- <a href="{{ route('faculty') }}">
                                            <span class="avenir-dropdown-link-left">
                                                <span class="avenir-link-shield">
                                                    <img src="{{ asset('assets/images/avenir-center-shield.png') }}" alt="">
                                                </span>
                                                <span class="avenir-link-title">
                                                    Faculty &amp; Staff
                                                </span>
                                            </span>
                                            <span class="avenir-link-arrow">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </span>
                                        </a> -->
                                        <!-- <a href="#">
                                            <span class="avenir-dropdown-link-left">
                                                <span class="avenir-link-shield">
                                                    <img src="{{ asset('assets/images/avenir-center-shield.png') }}" alt="">
                                                </span>
                                                <span class="avenir-link-title">
                                                    Faculty & Staff
                                                </span>
                                            </span>
                                            <span class="avenir-link-arrow">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </span>
                                        </a> -->
                                        <!-- <a href="{{ route('accreditations-affiliations') }}">-->
                                        <!--    <span class="avenir-dropdown-link-left">-->
                                               
                                        <!--        <span class="avenir-link-title">-->
                                        <!--            Accreditation & Affiliations-->
                                        <!--        </span>-->
                                        <!--    </span>-->
                                           
                                        <!--</a> -->
                                        <!-- <a href="{{route('alumini')}}">-->
                                        <!--    <span class="avenir-dropdown-link-left">  -->
                                        <!--        <span class="avenir-link-title">-->
                                        <!--            Alumni-->
                                        <!--        </span>-->
                                        <!--    </span>-->
                                        <!--</a> -->
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- =====================================
                         EDUCATION
                    ====================================== -->
                        <li class="avenir-nav-item avenir-has-dropdown {{ in_array(Route::currentRouteName(), ['curriculum-overview', 'academic-approach', 'pre-primary', 'primary-middle', 'secondary', 'senior-secondary', 'campus', 'signature-program']) ? 'active' : '' }}">
                            <a href="#" class="avenir-nav-link avenir-dropdown-toggle">
                                <span>Education</span>
                                <i class="fa-solid fa-angle-down"></i>
                            </a>
                            <div class="avenir-dropdown">
                                <div class="avenir-dropdown-card">
                                    <div class="avenir-dropdown-links">
                                        <a href="{{ route('curriculum-overview') }}" class="{{ Route::currentRouteName() == 'curriculum-overview' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                               
                                                <span class="avenir-link-title">
                                                    Curriculum Overview
                                                </span>
                                            </span>
                                            
                                        </a>
                                        <a href="{{ route('academic-approach') }}" class="{{ Route::currentRouteName() == 'academic-approach' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                                
                                                <span class="avenir-link-title">
                                                    Academic Approach
                                                </span>
                                            </span>
                                           
                                        </a>
                                        <a href="{{ route('pre-primary') }}" class="{{ Route::currentRouteName() == 'pre-primary' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                                
                                                <span class="avenir-link-title">
                                                    Pre-primary 
                                                </span>
                                            </span>
                                           
                                        </a>
                                        <a href="{{ route('primary-middle') }}" class="{{ Route::currentRouteName() == 'primary-middle' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                                
                                                <span class="avenir-link-title">
                                                    Primary / Middle Class
                                                </span>
                                            </span>
                                            
                                        </a>
                                        <a href="{{ route('secondary') }}" class="{{ Route::currentRouteName() == 'secondary' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                                
                                                <span class="avenir-link-title">
                                                    Secondary 
                                                </span>
                                            </span>
                                           
                                        </a>
                                        <a href="{{ route('senior-secondary') }}" class="{{ Route::currentRouteName() == 'senior-secondary' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                               
                                                <span class="avenir-link-title">
                                                    Senior Secondary
                                                </span>
                                            </span>
                                           
                                        </a>
                                        <a href="{{ route('campus') }}" class="{{ Route::currentRouteName() == 'campus' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                                
                                                <span class="avenir-link-title">
                                                    Campus
                                                </span>
                                            </span>
                                            
                                        </a>

                                        <a href="{{ route('signature-program') }}" class="{{ Route::currentRouteName() == 'signature-program' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                              
                                                <span class="avenir-link-title">
                                                    Signature Programs
                                                </span>
                                            </span>
                                           
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- =====================================
                         ADMISSION
                    ====================================== -->
                        <li class="avenir-nav-item avenir-has-dropdown {{ in_array(Route::currentRouteName(), ['apply-admission', 'schedule-visit', 'criteria-process', 'faqs']) ? 'active' : '' }}">
                            <a href="#" class="avenir-nav-link avenir-dropdown-toggle">
                                <span>Admission</span>
                                <i class="fa-solid fa-angle-down"></i>
                            </a>
                            <div class="avenir-dropdown">
                                <div class="avenir-dropdown-card">
                                    <div class="avenir-dropdown-links">
                                        <a href="{{ route('apply-admission') }}" class="{{ Route::currentRouteName() == 'apply-admission' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                                
                                                <span class="avenir-link-title">
                                                    Apply for Admission
                                                </span>
                                            </span>
                                            
                                        </a>
                                        
                                        <!--<a href="{{ route('schedule-visit') }}" class="{{ Route::currentRouteName() == 'schedule-visit' ? 'active' : '' }}">-->
                                        <!--    <span class="avenir-dropdown-link-left">-->
                                                
                                        <!--        <span class="avenir-link-title">-->
                                        <!--            schedule visit-->
                                        <!--        </span>-->
                                        <!--    </span>-->
                                            
                                        <!--</a> -->
                                        
                                        <!-- <a href="#">-->
                                        <!--    <span class="avenir-dropdown-link-left">-->
                                                
                                        <!--        <span class="avenir-link-title">-->
                                        <!--            Enquiry about Admission-->
                                        <!--        </span>-->
                                        <!--    </span>-->
                                            
                                        <!--</a> -->
                                        <a href="{{ route('criteria-process') }}" class="{{ Route::currentRouteName() == 'criteria-process' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                               
                                                <span class="avenir-link-title">
                                                    Admission process
                                                </span>
                                            </span>
                                            
                                        </a>
                                        <a href="{{ route('faqs') }}" class="{{ Route::currentRouteName() == 'faqs' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                                
                                                <span class="avenir-link-title">
                                                    FAQs
                                                </span>
                                            </span>
                                            
                                        </a>

                                          
                                    </div>
                                </div>
                            </div>
                        </li>

                        <!-- =====================================
                            CBSE
                        ====================================== -->
                        <li class="avenir-nav-item {{ Route::currentRouteName() == 'cbsc' ? 'active' : '' }}">
                            <a href="{{route('cbsc')}}" class="avenir-nav-link">
                                <span>CBSE</span>
                            </a>
                        </li>

                        
                        <!-- =====================================
                         LIFE AT AVENIR
                        ====================================== -->
                        <li class="avenir-nav-item avenir-has-dropdown {{ in_array(Route::currentRouteName(), ['photo-gallery', 'video-gallery']) ? 'active' : '' }}">
                            <a href="#" class="avenir-nav-link avenir-dropdown-toggle">
                                <span>Life at Avenir</span>
                                <i class="fa-solid fa-angle-down"></i>
                            </a>
                            <div class="avenir-dropdown">
                                <div class="avenir-dropdown-card">
                                    <div class="avenir-dropdown-links">
                                        <a href="{{ route('photo-gallery') }}" class="{{ Route::currentRouteName() == 'photo-gallery' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                                
                                                <span class="avenir-link-title">
                                                    Photo Gallery
                                                </span>
                                            </span>
                                           
                                        </a>
                                        <a href="{{ route('video-gallery') }}" class="{{ Route::currentRouteName() == 'video-gallery' ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                                
                                                <span class="avenir-link-title">
                                                    Video Gallery
                                                </span>
                                            </span>
                                            
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- =====================================
                         BULLETIN BOARD
                    ====================================== -->
                        <li class="avenir-nav-item avenir-has-dropdown {{ in_array(Route::currentRouteName(), ['announcement', 'announcement.show', 'blog', 'blog.show']) ? 'active' : '' }}">
                            <a href="{{ route('announcement') }}" class="avenir-nav-link avenir-dropdown-toggle">
                                <span>Bulletin Board</span>
                                <i class="fa-solid fa-angle-down"></i>
                            </a>
                            <div class="avenir-dropdown avenir-dropdown-right">
                                <div class="avenir-dropdown-card">
                                    <div class="avenir-dropdown-links">
                                        <a href="{{ route('announcement') }}" class="{{ in_array(Route::currentRouteName(), ['announcement', 'announcement.show']) ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                                
                                                <span class="avenir-link-title">
                                                    Announcement
                                                </span>
                                            </span>
                                           
                                        </a>
                                        <a href="{{ url('announcement?type=news') }}">
                                            <span class="avenir-dropdown-link-left">
                                               
                                                <span class="avenir-link-title">
                                                    News & Events
                                                </span>
                                            </span>
                                            
                                        </a>
                                        <!-- <a href="{{ route('blog') }}" class="{{ in_array(Route::currentRouteName(), ['blog', 'blog.show']) ? 'active' : '' }}">
                                            <span class="avenir-dropdown-link-left">
                                                <span class="avenir-link-shield">
                                                    <img src="{{ asset('assets/images/avenir-center-shield.png') }}" alt="">
                                                </span>
                                                <span class="avenir-link-title">
                                                    Blog
                                                </span>
                                            </span>
                                            <span class="avenir-link-arrow">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </span>
                                        </a> -->
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- =====================================
                         CAREER
                    ====================================== -->
                        <li class="avenir-nav-item">
                            <a href="{{route('career')}}" class="avenir-nav-link">
                                <span>Career</span>
                            </a>
                        </li>
                        <!-- =====================================
                         CONTACT
                    ====================================== -->
                        <li class="avenir-nav-item {{ Route::currentRouteName() == 'contact-us' ? 'active' : '' }}">
                            <a href="{{ route('contact-us') }}" class="avenir-nav-link">
                                <span>Contact Us</span>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- =============================================
                 MOBILE BUTTON
            ============================================== -->
                <button type="button" class="avenir-mobile-menu-btn" id="avenirMobileMenuBtn" aria-label="Open menu"
                    aria-expanded="false">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>
    <!-- =========================================================
        MAIN HEADER END
    ========================================================= -->
