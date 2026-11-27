@include('frontend.partials.header')

    <!-- Page sections will start from here later -->
    <main>
        <!-- =========================================================
            HERO CAROUSEL START
        ========================================================= -->
        <section class="avenir-hero-section">
            <div id="avenirHeroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel"
                data-bs-interval="5000" data-bs-touch="true">
                <!-- =============================================
                    SLIDES
                ============================================== -->
                <div class="carousel-inner">
                    @if ($sliders->isNotEmpty())
                    {{-- SLIDES FROM ADMIN PANEL (Admin > Sliders) --}}
                    @foreach ($sliders as $slider)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }} avenir-hero-item"
                        @if ($slider->type === 'image' && $slider->image_url) style="background-image: url('{{ $slider->image_url }}');" @endif>
                        @if ($slider->type === 'video' && $slider->video_url)
                            @if ($slider->youtube_id)
                            <iframe src="https://www.youtube.com/embed/{{ $slider->youtube_id }}?autoplay=1&mute=1&loop=1&playlist={{ $slider->youtube_id }}&controls=0&showinfo=0&modestbranding=1&rel=0&playsinline=1"
                                title="{{ $slider->title }}" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen
                                style="position:absolute;top:50%;left:50%;width:177.78vh;min-width:100%;height:56.25vw;min-height:100%;transform:translate(-50%,-50%);border:0;pointer-events:none;"></iframe>
                            @elseif (preg_match('~\.(mp4|webm|ogg)(\?.*)?$~i', $slider->video_url))
                            <video src="{{ $slider->video_url }}" autoplay muted loop playsinline
                                style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;"></video>
                            @else
                            <iframe src="{{ $slider->embed_url }}" title="{{ $slider->title }}" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen
                                style="position:absolute;inset:0;width:100%;height:100%;border:0;pointer-events:none;"></iframe>
                            @endif
                        @endif
                        <div class="avenir-hero-overlay"></div>
                        <div class="avenir-container avenir-hero-container">
                            <div class="avenir-hero-content">
                                @if ($slider->title)
                                    @if ($loop->first)
                                <h1>
                                    {{ $slider->title }}
                                </h1>
                                    @else
                                <h2>
                                    {{ $slider->title }}
                                </h2>
                                    @endif
                                @endif
                                @if ($slider->subtitle)
                                <p>
                                    {{ $slider->subtitle }}
                                </p>
                                @endif


                                @if ($slider->button_name)
                                <a href="{{ $slider->button_link ? url($slider->button_link) : '#' }}" class="avenir-why-btn avenir-why-btn-white" data-aos="fade-up"
                                    @if ($slider->button_link && \Illuminate\Support\Str::startsWith($slider->button_link, ['http://', 'https://']) && ! \Illuminate\Support\Str::startsWith($slider->button_link, url('/'))) target="_blank" rel="noopener" @endif>

                                    <span>
                                        {{ $slider->button_name }}
                                    </span>

                                    <span class="avenir-why-btn-arrow">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>

                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @else
                    {{-- DEFAULT STATIC SLIDES (shown until sliders are added in admin) --}}
                    <!-- SLIDE 1 -->
                    <div class="carousel-item active avenir-hero-item"
                        style="background-image: url('{{ asset('assets/images/Banner-1.jpeg') }}');">
                        <div class="avenir-hero-overlay"></div>
                        <div class="avenir-container avenir-hero-container">
                            <div class="avenir-hero-content">
                                <h1>
                                    Avenir International School
                                    <!-- <span></span> -->
                                </h1>
                                <p>
                                    A premier K-12 school with CBSE curriculum enriched by Cambridge International Education
                                </p>


                                <a href="{{ route('apply-admission') }}" class="avenir-why-btn avenir-why-btn-white" data-aos="fade-up">

                                    <span>
                                        Inquire About Admission
                                    </span>

                                    <span class="avenir-why-btn-arrow">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>

                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- SLIDE 2 -->
                    <div class="carousel-item avenir-hero-item"
                        style="background-image: url('{{ asset('assets/images/hero-2.jpg') }}');">
                        <div class="avenir-hero-overlay"></div>
                        <div class="avenir-container avenir-hero-container">
                            <div class="avenir-hero-content">
                                
                                <h2>
                                    Wisdom of Values... <br/> Wings of Tomorrow...
                                    <!-- <span>Wings of Tomorrow...</span> -->
                                </h2>
                                <p>
                                    Nurturing character, leadership and future-ready minds
                                </p>


                                <a href="{{ route('curriculum-overview') }}" class="avenir-why-btn avenir-why-btn-white" data-aos="fade-up">

                                    <span>
                                        Explore Education
                                    </span>

                                    <span class="avenir-why-btn-arrow">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>

                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- SLIDE 3 -->
                    <div class="carousel-item avenir-hero-item"
                        style="background-image: url('{{ asset('assets/images/hero-4.jpg') }}');">
                        <div class="avenir-hero-overlay"></div>
                        <div class="avenir-container avenir-hero-container">
                            <div class="avenir-hero-content">
                                
                                <h2>
                                    Signature Programs 
                                    <!-- <span> Programs</span> -->
                                </h2>
                                <p>
                                    Space Gurukul, Kiddopreneur, MoneyWise and more
                                </p>

                                <a href="{{ route('signature-program') }}" class="avenir-why-btn avenir-why-btn-white" data-aos="fade-up">

                                    <span>
                                        Explore Programs
                                    </span>

                                    <span class="avenir-why-btn-arrow">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>

                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- SLIDE 4 -->
                    <div class="carousel-item avenir-hero-item"
                        style="background-image: url('{{ asset('assets/images/hero-3.jpg') }}');">
                        <div class="avenir-hero-overlay"></div>
                        <div class="avenir-container avenir-hero-container">
                            <div class="avenir-hero-content">
                                
                                <h2>
                                    Equipped for STEM, Sports and Arts Ambitions
                                    <!-- <span>Sports and Arts Ambitions</span> -->
                                </h2>
                                <p>
                                    A vibrant campus designed to support all-round development
                                </p>

                                <a href="{{ route('campus') }}" class="avenir-why-btn avenir-why-btn-white" data-aos="fade-up">

                                    <span>
                                        View Campus
                                    </span>

                                    <span class="avenir-why-btn-arrow">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>

                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                <!-- =============================================
                    INDICATORS
                ============================================== -->
                <div class="avenir-carousel-indicators carousel-indicators">
                    @if ($sliders->isNotEmpty())
                    @foreach ($sliders as $slider)
                    <button type="button" data-bs-target="#avenirHeroCarousel" data-bs-slide-to="{{ $loop->index }}"
                        @if ($loop->first) class="active" aria-current="true" @endif aria-label="Slide {{ $loop->iteration }}"></button>
                    @endforeach
                    @else
                    <button type="button" data-bs-target="#avenirHeroCarousel" data-bs-slide-to="0" class="active"
                        aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#avenirHeroCarousel" data-bs-slide-to="1"
                        aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#avenirHeroCarousel" data-bs-slide-to="2"
                        aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#avenirHeroCarousel" data-bs-slide-to="3"
                        aria-label="Slide 4"></button>
                    @endif
                </div>
            </div>
        </section>
        <!-- =========================================================
            HERO CAROUSEL END
        ========================================================= -->
        <!-- =========================================================
            SHORT INTRO SECTION START
        ========================================================= -->
        <section class="avenir-about-intro">

        <!-- Background Crest Watermark -->
        <div class="avenir-about-watermark">
            <img src="{{ asset('assets/images/avenir-center-shield.png') }}" alt="">
        </div>


        <div class="avenir-container">

            <div class="avenir-about-grid">


                <!-- =================================================
                 LEFT VISUAL
            ================================================== -->

                <div class="avenir-about-visual" data-aos="fade-right" data-aos-duration="900">

                    <!-- Thin Gold Outline -->
                    <div class="avenir-about-outline" data-aos="zoom-in" data-aos-delay="100"
                        data-aos-duration="900"></div>


                    <!-- Top Burgundy Block -->
                    <!-- <span class="avenir-about-top-block" data-aos="fade-down" data-aos-delay="150"
                            data-aos-duration="700"></span> -->


                    <!-- Left Gold Block -->
                    <!-- <span class="avenir-about-side-gold" data-aos="fade-right" data-aos-delay="200"
                            data-aos-duration="700"></span> -->


                    <!-- Main Image -->
                    <div class="avenir-about-image-box" data-aos="zoom-in" data-aos-delay="100"
                        data-aos-duration="1000">

                        <img src="{{ asset('assets/images/short-intro.jpg') }}"
                            alt="Students learning at Avenir International School">

                    </div>


                    <!-- Bottom Burgundy Panel -->

                    <!-- <div class="avenir-about-bottom-panel" data-aos="fade-up" data-aos-delay="250"
                            data-aos-duration="800">

                            <span>
                                More Than
                            </span>

                            <strong>
                                A School
                            </strong>

                            <i></i>

                        </div> -->

                </div>


                <!-- =================================================
                 RIGHT CONTENT
            ================================================== -->

                <div class="avenir-about-content">


                    <!-- Heading -->
                    <h2 class="avenir-about-title" data-aos="fade-up" data-aos-duration="800">
                        Experience

                        <span>
                            the Future of Education
                        </span>
                    </h2>


                    <!-- Short Intro -->
                    <div class="avenir-about-highlight" data-aos="fade-up" data-aos-delay="100"
                        data-aos-duration="800">
                        <p>Avenir means “Future.”</p>
                        <p>Every child carries the possibility of becoming someone the world needs tomorrow.</p>

                        <p>
                            At Avenir, we believe that possibility is shaped not only by what a child learns, but by how they learn to think, question, choose, care and grow.
                        </p>

                        <strong>
                            That is the school of thought Avenir is built upon.
                        </strong>

                    </div>


                    <!-- Main Description -->
                    <div class="avenir-about-description" data-aos="fade-up" data-aos-delay="220"
                        data-aos-duration="800">

                        <p>
                            Avenir International School is a premier K-12 school in Ahmedabad, offering the CBSE curriculum aligned with NEP 2020 and enriched by Cambridge International Education. Along with the curriculum, our Signature Programs prepare students for the future.
                        </p>

                        <p>
                            Founded by experienced educationists with a shared vision for transforming learning, Avenir reimagines education.
                        </p>

                    </div>


                    <!-- Button -->
                    <a href="{{ route('our-story') }}#about-avenir-school" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                        <span>
                            Read More
                        </span>

                        <span class="avenir-why-btn-arrow">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </section>

        <!-- =========================================================
            SHORT INTRO SECTION END
        ========================================================= -->
        <section class="avenir-highlight-strip">

        <div class="avenir-highlight-strip-overlay" data-aos="fade-in" data-aos-duration="900"></div>

        <div class="avenir-container">

            <div class="avenir-highlight-strip-inner">

                <!-- TOP LINE -->
                <div class="avenir-highlight-strip-top" data-aos="fade-down" data-aos-duration="800">
                    Nursery to Grade 12

                    <span>|</span>

                    CBSE and Cambridge

                    <span>|</span>

                    Aligned with NEP 2020
                </div>


                <!-- 5 HIGHLIGHTS -->
                <div class="avenir-highlight-strip-items">


                    <!-- ITEM 1 -->
                    <div class="avenir-highlight-strip-item" data-aos="fade-up" data-aos-delay="80"
                        data-aos-duration="750">

                        <div class="avenir-highlight-strip-circle" data-aos="zoom-in" data-aos-delay="120"
                            data-aos-duration="650">
                            <strong>3</strong>
                        </div>

                        <p>
                            signature programs on the weekly timetable
                        </p>

                    </div>


                    <!-- ITEM 2 -->
                    <div class="avenir-highlight-strip-item" data-aos="fade-up" data-aos-delay="140"
                        data-aos-duration="750">

                        <div class="avenir-highlight-strip-circle avenir-highlight-strip-circle-text"
                            data-aos="zoom-in" data-aos-delay="180" data-aos-duration="650">
                            <strong>Astronomy</strong>
                        </div>

                        <p>
                            taught weekly from Grade 1
                        </p>

                    </div>


                    <!-- ITEM 3 -->
                    <div class="avenir-highlight-strip-item" data-aos="fade-up" data-aos-delay="200"
                        data-aos-duration="750">

                        <div class="avenir-highlight-strip-circle" data-aos="zoom-in" data-aos-delay="240"
                            data-aos-duration="650">
                            <strong>01:10</strong>
                        </div>

                        <p>
                            Teacher to Student ratio
                        </p>

                    </div>


                    <!-- ITEM 4 -->
                    <div class="avenir-highlight-strip-item" data-aos="fade-up" data-aos-delay="260"
                        data-aos-duration="750">

                        <div class="avenir-highlight-strip-circle" data-aos="zoom-in" data-aos-delay="300"
                            data-aos-duration="650">
                            <strong>7870</strong>
                        </div>

                        <p>
                            Sq m Campus
                        </p>

                    </div>


                    <!-- ITEM 5 -->
                    <div class="avenir-highlight-strip-item" data-aos="fade-up" data-aos-delay="320"
                        data-aos-duration="750">

                        <div class="avenir-highlight-strip-circle" data-aos="zoom-in" data-aos-delay="360"
                            data-aos-duration="650">
                            <strong>30+</strong>
                        </div>

                        <p>
                            Years of experience of founding team
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

         <!-- =========================================================
            EDUCATION TABS SECTION START
        ========================================================= -->

    <section class="avenir-edu-tabs-section">

        <div class="avenir-container">

            <!-- =================================================
             SECTION HEADER
        ================================================== -->

            <div class="avenir-edu-tabs-head" data-aos="fade-up" data-aos-duration="900">

                <!-- <div class="avenir-edu-tabs-kicker">
                        <span></span>
                        <p>Education</p>
                        <span></span>
                    </div> -->

                <h2>
                    Education for a World Still Being Invented
                </h2>

                <p class="avenir-edu-tabs-intro">
                    Avenir is one the best CBSE schools in Ahmedabad that provides globally-oriented learning environment with Cambridge International Education. At Avenir, along with strong academics, experiential learning, technology, projects, STEM, entrepreneurship, communication and life skills make learning relevant to the real world.
                </p>

            </div>


            <!-- =================================================
             TABS
        ================================================== -->

            <div class="avenir-edu-tab-nav" role="tablist" aria-label="Education stages" data-aos="fade-up"
                data-aos-delay="100">

                <!-- PRE PRIMARY -->
                <button type="button" class="avenir-edu-tab-btn is-active" role="tab" aria-selected="true"
                    aria-controls="avenirEduPanelPre" data-target="avenirEduPanelPre">

                    <span class="avenir-edu-tab-icon">
                        <i class="fa-solid fa-shapes"></i>
                    </span>

                    <span class="avenir-edu-tab-text">
                        Pre-Primary
                    </span>

                </button>


                <!-- PRIMARY -->
                <button type="button" class="avenir-edu-tab-btn" role="tab" aria-selected="false"
                    aria-controls="avenirEduPanelPrimary" data-target="avenirEduPanelPrimary">

                    <span class="avenir-edu-tab-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </span>

                    <span class="avenir-edu-tab-text">
                        Primary / Middle Class
                    </span>

                </button>


                <!-- SECONDARY -->
                <button type="button" class="avenir-edu-tab-btn" role="tab" aria-selected="false"
                    aria-controls="avenirEduPanelSecondary" data-target="avenirEduPanelSecondary">

                    <span class="avenir-edu-tab-icon">
                        <i class="fa-solid fa-atom"></i>
                    </span>

                    <span class="avenir-edu-tab-text">
                        Secondary
                    </span>

                </button>


                <!-- SENIOR SECONDARY -->
                <button type="button" class="avenir-edu-tab-btn" role="tab" aria-selected="false"
                    aria-controls="avenirEduPanelSenior" data-target="avenirEduPanelSenior">

                    <span class="avenir-edu-tab-icon">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </span>

                    <span class="avenir-edu-tab-text">
                        Senior Secondary
                    </span>

                </button>

            </div>


            <!-- =================================================
             TAB CONTENT
        ================================================== -->

            <div class="avenir-edu-panels-wrap" data-aos="fade-up" data-aos-delay="180" data-aos-duration="900">


                <!-- =================================================
                 PRE PRIMARY
            ================================================== -->

                <div class="avenir-edu-panel is-active" id="avenirEduPanelPre" role="tabpanel">

                    <div class="avenir-edu-panel-grid">

                        <!-- IMAGE -->
                        <div class="avenir-edu-visual">

                            <div class="avenir-edu-image-box">

                                <img src="{{ asset('assets/images/education/pre-primary.jpg') }}" alt="Pre-Primary">

                            </div>


                        </div>


                        <!-- CONTENT -->
                        <div class="avenir-edu-panel-content">



                            <h3>
                                Pre-Primary
                            </h3>

                            <h4>
                                Nursery, Junior KG, Senior KG | Curiosity, Communication and Confidence
                            </h4>

                            <p>
                                Children learn through play, story, movement and conversation
                                rather than through worksheets. The early years build language,
                                early numeracy, motor skills and social confidence, so that
                                children arrive in Grade 1 curious and independent.
                            </p>


                            <a href="{{ route('pre-primary') }}" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                                <span>
                                    Explore More
                                </span>

                                <span class="avenir-why-btn-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </a>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                 PRIMARY
            ================================================== -->

                <div class="avenir-edu-panel" id="avenirEduPanelPrimary" role="tabpanel" hidden>

                    <div class="avenir-edu-panel-grid">

                        <div class="avenir-edu-visual">

                            <div class="avenir-edu-image-box">

                                <img src="{{ asset('assets/images/education/primary.jpg') }}" alt="Primary">

                            </div>

                        </div>


                        <div class="avenir-edu-panel-content">



                            <h3>
                                Primary / Middle Class
                            </h3>

                            <h4>
                                Grades 1 to 8 | Foundation, Exploration and Expression
                            </h4>

                            <p>
                                The academic foundation is set alongside STEM projects,
                                space awareness, mental mathematics and public speaking.
                                Children learn by running experiments, building models,
                                presenting ideas and solving problems they can see around them.
                            </p>


                            <a href="{{ route('primary-middle') }}" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                                <span>
                                    Explore More
                                </span>

                                <span class="avenir-why-btn-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </a>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                 SECONDARY
            ================================================== -->

                <div class="avenir-edu-panel" id="avenirEduPanelSecondary" role="tabpanel" hidden>
                    <div class="avenir-edu-panel-grid">
                        <div class="avenir-edu-visual">
                            <div class="avenir-edu-image-box">
                                <img src="{{ asset('assets/images/education/secondary.jpg') }}" alt="Secondary">
                            </div>

                        </div>

                        <div class="avenir-edu-panel-content">

                            <h3>
                                Secondary
                            </h3>

                            <h4>
                                Grades 9 and 10 | Concept, Application and Innovation
                            </h4>

                            <p>
                                Learning shifts from explanation to discovery. Students
                                research, experiment, code, build and defend their findings,
                                supported by innovation labs, design thinking and projects
                                that cut across subjects.
                            </p>

                            <a href="{{ route('secondary') }}" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                                <span>
                                    Explore More
                                </span>

                                <span class="avenir-why-btn-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>

                    </div>

                </div>


                <!-- =================================================
                 SENIOR SECONDARY
            ================================================== -->

                <div class="avenir-edu-panel" id="avenirEduPanelSenior" role="tabpanel" hidden>
                    <div class="avenir-edu-panel-grid">
                        <div class="avenir-edu-visual">
                            <div class="avenir-edu-image-box">
                                <img src="{{ asset('assets/images/education/senior-secondary.jpg') }}" alt="Senior Secondary">
                            </div>
                        </div>

                        <div class="avenir-edu-panel-content">
                            <h3>
                                Senior Secondary
                            </h3>

                            <h4>
                                Grades 11 and 12 | Specialization, Career Readiness and Future Skills
                            </h4>

                            <p>
                                Students choose their stream and take ownership of their
                                learning through research, case studies and independent study,
                                with structured career counselling, university guidance and
                                competitive examination support.
                            </p>

                            <a href="{{ route('senior-secondary') }}" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                                <span>
                                    Explore More
                                </span>

                                <span class="avenir-why-btn-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </a>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =================================================
             TAB PROGRESS
        ================================================== -->

            <!-- <div class="avenir-edu-progress">

            <button
                type="button"
                class="avenir-edu-progress-item is-active"
                data-tab-index="0"
                aria-label="Pre-Primary"
            ></button>

            <button
                type="button"
                class="avenir-edu-progress-item"
                data-tab-index="1"
                aria-label="Primary"
            ></button>

            <button
                type="button"
                class="avenir-edu-progress-item"
                data-tab-index="2"
                aria-label="Secondary"
            ></button>

            <button
                type="button"
                class="avenir-edu-progress-item"
                data-tab-index="3"
                aria-label="Senior Secondary"
            ></button>

        </div> -->

        </div>

    </section>

    <!-- =========================================================
            EDUCATION TABS SECTION END
        ========================================================= -->

        <!-- =========================================================
            SIGNATURE ENRICHMENT PROGRAMS START
        ========================================================= -->
        <section class="avenir-program-section">
            <div class="avenir-container">
        <!-- =====================================================
             SECTION HEADER
        ====================================================== -->
                <div class="avenir-program-header" data-aos="fade-up" data-aos-duration="850">
                    <!-- <div class="avenir-program-kicker">
                        <span></span>
                        <p>Programs</p>
                        <span></span>
                    </div> -->
                    <h2>
                        Signature Programs
                    </h2>
                    <p class="avenir-program-intro">
                    At Avenir, learning extends beyond textbooks to develop curiosity,
                    enterprise and real-world skills that prepare students for the
                    possibilities of tomorrow.
                    </p>
                </div>
                <!-- =====================================================
                     PROGRAM GRID
                ====================================================== -->
                <div class="avenir-program-grid">
                    @if ($programs->isNotEmpty())
                    {{-- PROGRAMS FROM ADMIN PANEL (Admin > Signature programs, "Show on home page") --}}
                    @foreach ($programs as $program)
                    <article class="avenir-program-card" data-aos="fade-up" data-aos-duration="850"
                        data-aos-delay="{{ ($loop->index + 1) * 100 }}">
                        <div class="avenir-program-image">
                            <img src="{{ $program->image_url ?: asset('assets/images/programs/space-gurukul.jpg') }}" alt="{{ $program->title }}">
                        </div>
                        <div class="avenir-program-content">
                            <h3>
                                {{ $program->title }}
                            </h3>
                            @if ($program->subtitle)
                            <h4>
                                {{ $program->subtitle }}
                            </h4>
                            @endif
                            {!! $program->description !!}
                            @php
                                $programTabs = [
                                    'space gurukul' => 'avenir-space-panel',
                                    'kiddopreneur'  => 'avenir-kiddo-panel',
                                    'moneywise'     => 'avenir-money-panel',
                                ];
                            
                                $tabId = $programTabs[strtolower(trim($program->title))]
                                    ?? 'avenir-space-panel';
                            @endphp
                            <a href="{{ route('signature-program') }}#{{ $tabId }}" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">
                                <span>
                                    Explore
                                </span>
                                <span class="avenir-why-btn-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </article>
                    @endforeach
                    @else
                    {{-- DEFAULT STATIC PROGRAMS (shown until programs are marked "Show on home page" in admin) --}}
                    <!-- =================================================
                         SPACE GURUKUL
                    ================================================== -->
                    <article class="avenir-program-card" data-aos="fade-up" data-aos-duration="850"
                        data-aos-delay="100">
                        <div class="avenir-program-image">
                            <img src="{{ asset('assets/images/programs/space-gurukul.jpg') }}" alt="Space Gurukul">
                        </div>
                        <div class="avenir-program-content">
                            <h3>
                                Space Gurukul
                            </h3>
                            <h4>
                                One-of-a-kind Space and Astronomy Programme |
                                Grades 1 to 10
                            </h4>
                            <p>
                                Space Gurukul takes students from observing the universe
                                to understanding astronomy, rockets, satellites and space
                                technology using equipment, models, experiments and
                                observation. This builds scientific thinking, exploration
                                and a sense of wonder. The aim is to turn ‘why?’ into
                                ‘let me find out’.
                            </p>

                            <a href="{{ route('signature-program') }}" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                                <span>
                                    Explore
                                </span>

                                <span class="avenir-why-btn-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </article>
                    <!-- =================================================
                         KIDDOPRENEUR
                    ================================================== -->
                    <article class="avenir-program-card" data-aos="fade-up" data-aos-duration="850"
                        data-aos-delay="200">
                        <div class="avenir-program-image">
                            <img src="{{ asset('assets/images/programs/kiddopreneur.jpg') }}" alt="Kiddopreneur">
                        </div>
                        <div class="avenir-program-content">
                            <h3>
                                Kiddopreneur
                            </h3>
                            <h4>
                                Entrepreneurship and Innovation Programme |
                                Grade 3 to 10
                            </h4>
                            <p>
                                Kidopreneur takes students through the whole arc of
                                building something. Students learn to identify problems,
                                develop ideas, think about products and customers,
                                understand value and pitch solutions, building
                                entrepreneurial thinking, creativity, teamwork and the
                                confidence to turn ideas into action.
                            </p>
                            <a href="{{ route('signature-program') }}#avenir-kiddo-panel" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                                <span>
                                    Explore
                                </span>

                                <span class="avenir-why-btn-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </article>
                    <!-- =================================================
                         MONEYWISE
                    ================================================== -->
                    <article class="avenir-program-card" data-aos="fade-up" data-aos-duration="850"
                        data-aos-delay="300">
                        <div class="avenir-program-image">
                            <img src="{{ asset('assets/images/programs/moneywise.jpg') }}" alt="MoneyWise">
                        </div>
                        <div class="avenir-program-content">
                            <h3>
                                MoneyWise
                            </h3>
                            <h4>
                                Financial Literacy Program | Grades 1 to 12
                            </h4>
                            <p>
                                Children learn the fundamentals of money management and
                                financial decision-making. Needs and wants in the early
                                years, then banking, budgeting and digital payments, and
                                in later stages credit, investment and financial planning.
                                Children become financially aware long before they become
                                financially independent.
                            </p>
                            <a href="#" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                                <span>
                                    Explore
                                </span>

                                <span class="avenir-why-btn-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </article>
                    @endif
                </div>
                <!-- =====================================================
             AND THERE'S MORE
        ====================================================== -->
                <div class="avenir-program-more" data-aos="fade-up" data-aos-duration="900">
                    <!-- LEFT IMAGE -->
                    <div class="avenir-program-more-image">
                        <img src="{{ asset('assets/images/programs/program-more.jpg') }}" alt="">
                    </div>
                    <!-- TITLE -->
                    <div class="avenir-program-more-title">
                        <h3>
                            And There’s More
                        </h3>
                    </div>
                    <!-- SEPARATOR -->
                    <div class="avenir-program-more-divider"></div>
                    <!-- CONTENT -->
                    <div class="avenir-program-more-content">
                        <p>
                            Dedicated programs for Mental Math, Public Speaking,
                            Vocabulary, GK &amp; Quiz, Value Education and
                            STEM &amp; Innovation.
                        </p>
                    </div>
                    <!-- BUTTON -->
                    <div>
                        <a href="{{ route('signature-program') }}" class="avenir-why-btn avenir-why-btn-white" data-aos="fade-up">

                            <span>
                                Explore All
                            </span>

                            <span class="avenir-why-btn-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>

                        </a>
                    </div>
                </div>
            </div>
        </section>
        <!-- =========================================================
            SIGNATURE ENRICHMENT PROGRAMS END
        ========================================================= -->

        <!--{{-- TESTIMONIALS FROM ADMIN PANEL (Admin > Testimonials).-->
        <!--     Same design as the section above; shown only when active testimonials exist. --}}-->
        <!--@if ($testimonials->isNotEmpty())-->
        <!--<section class="avenir-testimonial-section">-->
        <!--    <div class="avenir-testimonial-overlay"></div>-->
        <!--    <div class="avenir-container">-->
        <!--        <div class="avenir-testimonial-heading" data-aos="fade-up" data-aos-duration="800">-->
        <!--            <div class="avenir-testimonial-kicker">-->
        <!--                <span></span>-->
        <!--                <p>Testimonials</p>-->
        <!--                <span></span>-->
        <!--            </div>-->
        <!--            <h2>What Parents Say</h2>-->
        <!--        </div>-->
        <!--        <div class="swiper avenir-testimonial-swiper" data-aos="fade-up" data-aos-delay="100"-->
        <!--            data-aos-duration="900">-->
        <!--            <div class="swiper-wrapper">-->
        <!--                @foreach ($testimonials as $testimonial)-->
        <!--                <div class="swiper-slide">-->
        <!--                    <div class="avenir-testimonial-card">-->
        <!--                        <div class="avenir-testimonial-quote">-->
        <!--                            “-->
        <!--                        </div>-->
        <!--                        <p class="avenir-testimonial-text">-->
        <!--                            {{ $testimonial->message }}-->
        <!--                        </p>-->
        <!--                        <div class="avenir-testimonial-line"></div>-->
        <!--                        <h4>-->
        <!--                            {{ $testimonial->name }}-->
        <!--                        </h4>-->
        <!--                        @if ($testimonial->designation)-->
        <!--                        <span>-->
        <!--                            {{ $testimonial->designation }}-->
        <!--                        </span>-->
        <!--                        @endif-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--                @endforeach-->
        <!--            </div>-->

        <!--            <button class="avenir-testimonial-prev" aria-label="Previous testimonial">-->
        <!--                <i class="fa-solid fa-chevron-left"></i>-->
        <!--            </button>-->
        <!--            <button class="avenir-testimonial-next" aria-label="Next testimonial">-->
        <!--                <i class="fa-solid fa-chevron-right"></i>-->
        <!--            </button>-->

        <!--            <div class="avenir-testimonial-pagination"></div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</section>-->
        <!--@endif-->

        <!-- =========================================================
            WHY CHOOSE AVENIR SECTION START
        ========================================================= -->

    <section class="avenir-why-section">

        <!-- Decorative Circle -->
        <div class="avenir-why-big-circle"></div>

        <div class="avenir-container">

            <div class="avenir-why-grid">

                <!-- =================================================
                        LEFT CONTENT
                    ================================================== -->

                <div class="avenir-why-content" data-aos="fade-right" data-aos-duration="900">

                    <!-- Small Label -->

                    <!-- <div class="avenir-why-kicker">
                            <span></span>
                            <p>
                                Why Choose
                            </p>
                            <span></span>
                        </div> -->

                    <!-- Main Heading -->
                    <h2 class="avenir-why-title">
                        Why Choose Avenir ?
                    </h2>

                    <span>If you are looking for the best international school in Ahmedabad or the best CBSE school in Ahmedabad for your child, Avenir is an ideal choice.</span>


                    <!-- =================================================
                     POINT 1
                ================================================== -->

                    <div class="avenir-why-point" data-aos="fade-up" data-aos-delay="100" style="margin-top:20px;">

                        <h3>
                            A foundation built for understanding
                        </h3>

                        <p>
                            CBSE aligned with NEP 2020, and Cambridge International Education set the academic frame.
                            Within it, children question, test and apply what they
                            learn rather than memorise it. Language, mathematics
                            and science skills are strengthened through regular
                            practice. A lesson is learnt when a student can
                            actually use it.
                        </p>

                    </div>


                    <!-- =================================================
                     POINT 2
                ================================================== -->

                    <div class="avenir-why-point" data-aos="fade-up" data-aos-delay="180">

                        <h3>
                            Every dimension of a child matters
                        </h3>

                        <p>
                            Academics, physical health, creativity, social ability,
                            emotional steadiness and character are followed as
                            closely as one another. Sport, art, music and
                            conversation are built into the timetable alongside
                            academic learning. Because growing up well takes more
                            than knowing the right answers.
                        </p>

                    </div>


                    <!-- =================================================
                     BUTTON
                ================================================== -->

                    <a href="{{ route('why-choose') }}" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                        <span>
                            Read More
                        </span>

                        <span class="avenir-why-btn-arrow">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </a>

                </div>

                <!-- =================================================
                        RIGHT IMAGE
                    ================================================== -->

                <div class="avenir-why-visual" data-aos="fade-left" data-aos-duration="1000">

                    <!-- Image Frame -->
                    <div class="avenir-why-image">

                        <img src="{{ asset('assets/images/education/why-choose-avenir.jpg') }}"
                            alt="Students learning together at Avenir International School">

                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
            WHY CHOOSE AVENIR SECTION END
        ========================================================= -->

        <!-- =========================================================
            AFFILIATIONS SECTION START
        ========================================================= -->

        <!-- <section class="avenir-affiliations-section">-->

        <!--    <div class="avenir-container">-->

        <!--        <div class="avenir-affiliations-header" data-aos="fade-up" data-aos-duration="900">-->

        <!--            <h2>-->
        <!--                Affiliations-->
        <!--            </h2>-->

        <!--            <p>-->
        <!--                Avenir combines the academic strength of CBSE and Cambridge-->
        <!--                with an approach to learning designed for an increasingly-->
        <!--                connected world.-->
        <!--            </p>-->

        <!--        </div>-->


        <!--        <div class="swiper avenir-affiliations-swiper" data-aos="fade-up" data-aos-delay="120"-->
        <!--            data-aos-duration="950">-->

        <!--            <div class="swiper-wrapper">-->

        <!--                <div class="swiper-slide">-->
        <!--                    <div class="avenir-affiliation-card">-->
        <!--                        <img src="{{ asset('assets/images/cbse-logo.png') }}" alt="CBSE">-->
        <!--                    </div>-->
        <!--                </div>-->

                        
        <!--                <div class="swiper-slide">-->
        <!--                    <div class="avenir-affiliation-card">-->
        <!--                        <img src="{{ asset('assets/images/cambridge-logo.png') }}"-->
        <!--                            alt="Cambridge Assessment International Education">-->
        <!--                    </div>-->
        <!--                </div>-->

                        
        <!--                <div class="swiper-slide">-->
        <!--                    <div class="avenir-affiliation-card">-->
        <!--                        <img src="{{ asset('assets/images/cbse-logo.png') }}" alt="CBSE">-->
        <!--                    </div>-->
        <!--                </div>-->

        <!--                <div class="swiper-slide">-->
        <!--                    <div class="avenir-affiliation-card">-->
        <!--                        <img src="{{ asset('assets/images/cambridge-logo.png') }}"-->
        <!--                            alt="Cambridge Assessment International Education">-->
        <!--                    </div>-->
        <!--                </div>-->


        <!--                <div class="swiper-slide">-->
        <!--                    <div class="avenir-affiliation-card">-->
        <!--                        <img src="{{ asset('assets/images/cbse-logo.png') }}" alt="CBSE">-->
        <!--                    </div>-->
        <!--                </div>-->

                        
        <!--                <div class="swiper-slide">-->
        <!--                    <div class="avenir-affiliation-card">-->
        <!--                        <img src="{{ asset('assets/images/cambridge-logo.png') }}"-->
        <!--                            alt="Cambridge Assessment International Education">-->
        <!--                    </div>-->
        <!--                </div>-->

        <!--            </div>-->


        <!--            <button class="avenir-affiliations-prev" aria-label="Previous affiliation">-->
        <!--                <i class="fa-solid fa-angle-left"></i>-->
        <!--            </button>-->

        <!--            <button class="avenir-affiliations-next" aria-label="Next affiliation">-->
        <!--                <i class="fa-solid fa-angle-right"></i>-->
        <!--            </button>-->

                    

        <!--        </div>-->

        <!--    </div>-->

        <!--</section> -->

        <!-- =========================================================
            AFFILIATIONS SECTION END
        ========================================================= -->

        <!-- =========================================================
            ADMISSIONS INQUIRY SECTION START
        ========================================================= -->

        <section class="avenir-inquiry-section">

            <!-- Dark overlay -->
            <div class="avenir-inquiry-overlay"></div>

            <div class="avenir-container">

                <div class="avenir-inquiry-layout">

                    <!-- Empty left side intentionally kept
                 to expose the background image -->
                    <div class="avenir-inquiry-space"></div>


                    <!-- =================================================
                 INQUIRY FORM
            ================================================== -->

                    <div class="avenir-inquiry-box" data-aos="fade-left" data-aos-duration="1000">

                        <div class="avenir-inquiry-heading" data-aos="fade-up" data-aos-delay="100">

                            <h2>
                                Admissions Inquiry
                            </h2>

                            <p>
                                Tell us about your child and our admissions team
                                will be in touch.
                            </p>

                        </div>


                        <form action="{{ route('form.admission-inquiry') }}" method="POST" class="avenir-inquiry-form" data-avenir-form>
                            @csrf

                            <!-- ROW 1 -->
                            <div class="avenir-inquiry-row">

                                <div class="avenir-inquiry-field" data-aos="fade-up" data-aos-delay="150">
                                    <input type="text" name="parent_name" placeholder="Parent’s Name"
                                        aria-label="Parent's Name" required>
                                </div>


                                <div class="avenir-inquiry-field" data-aos="fade-up" data-aos-delay="200">
                                    <input type="email" name="email" placeholder="Email Address"
                                        aria-label="Email Address" required>
                                </div>

                            </div>


                            <!-- ROW 2 -->
                            <div class="avenir-inquiry-row">

                                <div class="avenir-inquiry-field" data-aos="fade-up" data-aos-delay="250">
                                    <input type="tel" name="phone" placeholder="Primary Contact" aria-label="Phone Number"
                                        required>
                                </div>

                                <div class="avenir-inquiry-field" data-aos="fade-up" data-aos-delay="250">
                                    <input type="tel" name="Secondary_Contact" placeholder="Secondary Contact" aria-label="Secondary Contact"
                                        required>
                                </div>

                            </div>

                    
                            <!-- GRADE -->
                            <div class="avenir-inquiry-row">
                              <div class="avenir-inquiry-field" data-aos="fade-up" data-aos-delay="300">
                                    <input type="text" name="child_name" placeholder="Child’s Name"
                                        aria-label="Child's Name" required>
                                </div>

                                <div class="avenir-inquiry-field avenir-inquiry-field-full" data-aos="fade-up"
                                    data-aos-delay="350">

                                    <select name="grade" aria-label="Grade Applying For" required>
                                        <option value="" selected disabled>
                                            Grade Applying For
                                        </option>

                                        <option value="Nursery">Nursery</option>
                                        <option value="Jr KG">Jr KG</option>
                                        <option value="Sr KG">Sr KG</option>
                                        <option value="Grade 1">Grade 1</option>
                                        <option value="Grade 2">Grade 2</option>
                                        <option value="Grade 3">Grade 3</option>
                                        <option value="Grade 4">Grade 4</option>
                                        <option value="Grade 5">Grade 5</option>
                                        <option value="Grade 6">Grade 6</option>
                                        <option value="Grade 7">Grade 7</option>
                                        <option value="Grade 8">Grade 8</option>
                                        <option value="Grade 9">Grade 9</option>
                                        <option value="Grade 10">Grade 10</option>
                                        <option value="Grade 11">Grade 11</option>
                                        <option value="Grade 12">Grade 12</option>
                                    </select>

                                </div>
                            </div>


                            <!-- MESSAGE -->
                            <div class="avenir-inquiry-field avenir-inquiry-field-full" data-aos="fade-up"
                                data-aos-delay="400">

                                <textarea name="message" placeholder="Message (optional)"
                                    aria-label="Message"></textarea>

                            </div>


                            <!-- BUTTON -->
                            <div class="avenir-inquiry-submit-wrap" data-aos="fade-up" data-aos-delay="450">

                                <button type="submit" class="avenir-inquiry-submit">
                                    <span>
                                        Submit Inquiry
                                    </span>
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </section>

        <!-- =========================================================
            ADMISSIONS INQUIRY SECTION END
        ========================================================= -->

        
