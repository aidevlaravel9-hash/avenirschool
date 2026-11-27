@include('frontend.partials.header')


    <!-- =========================================================
        INNER PAGE BREADCRUMB START
    ========================================================= -->

    <section class="avenir-breadcrumb" style="background-image: url('{{ asset('assets/images/breadcrumb.jpg') }}');">

        <!-- Overlay -->
        <div class="avenir-breadcrumb-overlay"></div>


        <div class="avenir-container">

            <div class="avenir-breadcrumb-content" data-aos="fade-right" data-aos-duration="900">

               

                <!-- PAGE TITLE -->
                <h1 class="avenir-breadcrumb-title">
                    {{ $title }}
                </h1>

                <!-- BREADCRUMB -->
                <nav class="avenir-breadcrumb-nav" aria-label="Breadcrumb">

                    <a href="{{ route('home') }}" class="avenir-breadcrumb-home" aria-label="Home">
                        <i class="fa-solid fa-house"></i>
                    </a>

                    <span class="avenir-breadcrumb-separator">
                        <i class="fa-solid fa-angle-right"></i>
                    </span>

                    <span class="avenir-breadcrumb-current">
                        {{ $title }}
                    </span>

                </nav>

            </div>

        </div>

    </section>

    <!-- =========================================================
        {{ strtoupper($title) }} MAIN SECTION
        (Admin > Pages & SEO > Description; h3 = numbered card)
    ========================================================= -->
    <section class="avenir-{{ $prefix }}-page" id="{{ $key }}">

        <div class="avenir-container">

            <!-- INTRODUCTION -->
            @if (trim($intro) !== '')
            <header class="avenir-{{ $prefix }}-intro" data-aos="fade-up" data-aos-duration="800">

                <span class="avenir-{{ $prefix }}-intro-line" aria-hidden="true"></span>

                {!! $intro !!}

            </header>
            @endif

            <!-- AUTOMATIC NUMBERED SECTIONS -->
            <div class="avenir-{{ $prefix }}-sections">

                @foreach ($parts as $index => $sectionHtml)
                <article class="avenir-{{ $prefix }}-card" id="{{ $key }}-section-{{ $index + 1 }}" data-aos="fade-up"
                    data-aos-duration="750">

                    <!-- SECTION NUMBER -->
                    <span class="avenir-{{ $prefix }}-number" aria-hidden="true">
                        {{ $index + 1 }}
                    </span>

                    <!-- EDITOR CONTENT -->
                    <div class="avenir-{{ $prefix }}-card-content">
                        {!! $sectionHtml !!}
                    </div>

                </article>
                @endforeach

            </div>

        </div>

    </section>


@include('frontend.partials.footer')
    <!-- Custom JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>