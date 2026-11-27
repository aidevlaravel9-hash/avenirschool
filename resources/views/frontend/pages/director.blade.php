@include('frontend.partials.header')

<!-- Director page styles: loads independently of global style.css -->
<link rel="stylesheet" href="{{ asset('assets/css/directors-perspective.css?v=2') }}">

<!-- =========================================================
     INNER PAGE BREADCRUMB (UNCHANGED)
========================================================= -->
<section class="avenir-breadcrumb" style="background-image: url('{{ asset('assets/images/breadcrumb.jpg') }}');">
    <div class="avenir-breadcrumb-overlay"></div>
    <div class="avenir-container">
        <div class="avenir-breadcrumb-content" data-aos="fade-right" data-aos-duration="900">
            <h1 class="avenir-breadcrumb-title">Directors' Perspective</h1>
            <nav class="avenir-breadcrumb-nav" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="avenir-breadcrumb-home" aria-label="Home"><i class="fa-solid fa-house"></i></a>
                <span class="avenir-breadcrumb-separator"><i class="fa-solid fa-angle-right"></i></span>
                <a href="#" class="avenir-breadcrumb-link">About Us</a>
                <span class="avenir-breadcrumb-separator"><i class="fa-solid fa-angle-right"></i></span>
                <span class="avenir-breadcrumb-current">Directors' Perspective</span>
            </nav>
        </div>
    </div>
</section>

<!-- =========================================================
     DIRECTOR'S PERSPECTIVE
========================================================= -->
<section class="avenir-directors" id="directors-perspective">
    <div class="avenir-container">
        <div class="avenir-directors-heading" data-aos="fade-up" data-aos-duration="850">
            <div class="avenir-directors-emblem" aria-hidden="true">
                <svg viewBox="0 0 110 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M55 43C44 35 28 34 9 39M55 43C66 35 82 34 101 39M55 49C42 41 26 41 7 46M55 49C68 41 84 41 103 46M55 55C40 47 23 47 5 53M55 55C70 47 87 47 105 53" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                    <path d="M54 36C44 29 36 16 42 4C50 9 57 23 54 36Z" fill="var(--avenir-gold)"/>
                    <path d="M57 38C66 30 78 26 80 9C65 12 55 24 57 38Z" fill="var(--avenir-gold)"/>
                </svg>
            </div>
            <div class="avenir-directors-heading-row">
                <span aria-hidden="true"></span>
                <h2>Directors' Perspective</h2>
                <span aria-hidden="true"></span>
            </div>
            <span class="avenir-directors-heading-underline" aria-hidden="true"></span>
        </div>

        <div class="avenir-directors-grid">
            {{-- PRINCIPAL MESSAGE FROM ADMIN PANEL (Admin > Principal Message) --}}
            @if ($principal)
            <article class="avenir-directors-card" data-aos="fade-up" data-aos-duration="850">
                <div class="avenir-directors-portrait">
                    <img src="{{ $principal->photo_url ?: asset('assets/images/director-portrait-1.png') }}" alt="{{ $principal->name }}" loading="lazy">
                </div>
                <div class="avenir-directors-quote" aria-hidden="true"><i class="fa-solid fa-quote-left"></i></div>
                <p class="avenir-directors-message">
                    {!! nl2br(e($principal->message)) !!}
                </p>
                <div class="avenir-directors-card-bottom">
                    <div class="avenir-directors-ornament" aria-hidden="true"><span></span><b>• • •</b><span></span></div>
                    <div class="avenir-directors-author">
                        <h3>{{ $principal->name }}</h3>
                        <p>{{ $principal->designation ?: 'Principal' }}, Avenir International School</p>
                    </div>
                </div>
            </article>
            @endif
            <!-- DIRECTOR 1 -->
            <article class="avenir-directors-card" data-aos="fade-up" data-aos-duration="850">
                <div class="avenir-directors-portrait">
                    <img src="{{ asset('assets/images/director-portrait-1.png') }}" alt="Illustrative portrait for Shri Vishnubhai Desai" loading="lazy">
                </div>
                <div class="avenir-directors-quote" aria-hidden="true"><i class="fa-solid fa-quote-left"></i></div>
                <p class="avenir-directors-message">
                    A great school is not defined by its facilities or achievements. It is built on strong values, committed educators and a learning environment that helps every child develop knowledge, character and the confidence to shape tomorrow.
                </p>
                <div class="avenir-directors-card-bottom">
                    <div class="avenir-directors-ornament" aria-hidden="true"><span></span><b>• • •</b><span></span></div>
                    <div class="avenir-directors-author">
                        <h3>Shri Vishnubhai Desai</h3>
                        <p>Director, Avenir International School</p>
                    </div>
                </div>
            </article>

            <!-- DIRECTOR 2 -->
            <article class="avenir-directors-card" data-aos="fade-up" data-aos-duration="850" data-aos-delay="100">
                <div class="avenir-directors-portrait">
                    <img src="{{ asset('assets/images/director-portrait-2.png') }}" alt="Illustrative portrait for Mr. Brijesh Barot" loading="lazy">
                </div>
                <div class="avenir-directors-quote" aria-hidden="true"><i class="fa-solid fa-quote-left"></i></div>
                <p class="avenir-directors-message">
                    Every child deserves a holistic education that brings out their fullest potential. By balancing academic learning with values, life skills and opportunities to grow, Avenir seeks to help young people become thoughtful citizens, responsible leaders and lifelong learners.
                </p>
                <div class="avenir-directors-card-bottom">
                    <div class="avenir-directors-ornament" aria-hidden="true"><span></span><b>• • •</b><span></span></div>
                    <div class="avenir-directors-author">
                        <h3>Mr. Brijesh Barot</h3>
                        <p>Director, Avenir International School</p>
                    </div>
                </div>
            </article>

            <!-- DIRECTOR 3 -->
            <article class="avenir-directors-card" data-aos="fade-up" data-aos-duration="850" data-aos-delay="200">
                <div class="avenir-directors-portrait">
                    <img src="{{ asset('assets/images/director-portrait-3.png') }}" alt="Illustrative portrait for Mr. Ankit Shah" loading="lazy">
                </div>
                <div class="avenir-directors-quote" aria-hidden="true"><i class="fa-solid fa-quote-left"></i></div>
                <p class="avenir-directors-message">
                    The classroom should be a place where curiosity leads to understanding and ideas become action. At Avenir, we seek to bring learning to life through experiential approaches that encourage critical thinking, collaboration, innovation and practical problem-solving.
                </p>
                <div class="avenir-directors-card-bottom">
                    <div class="avenir-directors-ornament" aria-hidden="true"><span></span><b>• • •</b><span></span></div>
                    <div class="avenir-directors-author">
                        <h3>Mr. Ankit Shah</h3>
                        <p>Director, Avenir International School</p>
                    </div>
                </div>
            </article>
        </div>
    </div>
    <img class="avenir-directors-campus" src="{{ asset('assets/images/directors-campus-sketch.png') }}" alt="" aria-hidden="true" loading="lazy">
</section>

@include('frontend.partials.footer')

<!-- =========================================================
     SCRIPTS (UNCHANGED)
========================================================= -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
