@include('frontend.partials.header')


<!-- =========================================================
     INNER PAGE BREADCRUMB (UNCHANGED)
========================================================= -->
<section class="avenir-breadcrumb" style="background-image: url('{{ asset('assets/images/breadcrumb.jpg') }}');">
    <div class="avenir-breadcrumb-overlay"></div>

    <div class="avenir-container">
        <div class="avenir-breadcrumb-content" data-aos="fade-right" data-aos-duration="900">
            <h1 class="avenir-breadcrumb-title">Faqs</h1>

            <nav class="avenir-breadcrumb-nav" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="avenir-breadcrumb-home" aria-label="Home">
                    <i class="fa-solid fa-house"></i>
                </a>

                <span class="avenir-breadcrumb-separator">
                    <i class="fa-solid fa-angle-right"></i>
                </span>

                <a href="#" class="avenir-breadcrumb-link">
                    Admissions
                </a>

                <span class="avenir-breadcrumb-separator">
                    <i class="fa-solid fa-angle-right"></i>
                </span>

                <span class="avenir-breadcrumb-current">Faqs</span>
            </nav>
        </div>
    </div>
</section>


<!-- =========================================================
     FAQ PAGE START
========================================================= -->

<section class="avenir-faqv2-section" id="avenir-faqs">

    <div class="avenir-container">

        <!-- =============================================
             MAIN HEADING
        ============================================== -->

        <div
            class="avenir-faqv2-intro"
            data-aos="fade-up"
            data-aos-duration="800"
        >
            <span class="avenir-faqv2-kicker">
                Frequently Asked Questions
            </span>

            <h2>Questions? We’re Here to Help.</h2>

            <p>
                Find answers to commonly asked questions about
                admissions, academics, school life and the Avenir experience.
            </p>
        </div>


        <div class="avenir-faqv2-layout">
            @if ($faqGroups->isNotEmpty())
            {{-- FAQS FROM ADMIN PANEL (Admin > FAQs), grouped by category --}}
            @php
                $faqSections = [
                    'About Avenir'       => ['id' => 'faq-about-avenir',   'icon' => 'fa-school',          'wide' => false],
                    'Admissions'         => ['id' => 'faq-admissions',     'icon' => 'fa-clipboard-check', 'wide' => false],
                    'Fees and Transport' => ['id' => 'faq-fees-transport', 'icon' => 'fa-bus',             'wide' => true],
                ];
            @endphp
            @foreach ($faqSections as $faqCategory => $faqSection)
            @if ($faqGroups->has($faqCategory))
            <section
                class="avenir-faqv2-group {{ $faqSection['wide'] ? 'avenir-faqv2-group-wide' : '' }}"
                id="{{ $faqSection['id'] }}"
                aria-labelledby="{{ $faqSection['id'] }}-heading"
                data-aos="fade-up"
                data-aos-duration="800"
            >

                <div class="avenir-faqv2-group-heading">

                    <span class="avenir-faqv2-group-icon" aria-hidden="true">
                        <i class="fa-solid {{ $faqSection['icon'] }}"></i>
                    </span>

                    <h3 id="{{ $faqSection['id'] }}-heading">
                        {{ $faqCategory }}
                    </h3>

                    <span class="avenir-faqv2-group-line" aria-hidden="true"></span>

                </div>


                <div class="avenir-faqv2-list">
                    @foreach ($faqGroups[$faqCategory] as $faq)
                    <details
                        class="avenir-faqv2-item"
                        name="{{ $faqSection['id'] }}-items"
                        @if ($loop->first) open @endif
                    >
                        <summary class="avenir-faqv2-question">

                            <span class="avenir-faqv2-question-text">
                                {{ $faq->question }}
                            </span>

                            <span class="avenir-faqv2-toggle" aria-hidden="true"></span>

                        </summary>

                        <div class="avenir-faqv2-answer">
                            <p>
                                {!! nl2br(e($faq->answer)) !!}
                            </p>
                        </div>
                    </details>
                    @endforeach
                </div>

            </section>
            @endif
            @endforeach
            @else
            {{-- DEFAULT STATIC FAQS (shown until FAQs are added in admin) --}}

            <!-- =========================================
                 SECTION 1 - ABOUT AVENIR
            ========================================== -->

            <section
                class="avenir-faqv2-group"
                id="faq-about-avenir"
                aria-labelledby="faq-about-avenir-heading"
                data-aos="fade-up"
                data-aos-duration="800"
            >

                <div class="avenir-faqv2-group-heading">

                    <span class="avenir-faqv2-group-icon" aria-hidden="true">
                        <i class="fa-solid fa-school"></i>
                    </span>

                    <h3 id="faq-about-avenir-heading">
                        About Avenir
                    </h3>

                    <span class="avenir-faqv2-group-line" aria-hidden="true"></span>

                </div>


                <div class="avenir-faqv2-list">

                    <!-- FAQ 1 -->

                    <details
                        class="avenir-faqv2-item"
                        name="faq-about-avenir-items"
                        open
                    >
                        <summary class="avenir-faqv2-question">

                            <span class="avenir-faqv2-question-text">
                                Where is Avenir International School located?
                            </span>

                            <span class="avenir-faqv2-toggle" aria-hidden="true"></span>

                        </summary>

                        <div class="avenir-faqv2-answer">
                            <p>
                                Avenir is located behind Club Babylon, near Science City,
                                Ahmedabad. The full address and directions are on our
                                Contact Us page.
                            </p>
                        </div>
                    </details>


                    <!-- FAQ 2 -->

                    <details
                        class="avenir-faqv2-item"
                        name="faq-about-avenir-items"
                    >
                        <summary class="avenir-faqv2-question">

                            <span class="avenir-faqv2-question-text">
                                Which curriculum does Avenir follow?
                            </span>

                            <span class="avenir-faqv2-toggle" aria-hidden="true"></span>

                        </summary>

                        <div class="avenir-faqv2-answer">
                            <p>
                                Avenir follows the CBSE curriculum, aligned with NEP 2020,
                                as its principal academic and assessment framework.
                                Cambridge International Education enriches the way
                                subjects are taught at every stage, through selected
                                Cambridge resources and Cambridge-inspired methods of
                                inquiry, research and critical thinking.
                            </p>
                        </div>
                    </details>


                    <!-- FAQ 3 -->

                    <details
                        class="avenir-faqv2-item"
                        name="faq-about-avenir-items"
                    >
                        <summary class="avenir-faqv2-question">

                            <span class="avenir-faqv2-question-text">
                                Is Cambridge offered as a separate stream?
                            </span>

                            <span class="avenir-faqv2-toggle" aria-hidden="true"></span>

                        </summary>

                        <div class="avenir-faqv2-answer">
                            <p>
                                No. Cambridge is woven into the CBSE curriculum, so every
                                student follows one coherent academic path. Students
                                appear for the CBSE board examinations in Grades 10 and 12.
                            </p>
                        </div>
                    </details>


                    <!-- FAQ 4 -->

                    <details
                        class="avenir-faqv2-item"
                        name="faq-about-avenir-items"
                    >
                        <summary class="avenir-faqv2-question">

                            <span class="avenir-faqv2-question-text">
                                What makes Avenir distinctive?
                            </span>

                            <span class="avenir-faqv2-toggle" aria-hidden="true"></span>

                        </summary>

                        <div class="avenir-faqv2-answer">
                            <p>
                                Three Signature Programs, Space Gurukul, Kiddopreneur
                                and MoneyWise, each have their own syllabus and a regular
                                place on the timetable, alongside six Enrichment Programs.
                                Holistic development rooted in the Indian Knowledge System
                                is part of everyday learning, and a student-to-teacher
                                ratio of 1:10 allows every child to be known well.
                            </p>
                        </div>
                    </details>

                </div>

            </section>


            <!-- =========================================
                 SECTION 2 - ADMISSIONS
            ========================================== -->

            <section
                class="avenir-faqv2-group"
                id="faq-admissions"
                aria-labelledby="faq-admissions-heading"
                data-aos="fade-up"
                data-aos-duration="800"
            >

                <div class="avenir-faqv2-group-heading">

                    <span class="avenir-faqv2-group-icon" aria-hidden="true">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </span>

                    <h3 id="faq-admissions-heading">
                        Admissions
                    </h3>

                    <span class="avenir-faqv2-group-line" aria-hidden="true"></span>

                </div>


                <div class="avenir-faqv2-list">

                    <!-- FAQ 1 -->

                    <details
                        class="avenir-faqv2-item"
                        name="faq-admissions-items"
                        open
                    >
                        <summary class="avenir-faqv2-question">

                            <span class="avenir-faqv2-question-text">
                                When does the admission window open at Avenir International School?
                            </span>

                            <span class="avenir-faqv2-toggle" aria-hidden="true"></span>

                        </summary>

                        <div class="avenir-faqv2-answer">
                            <p>
                                Applications for the new academic year usually open in
                                August and are accepted on a rolling basis until all
                                seats are filled.
                            </p>
                        </div>
                    </details>


                    <!-- FAQ 2 -->

                    <details
                        class="avenir-faqv2-item"
                        name="faq-admissions-items"
                    >
                        <summary class="avenir-faqv2-question">

                            <span class="avenir-faqv2-question-text">
                                What are the age criteria for Nursery admission and other grades?
                            </span>

                            <span class="avenir-faqv2-toggle" aria-hidden="true"></span>

                        </summary>

                        <div class="avenir-faqv2-answer">
                            <p>
                                A child must have completed 3 years for Nursery,
                                4 years for Junior KG, 5 years for Senior KG and
                                6 years for Grade 1, on or before 1st June of the
                                year in which the academic session begins.
                            </p>

                            <p>
                                For Grades 2 to 8, admission follows age-appropriate
                                progression from the previous grade.
                            </p>
                        </div>
                    </details>


                    <!-- FAQ 3 -->

                    <details
                        class="avenir-faqv2-item"
                        name="faq-admissions-items"
                    >
                        <summary class="avenir-faqv2-question">

                            <span class="avenir-faqv2-question-text">
                                What is the admission process?
                            </span>

                            <span class="avenir-faqv2-toggle" aria-hidden="true"></span>

                        </summary>

                        <div class="avenir-faqv2-answer">
                            <p>
                                You can review Admission Process on our
                                Admission Criteria &amp; Process page.
                            </p>
                        </div>
                    </details>


                    <!-- FAQ 4 -->

                    <details
                        class="avenir-faqv2-item"
                        name="faq-admissions-items"
                    >
                        <summary class="avenir-faqv2-question">

                            <span class="avenir-faqv2-question-text">
                                Is there an entrance test?
                            </span>

                            <span class="avenir-faqv2-toggle" aria-hidden="true"></span>

                        </summary>

                        <div class="avenir-faqv2-answer">
                            <p>
                                Admission to our Pre-Primary and foundational years
                                involves a casual interaction session. For senior
                                grades, applicants may be asked to undergo a
                                dedicated evaluation process.
                            </p>
                        </div>
                    </details>


                    <!-- FAQ 5 -->

                    <details
                        class="avenir-faqv2-item"
                        name="faq-admissions-items"
                    >
                        <summary class="avenir-faqv2-question">

                            <span class="avenir-faqv2-question-text">
                                Can students from other boards apply?
                            </span>

                            <span class="avenir-faqv2-toggle" aria-hidden="true"></span>

                        </summary>

                        <div class="avenir-faqv2-answer">
                            <p>
                                Yes. Students from CBSE, ICSE, the Gujarat State Board
                                and other recognised boards are welcome to apply.
                                Admission depends on the age criteria, the previous
                                school's records and the availability of seats.
                            </p>
                        </div>
                    </details>


                    <!-- FAQ 6 -->

                    <details
                        class="avenir-faqv2-item"
                        name="faq-admissions-items"
                    >
                        <summary class="avenir-faqv2-question">

                            <span class="avenir-faqv2-question-text">
                                How can we contact the admissions team?
                            </span>

                            <span class="avenir-faqv2-toggle" aria-hidden="true"></span>

                        </summary>

                        <div class="avenir-faqv2-answer">
                            <p>
                                Submit an admission enquiry online and our team will
                                be in touch. You can also call us at
                                +91 98 77 42 42 42 or write to
                                <a href="mailto:info@avenirschool.com">info@avenirschool.com</a>
                            </p>
                        </div>
                    </details>

                </div>

            </section>


            <!-- =========================================
                 SECTION 3 - FEES AND TRANSPORT
                 FULL WIDTH
            ========================================== -->

            <section
                class="avenir-faqv2-group avenir-faqv2-group-wide"
                id="faq-fees-transport"
                aria-labelledby="faq-fees-transport-heading"
                data-aos="fade-up"
                data-aos-duration="800"
            >

                <div class="avenir-faqv2-group-heading">

                    <span class="avenir-faqv2-group-icon" aria-hidden="true">
                        <i class="fa-solid fa-bus"></i>
                    </span>

                    <h3 id="faq-fees-transport-heading">
                        Fees and Transport
                    </h3>

                    <span class="avenir-faqv2-group-line" aria-hidden="true"></span>

                </div>


                <div class="avenir-faqv2-list">

                    <!-- FAQ 1 -->

                    <details
                        class="avenir-faqv2-item"
                        name="faq-fees-transport-items"
                        open
                    >
                        <summary class="avenir-faqv2-question">

                            <span class="avenir-faqv2-question-text">
                                Where can we find the fee structure?
                            </span>

                            <span class="avenir-faqv2-toggle" aria-hidden="true"></span>

                        </summary>

                        <div class="avenir-faqv2-answer">
                            <p>
                                The fee structure is shared by the admissions team
                                and published on our CBSE Disclosure page.
                            </p>
                        </div>
                    </details>


                    <!-- FAQ 2 -->

                    <details
                        class="avenir-faqv2-item"
                        name="faq-fees-transport-items"
                    >
                        <summary class="avenir-faqv2-question">

                            <span class="avenir-faqv2-question-text">
                                Does Avenir provide transport?
                            </span>

                            <span class="avenir-faqv2-toggle" aria-hidden="true"></span>

                        </summary>

                        <div class="avenir-faqv2-answer">
                            <p>
                                Yes, the school provides transportation for students
                                of all grades. Details about transportation facility
                                will be shared by our admissions team at the time
                                of admission.
                            </p>
                        </div>
                    </details>

                </div>

            </section>

            @endif
        </div>
    </div>
</section>

<!-- =========================================================
     FAQ PAGE END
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