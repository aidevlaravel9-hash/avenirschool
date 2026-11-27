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
                    Schedule Visit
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
                        Schedule Visit
                    </span>

                </nav>

            </div>

        </div>

    </section>

    <!-- =========================================================
     ADMISSION PAGE START
========================================================= -->

    <section class="avenir-admission-page">

        <div class="avenir-container">


            <!-- =====================================================
                INTRO
            ====================================================== -->

            <div class="avenir-admission-intro">

                <div class="avenir-admission-intro-left" data-aos="fade-right" data-aos-duration="900">

                    <div class="avenir-admission-kicker">
                        <span></span>
                        <p>Campus Visit</p>
                    </div>


                    <h1>
                        Experience Avenir
                        <span>Before You Decide</span>
                    </h1>

                </div>


                <div class="avenir-admission-intro-right" data-aos="fade-left" data-aos-duration="900">

                    <p>
                        A campus visit is the best way to experience the learning
                        environment, facilities and culture at Avenir International
                        School. Share your details below and our admissions team
                        will connect with you to schedule your visit.
                    </p>

                </div>

            </div>


            <!-- =====================================================
                ADMISSION PAGE NAVIGATION
            ====================================================== -->

            <!-- <nav class="avenir-admission-tabs" aria-label="Admission Navigation" data-aos="fade-up"
                data-aos-duration="850">

                

                <a href="{{ route('apply-admission') }}" class="avenir-admission-tab " aria-current="page">

                    <span class="avenir-admission-tab-line"></span>

                    <span class="avenir-admission-tab-text">
                        Apply for Admission
                    </span>

                    <span class="avenir-admission-tab-arrow">
                        <i class="fa-solid fa-arrow-right"></i>
                    </span>

                </a>


                

                <a href="{{ route('schedule-visit') }}" class="avenir-admission-tab active">

                    <span class="avenir-admission-tab-line"></span>

                    <span class="avenir-admission-tab-text">
                        Schedule Visit for Admission
                    </span>

                    <span class="avenir-admission-tab-arrow">
                        <i class="fa-solid fa-arrow-right"></i>
                    </span>

                </a>


               

                

            </nav> -->


            <!-- =====================================================
             FORM WRAPPER
        ====================================================== -->

            <div class="avenir-admission-form-wrap" data-aos="fade-up" data-aos-duration="900">

                <form class="avenir-admission-form" action="{{ route('form.schedule-visit') }}" method="post" data-avenir-form>
                    @csrf

                    <!-- =================================================
                        FORM DETAILS
                    ================================================== -->

                    <div class="avenir-admission-form-section">

                        <div class="avenir-admission-section-heading">

                            <div>

                                <span class="avenir-admission-section-kicker">
                                    Application Form
                                </span>

                                <h2>
                                    Student Details
                                </h2>

                            </div>

                            <span class="avenir-admission-heading-line"></span>

                        </div>


                        <div class="avenir-admission-fields">

                            <!-- STUDENT NAME -->

                            <div class="avenir-admission-field">

                                <label for="studentName">
                                    Student Name
                                    <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="studentName"
                                    name="student_name"
                                    placeholder="Enter student name"
                                    required
                                >

                            </div>


                            <!-- GRADE TO JOIN -->

                            <div class="avenir-admission-field">

                                <label for="gradeJoin">
                                    Grade to Join
                                    <span>*</span>
                                </label>

                                <div class="avenir-admission-select">

                                    <select
                                        id="gradeJoin"
                                        name="grade_to_join"
                                        required
                                    >

                                        <option value="" selected disabled>
                                            Select Grade
                                        </option>

                                        <option value="Nursery">Nursery</option>
                                        <option value="Jr. KG">Jr. KG</option>
                                        <option value="Sr. KG">Sr. KG</option>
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

                                    <i class="fa-solid fa-angle-down"></i>

                                </div>

                            </div>


                            <!-- MOTHER NAME -->

                            <div class="avenir-admission-field">

                                <label for="motherName">
                                    Mother Name
                                    <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="motherName"
                                    name="mother_name"
                                    placeholder="Enter mother name"
                                    required
                                >

                            </div>


                            <!-- MOTHER CONTACT -->

                            <div class="avenir-admission-field">

                                <label for="motherMobile">
                                    Mother Contact Number
                                    <span>*</span>
                                </label>

                                <div class="avenir-admission-phone">

                                    <span>
                                        +91
                                    </span>

                                    <input
                                        type="tel"
                                        id="motherMobile"
                                        name="mother_mobile"
                                        placeholder="Enter contact number"
                                        maxlength="10"
                                        required
                                    >

                                </div>

                            </div>


                            <!-- FATHER NAME -->

                            <div class="avenir-admission-field">

                                <label for="fatherName">
                                    Father Name
                                    <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="fatherName"
                                    name="father_name"
                                    placeholder="Enter father name"
                                    required
                                >

                            </div>


                            <!-- FATHER CONTACT -->

                            <div class="avenir-admission-field">

                                <label for="fatherMobile">
                                    Father Contact Number
                                    <span>*</span>
                                </label>

                                <div class="avenir-admission-phone">

                                    <span>
                                        +91
                                    </span>

                                    <input
                                        type="tel"
                                        id="fatherMobile"
                                        name="father_mobile"
                                        placeholder="Enter contact number"
                                        maxlength="10"
                                        required
                                    >

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                        SUBMIT
                    ================================================== -->

                    <div class="avenir-admission-submit">

                        <button
                            type="submit"
                            class="avenir-why-btn"
                        >

                            <span>
                                Submit Application
                            </span>

                            <span class="avenir-why-btn-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>

                        </button>

                    </div>

                </form>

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
    @include('frontend.partials.form-scripts')
</body>

</html>