@include('frontend.partials.footer')
    </main>
    <!-- Custom JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @include('frontend.partials.form-scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const avenirTestimonialSwiper = new Swiper(
                ".avenir-testimonial-swiper",
                {
                    speed: 800,
                    loop: true,
                    grabCursor: true,
                    watchSlidesProgress: true,
                    spaceBetween: 20,
                    /* ===============================================
                       AUTOPLAY
                    =============================================== */
                    autoplay: {
                        delay: 4500,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    },
                    /* ===============================================
                       NAVIGATION
                    =============================================== */
                    navigation: {
                        nextEl: ".avenir-testimonial-next",
                        prevEl: ".avenir-testimonial-prev",
                    },
                    /* ===============================================
                       PAGINATION
                    =============================================== */
                    pagination: {
                        el: ".avenir-testimonial-pagination",
                        clickable: true,
                    },
                    /* ===============================================
                       RESPONSIVE
                    =============================================== */
                    breakpoints: {
                        /* Mobile */
                        0: {
                            slidesPerView: 1,
                            spaceBetween: 14,
                        },
                        /* Tablet */
                        768: {
                            slidesPerView: 2,
                            spaceBetween: 18,
                        },
                        /* Normal desktop */
                        1200: {
                            slidesPerView: 3,
                            spaceBetween: 22,
                        },
                        /* Bigger desktop */
                        1600: {
                            slidesPerView: 3,
                            spaceBetween: 24,
                        }
                    }
                }
            );
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const avenirAffiliationsSwiper = new Swiper(
                ".avenir-affiliations-swiper",
                {
                    loop: true,
                    speed: 850,
                    grabCursor: true,
                    centeredSlides: false,
                    watchOverflow: true,

                    autoplay: {
                        delay: 2800,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    },

                    navigation: {
                        nextEl: ".avenir-affiliations-next",
                        prevEl: ".avenir-affiliations-prev",
                    },

                    pagination: {
                        el: ".avenir-affiliations-pagination",
                        clickable: true,
                    },

                    breakpoints: {
                        0: {
                            slidesPerView: 2,
                            slidesPerGroup: 1,
                            spaceBetween: 14,
                        },

                        576: {
                            slidesPerView: 2,
                            slidesPerGroup: 1,
                            spaceBetween: 16,
                        },

                        768: {
                            slidesPerView: 3,
                            slidesPerGroup: 1,
                            spaceBetween: 18,
                        },

                        1200: {
                            slidesPerView: 4,
                            slidesPerGroup: 1,
                            spaceBetween: 20,
                        },

                        1400: {
                            slidesPerView: 5,
                            slidesPerGroup: 1,
                            spaceBetween: 20,
                        },

                        1600: {
                            slidesPerView: 6,
                            slidesPerGroup: 1,
                            spaceBetween: 18,
                        }
                    }
                }
            );

        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const tabButtons =
                document.querySelectorAll(".avenir-edu-tab-btn");

            const panels =
                document.querySelectorAll(".avenir-edu-panel");

            const progressItems =
                document.querySelectorAll(".avenir-edu-progress-item");


            function activateEducationTab(index) {

                tabButtons.forEach((button, buttonIndex) => {

                    const isActive =
                        buttonIndex === index;

                    button.classList.toggle(
                        "is-active",
                        isActive
                    );

                    button.setAttribute(
                        "aria-selected",
                        isActive ? "true" : "false"
                    );

                });


                panels.forEach((panel, panelIndex) => {

                    const isActive =
                        panelIndex === index;

                    panel.classList.toggle(
                        "is-active",
                        isActive
                    );

                    panel.hidden =
                        !isActive;

                });


                progressItems.forEach((item, itemIndex) => {

                    item.classList.toggle(
                        "is-active",
                        itemIndex === index
                    );

                });

            }


            /* TAB CLICK */

            tabButtons.forEach((button, index) => {

                button.addEventListener(
                    "click",
                    function () {

                        activateEducationTab(index);

                    }
                );

            });


            /* BOTTOM PROGRESS CLICK */

            progressItems.forEach((item, index) => {

                item.addEventListener(
                    "click",
                    function () {

                        activateEducationTab(index);

                    }
                );

            });


            /* KEYBOARD LEFT / RIGHT */

            tabButtons.forEach((button, index) => {

                button.addEventListener(
                    "keydown",
                    function (event) {

                        let nextIndex = index;


                        if (event.key === "ArrowRight") {

                            nextIndex =
                                (index + 1) %
                                tabButtons.length;

                        }


                        if (event.key === "ArrowLeft") {

                            nextIndex =
                                (index - 1 + tabButtons.length) %
                                tabButtons.length;

                        }


                        if (nextIndex !== index) {

                            event.preventDefault();

                            activateEducationTab(nextIndex);

                            tabButtons[nextIndex].focus();

                        }

                    }
                );

            });

        });
    </script>
</body>

</html>