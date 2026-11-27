
@include('frontend.partials.header')

<!-- =========================================================
     INNER PAGE BREADCRUMB (UNCHANGED)
========================================================= -->

<section
    class="avenir-breadcrumb"
    style="background-image: url('{{ asset('assets/images/breadcrumb.jpg') }}');"
>
    <div class="avenir-breadcrumb-overlay"></div>

    <div class="avenir-container">
        <div
            class="avenir-breadcrumb-content"
            data-aos="fade-right"
            data-aos-duration="900"
        >
            <h1 class="avenir-breadcrumb-title">
                Admissions Criteria &amp; Process
            </h1>

            <nav
                class="avenir-breadcrumb-nav"
                aria-label="Breadcrumb"
            >
                <a
                    href="{{ route('home') }}"
                    class="avenir-breadcrumb-home"
                    aria-label="Home"
                >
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

                <span class="avenir-breadcrumb-current">
                    Admissions Criteria &amp; Process
                </span>
            </nav>
        </div>
    </div>
</section>


<!-- =========================================================
     ADMISSIONS CRITERIA & PROCESS SECTION START
========================================================= -->

<section
    class="avenir-acp-page"
    id="admissions-criteria-process"
>
    <div class="avenir-container">

        <!-- =================================================
             AGE CRITERIA SECTION
        ================================================== -->

        <div
            class="avenir-acp-age"
            id="age-criteria"
        >

            <!-- LEFT SIDE IMAGE -->

            <div
                class="avenir-acp-age-visual"
                data-aos="fade-right"
                data-aos-duration="850"
            >
                <div class="avenir-acp-age-photo">
                    <img
                        src="{{ asset('assets/images/admission-criteria.jpg') }}"
                        alt="School children enjoying learning at Avenir"
                        loading="lazy"
                    >
                </div>
            </div>


            <!-- RIGHT SIDE CONTENT -->

            <div
                class="avenir-acp-age-content"
                data-aos="fade-left"
                data-aos-duration="850"
            >

                <div class="avenir-acp-title-row">

                    <span
                        class="avenir-acp-title-icon"
                        aria-hidden="true"
                    >
                        <i class="fa-solid fa-children"></i>
                    </span>

                    <h2>Age Criteria</h2>

                </div>


                <!-- INTRODUCTION -->

                <p class="avenir-acp-intro">
                    Our admission age criteria are based on your
                    child’s age as on 1 June of the year in which
                    the academic session begins.
                </p>


                <!-- AGE CRITERIA TABLE -->

                <div class="avenir-acp-table-wrap">

                    <table class="avenir-acp-table">

                        <thead>
                            <tr>
                                <th scope="col">
                                    Entry Level
                                </th>

                                <th scope="col">
                                    Minimum Age
                                </th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <th scope="row">Nursery</th>
                                <td>3 years</td>
                            </tr>

                            <tr>
                                <th scope="row">Junior KG</th>
                                <td>4 years</td>
                            </tr>

                            <tr>
                                <th scope="row">Senior KG</th>
                                <td>5 years</td>
                            </tr>

                            <tr>
                                <th scope="row">Grade 1</th>
                                <td>6 years</td>
                            </tr>

                            <tr>
                                <th scope="row">
                                    Grades 2 to 8
                                </th>

                                <td>
                                    Age-appropriate progression,
                                    supported by previous school
                                    records
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        <!-- =================================================
             ADMISSION PROCESS SECTION
        ================================================== -->

        <div
            class="avenir-acp-process"
            id="admission-process"
        >

            <!-- SECTION HEADING -->

            <div
                class="avenir-acp-process-heading"
                data-aos="fade-up"
                data-aos-duration="800"
            >

                <span
                    class="avenir-acp-heading-line"
                    aria-hidden="true"
                ></span>

                <div class="avenir-acp-title-row">

                    <span
                        class="avenir-acp-title-icon"
                        aria-hidden="true"
                    >
                        <i class="fa-solid fa-clipboard-list"></i>
                    </span>

                    <h2>Admission Process</h2>

                </div>

                <span
                    class="avenir-acp-heading-line"
                    aria-hidden="true"
                ></span>

            </div>


            <!-- PROCESS STEPS -->

            <div class="avenir-acp-steps">

                <!-- STEP 1 -->

                <article
                    class="avenir-acp-step"
                    data-aos="fade-up"
                    data-aos-duration="700"
                >

                    <span class="avenir-acp-step-number">
                        1
                    </span>

                    <div class="avenir-acp-step-card">

                        <div
                            class="avenir-acp-step-icon"
                            aria-hidden="true"
                        >
                            <i class="fa-solid fa-laptop-file"></i>
                        </div>
                        <h3>Enquire</h3>
                        <p>
                            Submit an enquiry online or contact
                            our admissions team for guidance.
                        </p>
                    </div>
                </article>
                <!-- STEP 2 -->
                <article
                    class="avenir-acp-step"
                    data-aos="fade-up"
                    data-aos-duration="700"
                    data-aos-delay="60"
                >

                    <span class="avenir-acp-step-number">
                        2
                    </span>

                    <div class="avenir-acp-step-card">

                        <div
                            class="avenir-acp-step-icon"
                            aria-hidden="true"
                        >
                            <i class="fa-solid fa-school"></i>
                        </div>

                        <h3>Visit</h3>

                        <p>
                            Visit the school and meet our
                            admissions team.
                        </p>

                    </div>

                </article>


                <!-- STEP 4 -->

                <article
                    class="avenir-acp-step"
                    data-aos="fade-up"
                    data-aos-duration="700"
                    data-aos-delay="120"
                >

                    <span class="avenir-acp-step-number">
                        3
                    </span>

                    <div class="avenir-acp-step-card">

                        <div
                            class="avenir-acp-step-icon"
                            aria-hidden="true"
                        >
                            <i class="fa-solid fa-people-arrows-left-right"></i>
                        </div>

                        <h3>Meet</h3>

                        <p>
                            Based on the grade, the school may
                            invite your child for
                            interaction/evaluation.
                        </p>

                    </div>

                </article>


                <!-- STEP 5 -->

                <article
                    class="avenir-acp-step"
                    data-aos="fade-up"
                    data-aos-duration="700"
                    data-aos-delay="180"
                >

                    <span class="avenir-acp-step-number">
                        4
                    </span>

                    <div class="avenir-acp-step-card">

                        <div
                            class="avenir-acp-step-icon"
                            aria-hidden="true"
                        >
                            <i class="fa-solid fa-file-pen"></i>
                        </div>

                        <h3>Apply</h3>

                        <p>
                            Fill out the admissions form and
                            share the required documents
                            for verification.
                        </p>

                    </div>

                </article>


                <!-- STEP 6 -->

                <article
                    class="avenir-acp-step"
                    data-aos="fade-up"
                    data-aos-duration="700"
                    data-aos-delay="240"
                >

                    <span class="avenir-acp-step-number">
                        5
                    </span>

                    <div class="avenir-acp-step-card">

                        <div
                            class="avenir-acp-step-icon"
                            aria-hidden="true"
                        >
                            <i class="fa-solid fa-certificate"></i>
                        </div>

                        <h3>Confirm admission</h3>

                        <p>
                            After receiving an offer, complete
                            the formalities and fee payment
                            within the stated period.
                        </p>

                    </div>

                </article>

            </div>
            <p style="text-align: center;margin-top: 15px;">
                Admission is subject to age criteria,
                completion of formalities and seat availability.
            </p>

        </div>


        <!-- =================================================
             BOTTOM CTA SECTION
        ================================================== -->

        <div
            class="avenir-acp-cta"
            data-aos="fade-up"
            data-aos-duration="800"
        >

            <!-- LEFT ICON -->

            <div
                class="avenir-acp-cta-icon"
                aria-hidden="true"
            >
                <i class="fa-solid fa-clipboard-check"></i>
            </div>


            <!-- CENTER TEXT -->

            <div class="avenir-acp-cta-content">

                    <h3>
                        Choose an Education That Opens Up Possibilities
                    </h3>

                    

                </div>


                <!-- RIGHT BUTTON -->

                <a href="{{ route('apply-admission') }}" class="avenir-why-btn avenir-why-btn-white">

                    <span>Enroll Now</span>

                    <span class="avenir-why-btn-arrow">
                        <i class="fa-solid fa-arrow-right"></i>
                    </span>

                </a>

            </div>

    </div>
</section>

<!-- =========================================================
     ADMISSIONS CRITERIA & PROCESS SECTION END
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
