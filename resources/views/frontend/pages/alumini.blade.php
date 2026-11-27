@include('frontend.partials.header')


    <!-- =========================================================
        INNER PAGE BREADCRUMB START
    ========================================================= -->

    <section class="avenir-breadcrumb" style="background-image: url('{{ asset('assets/images/breadcrumb.jpg') }}');">

        <!-- Overlay -->
        <div class="avenir-breadcrumb-overlay"></div>


        <div class="avenir-container">

            <div class="avenir-breadcrumb-content" data-aos="fade-right" data-aos-duration="900">

                <!-- SMALL LABEL -->
                <div class="avenir-breadcrumb-kicker">

                    

                </div>

                <!-- PAGE TITLE -->
                <h1 class="avenir-breadcrumb-title">
                    Alumini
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
                        Alumini
                    </span>

                </nav>

            </div>

        </div>

    </section>

    <!-- =========================================================
     ALUMNI SECTION START
========================================================= -->

    <section class="avenir-alumni-section">

        <div class="avenir-container">

            <div class="avenir-alumni-list">
                @if ($alumni->isNotEmpty())
                {{-- ALUMNI FROM ADMIN PANEL (Admin > Alumni) --}}
                @foreach ($alumni as $alumnus)
                <article class="avenir-alumni-item">

                    <!-- IMAGE -->
                    <div class="avenir-alumni-visual" data-aos="{{ $loop->odd ? 'fade-right' : 'fade-left' }}" data-aos-duration="900">

                        <div class="avenir-alumni-image">

                            <img src="{{ $alumnus->photo_url ?: asset('assets/images/avenir-center-shield.png') }}" alt="{{ $alumnus->name }}">

                        </div>

                        <span class="avenir-alumni-image-line"></span>

                    </div>


                    <!-- CONTENT -->
                    <div class="avenir-alumni-content" data-aos="{{ $loop->odd ? 'fade-left' : 'fade-right' }}" data-aos-duration="900">

                        <h2>
                            {{ $alumnus->name }}
                        </h2>

                        <div class="avenir-alumni-year">
                            <p>
                                Year of Passing - {{ $alumnus->year_of_passing }}
                            </p>
                        </div>

                        <div class="avenir-alumni-description">

                            {!! $alumnus->description !!}

                        </div>

                    </div>

                </article>
                @endforeach
                @else
                {{-- DEFAULT STATIC ALUMNI (shown until alumni are added in admin) --}}


                <!-- =================================================
                 ALUMNI 1
            ================================================== -->

                <article class="avenir-alumni-item">

                    <!-- IMAGE -->
                    <div class="avenir-alumni-visual" data-aos="fade-right" data-aos-duration="900">

                        <div class="avenir-alumni-image">

                            <img src="{{ asset('assets/images/alumni-1.jpg') }}" alt="Aarav Shah">

                        </div>

                        <span class="avenir-alumni-image-line"></span>

                    </div>


                    <!-- CONTENT -->
                    <div class="avenir-alumni-content" data-aos="fade-left" data-aos-duration="900">

                     

                        <h2>
                            Aarav Shah
                        </h2>

                        <div class="avenir-alumni-year">
                            <p>
                                Year of Passing - 2022
                            </p>
                        </div>

                        <div class="avenir-alumni-description">

                            <p>
                                My years at Avenir played an important role in shaping the way
                                I learn, communicate and approach new opportunities. The school
                                encouraged me to look beyond textbooks, ask meaningful questions
                                and participate actively in different academic and co-curricular
                                experiences.
                            </p>

                            <p>
                                The guidance of my teachers, the friendships I built and the
                                opportunities to take responsibility helped me become more
                                independent and confident. The values and learning habits I
                                developed at Avenir continue to support me as I move forward
                                in my academic journey.
                            </p>

                        </div>

                    </div>

                </article>


                <!-- =================================================
                 ALUMNI 2
            ================================================== -->

                <article class="avenir-alumni-item">

                    <!-- IMAGE -->
                    <div class="avenir-alumni-visual" data-aos="fade-left" data-aos-duration="900">

                        <div class="avenir-alumni-image">

                            <img src="{{ asset('assets/images/alumni-2.jpg') }}" alt="Riya Patel">

                        </div>

                        <span class="avenir-alumni-image-line"></span>

                    </div>


                    <!-- CONTENT -->
                    <div class="avenir-alumni-content" data-aos="fade-right" data-aos-duration="900">

                    

                        <h2>
                            Riya Patel
                        </h2>

                        <div class="avenir-alumni-year">

                            
                            <p>
                                Year of Passing - 2021
                            </p>

                        </div>

                        <div class="avenir-alumni-description">

                            <p>
                                Avenir gave me an environment where I could explore my interests,
                                express my ideas and learn with confidence. Along with academics,
                                the school encouraged creativity, communication, teamwork and
                                participation in activities that helped me discover my strengths.
                            </p>

                            <p>
                                What I value most is the support I received from my teachers.
                                They encouraged us to think independently rather than simply
                                follow answers. Those experiences have stayed with me and continue
                                to influence how I approach learning and personal growth.
                            </p>

                        </div>

                    </div>

                </article>


                <!-- =================================================
                 ALUMNI 3
            ================================================== -->

                <article class="avenir-alumni-item">

                    <div class="avenir-alumni-visual" data-aos="fade-right" data-aos-duration="900">

                        <div class="avenir-alumni-image">

                            <img src="{{ asset('assets/images/alumni-3.jpg') }}" alt="Kabir Mehta">

                        </div>

                        <span class="avenir-alumni-image-line"></span>

                    </div>


                    <div class="avenir-alumni-content" data-aos="fade-left" data-aos-duration="900">

                       

                        <h2>
                            Kabir Mehta
                        </h2>

                        <div class="avenir-alumni-year">

                            

                            <p>
                                Year of Passing - 2020
                            </p>

                        </div>

                        <div class="avenir-alumni-description">

                            <p>
                                My school journey at Avenir was about much more than completing
                                lessons and examinations. It helped me understand the importance
                                of curiosity, discipline and working with others while giving me
                                opportunities to explore different interests.
                            </p>

                            <p>
                                Whether it was classroom learning, projects, activities or
                                conversations with teachers, every experience contributed to my
                                growth. I left school with a stronger academic foundation as well
                                as the confidence to adapt to new environments and challenges.
                            </p>

                        </div>

                    </div>

                </article>


                <!-- =================================================
                 ALUMNI 4
            ================================================== -->

                <article class="avenir-alumni-item">

                    <div class="avenir-alumni-visual" data-aos="fade-left" data-aos-duration="900">

                        <div class="avenir-alumni-image">

                            <img src="{{ asset('assets/images/alumni-4.jpg') }}" alt="Ananya Desai">

                        </div>

                        <span class="avenir-alumni-image-line"></span>

                    </div>


                    <div class="avenir-alumni-content" data-aos="fade-right" data-aos-duration="900">

                    

                        <h2>
                            Ananya Desai
                        </h2>

                        <div class="avenir-alumni-year">

                           

                            <p>
                                Year of Passing - 2019
                            </p>

                        </div>

                        <div class="avenir-alumni-description">

                            <p>
                                Avenir was a place where I was encouraged to grow both academically
                                and personally. The learning environment gave me the freedom to
                                participate, communicate openly and develop interests beyond the
                                regular curriculum.
                            </p>

                            <p>
                                My time at school helped me become more responsible, organised and
                                confident in making decisions. I continue to carry the lessons,
                                friendships and experiences from Avenir with me as I take on new
                                opportunities in life.
                            </p>
                        </div>
                    </div>
                </article>
                @endif
            </div>
        </div>
    </section>

    <!-- =========================================================
     ALUMNI SECTION END
========================================================= -->

    
@include('frontend.partials.footer')
    <!-- Custom JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>