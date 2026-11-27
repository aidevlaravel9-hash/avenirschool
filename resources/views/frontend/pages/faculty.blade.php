@include('frontend.partials.header')


<!-- =========================================================
     INNER PAGE BREADCRUMB (UNCHANGED)
========================================================= -->
<section class="avenir-breadcrumb" style="background-image: url('{{ asset('assets/images/breadcrumb.jpg') }}');">
    <div class="avenir-breadcrumb-overlay"></div>
    <div class="avenir-container">
        <div class="avenir-breadcrumb-content" data-aos="fade-right" data-aos-duration="900">
            <h1 class="avenir-breadcrumb-title">Faculty &amp; Staff</h1>
            <nav class="avenir-breadcrumb-nav" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="avenir-breadcrumb-home" aria-label="Home"><i class="fa-solid fa-house"></i></a>
                <span class="avenir-breadcrumb-separator"><i class="fa-solid fa-angle-right"></i></span>
                <a href="#" class="avenir-breadcrumb-link">About Us</a>
                <span class="avenir-breadcrumb-separator"><i class="fa-solid fa-angle-right"></i></span>
                <span class="avenir-breadcrumb-current">Faculty &amp; Staff</span>
            </nav>
        </div>
    </div>
</section>

<!-- =========================================================
     DIRECTOR'S PERSPECTIVE
========================================================= -->
<section class="avenir-directors" id="faculty-staff">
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
                <h2>Faculty &amp; Staff</h2>
                <span aria-hidden="true"></span>
            </div>
            <span class="avenir-directors-heading-underline" aria-hidden="true"></span>
        </div>

        <div class="avenir-directors-grid">
            {{-- FACULTY & STAFF FROM ADMIN PANEL (Admin > Faculty & Staff) --}}
            @forelse ($faculty as $member)
            <article class="avenir-directors-card" data-aos="fade-up" data-aos-duration="850" @if ($loop->index % 3) data-aos-delay="{{ ($loop->index % 3) * 100 }}" @endif>
                <div class="avenir-directors-portrait">
                    <img src="{{ $member->image_url ?: asset('assets/images/director-portrait-1.png') }}" alt="{{ $member->name }}" loading="lazy">
                </div>
                @if ($member->short_description)
                <div class="avenir-directors-quote" aria-hidden="true"><i class="fa-solid fa-quote-left"></i></div>
                <p class="avenir-directors-message">
                    {{ $member->short_description }}
                </p>
                @endif
                <div class="avenir-directors-card-bottom">
                    <div class="avenir-directors-ornament" aria-hidden="true"><span></span><b>• • •</b><span></span></div>
                    <div class="avenir-directors-author">
                        <h3>{{ $member->name }}</h3>
                        <p>{{ $member->designation }}@if ($member->qualification) | {{ $member->qualification }}@endif</p>
                    </div>
                </div>
            </article>
            @empty
            <p>Faculty details will be updated soon.</p>
            @endforelse
        </div>
    </div>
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
