@include('frontend.partials.header')

<!-- =========================================================
     INNER PAGE BREADCRUMB (UNCHANGED)
========================================================= -->
<section class="avenir-breadcrumb" style="background-image: url('{{ asset('assets/images/breadcrumb.jpg') }}');">
    <div class="avenir-breadcrumb-overlay"></div>
    <div class="avenir-container">
        <div class="avenir-breadcrumb-content" data-aos="fade-right" data-aos-duration="900">
            <h1 class="avenir-breadcrumb-title">Why Choose Avenir</h1>
            <nav class="avenir-breadcrumb-nav" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="avenir-breadcrumb-home" aria-label="Home"><i class="fa-solid fa-house"></i></a>
                <span class="avenir-breadcrumb-separator"><i class="fa-solid fa-angle-right"></i></span>
                <a href="#" class="avenir-breadcrumb-link">About Us</a>
                <span class="avenir-breadcrumb-separator"><i class="fa-solid fa-angle-right"></i></span>
                <span class="avenir-breadcrumb-current">Why Choose Avenir</span>
            </nav>
        </div>
    </div>
</section>

<!-- =========================================================
            WHY CHOOSE AVENIR SECTION START
        ========================================================= -->

        <section class="avenir-why-section">

            <!-- Decorative Circle -->
            <div class="avenir-why-big-circle"></div>

            <div class="avenir-container">

                <div class="avenir-why-grid" style="align-items:start ";>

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
                            POINT 3
                        ================================================== -->

                        <div class="avenir-why-point" data-aos="fade-up" data-aos-delay="180">

                            <h3>
                                Future-ready, life-ready
                            </h3>

                            <p>
                                Space Gurukul from Grade 1. Kidopreneur from Grade 3. Financial literacy through to Grade 12. Each runs weekly, in stages, with a syllabus of its own. Few of these students will become astronomers or founders. All of them will learn to innovate, solve problems, and lead the way through them.
                            </p>

                        </div>

                        <!-- =================================================
                            POINT 4
                        ================================================== -->

                        <div class="avenir-why-point" data-aos="fade-up" data-aos-delay="180">

                            <h3>
                                Character held to the same standard as marks
                            </h3>

                            <p>
                                Value education runs weekly from Nursery to Grade 12, and daily in how the school conducts itself. Students learn to speak clearly, listen properly, disagree well and take responsibility. Honesty, discipline and respect are taught, expected and noticed. What they achieve matters. So does who they become.
                            </p>

                        </div>

                        <!-- =================================================
                            POINT 5
                        ================================================== -->

                        <div class="avenir-why-point" data-aos="fade-up" data-aos-delay="180">

                            <h3>
                                A vibrant campus for tall dreams
                            </h3>

                            <p>
                                Science and astronomy labs, STEM and robotics spaces, AI-smart classrooms, sports fields and performing arts studios support the way students learn, explore and create. Avenir’s campus is designed to give curiosity, creativity and ambition room to grow.
                            </p>

                        </div>


                        <!-- =================================================
                     BUTTON
                ================================================== -->

                         <a href="{{ route('apply-admission') }}" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">

                            <span>
                                Enroll Now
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

                            <img src="{{asset('assets/images/education/why-choose-avenir.jpg')}}"
                                alt="Students learning together at Avenir International School">

                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
            WHY CHOOSE AVENIR SECTION END
        ========================================================= -->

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