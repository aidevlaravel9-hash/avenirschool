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

                    <span class="avenir-breadcrumb-kicker-text">
                        Avenir
                    </span>

                </div>

                <!-- PAGE TITLE -->
                <h1 class="avenir-breadcrumb-title">
                   Admission Enquiry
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
                        Admission Enquiry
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
                        <p>Admission Enquiry</p>
                    </div>


                    <h1>
                        Have Questions About
                        <span>Admissions at Avenir?</span>
                    </h1>

                </div>


                <div class="avenir-admission-intro-right" data-aos="fade-left" data-aos-duration="900">

                    <p>
                        Every family has different questions when choosing the right
                        school. Share your details with us and our admissions team
                        will help you understand the admission process, grades,
                        curriculum and other information you may need.
                    </p>

                </div>

            </div>


            <!-- =====================================================
                ADMISSION PAGE NAVIGATION
            ====================================================== -->

            <nav class="avenir-admission-tabs" aria-label="Admission Navigation" data-aos="fade-up"
                data-aos-duration="850">

                <!-- APPLY FOR ADMISSION -->

                <a href="{{ route('apply-admission') }}" class="avenir-admission-tab " aria-current="page">

                    <span class="avenir-admission-tab-line"></span>

                    <span class="avenir-admission-tab-text">
                        Apply for Admission
                    </span>

                    <span class="avenir-admission-tab-arrow">
                        <i class="fa-solid fa-arrow-right"></i>
                    </span>

                </a>


                <!-- SCHEDULE VISIT -->

                <a href="{{ route('schedule-visit') }}" class="avenir-admission-tab ">

                    <span class="avenir-admission-tab-line"></span>

                    <span class="avenir-admission-tab-text">
                        Schedule Visit for Admission
                    </span>

                    <span class="avenir-admission-tab-arrow">
                        <i class="fa-solid fa-arrow-right"></i>
                    </span>

                </a>


                <!-- ENQUIRY -->

                <a href="{{ route('admission-enquiry') }}" class="avenir-admission-tab active">

                    <span class="avenir-admission-tab-line"></span>

                    <span class="avenir-admission-tab-text">
                        Enquiry About Admission
                    </span>

                    <span class="avenir-admission-tab-arrow">
                        <i class="fa-solid fa-arrow-right"></i>
                    </span>

                </a>

            </nav>


            <!-- =====================================================
             FORM WRAPPER
        ====================================================== -->

            <div class="avenir-admission-form-wrap" data-aos="fade-up" data-aos-duration="900">

                <form class="avenir-admission-form" action="#" method="post">


                    <!-- =================================================
                     STUDENT DETAILS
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

                                <input type="text" id="studentName" name="student_name" placeholder="Enter student name"
                                    required>

                            </div>


                            <!-- DOB -->

                            <div class="avenir-admission-field">

                                <label for="studentDob">
                                    Date of Birth
                                </label>

                                <input type="date" id="studentDob" name="date_of_birth">

                            </div>


                            <!-- ADDRESS -->

                            <div class="avenir-admission-field avenir-admission-field-full">

                                <label for="residentialAddress">
                                    Residential Address
                                    <span>*</span>
                                </label>

                                <input type="text" id="residentialAddress" name="residential_address"
                                    placeholder="Enter residential address" required>

                            </div>


                            <!-- COUNTRY -->

                            <div class="avenir-admission-field">

                                <label for="country">
                                    Country
                                    <span>*</span>
                                </label>

                                <div class="avenir-admission-select">

                                    <select id="country" name="country" required>
                                        <option value="" selected disabled>
                                            Select Country
                                        </option>

                                        <option value="India">
                                            India
                                        </option>

                                    </select>

                                    <i class="fa-solid fa-angle-down"></i>

                                </div>

                            </div>


                            <!-- CITY -->

                            <div class="avenir-admission-field">

                                <label for="city">
                                    City
                                    <span>*</span>
                                </label>

                                <input type="text" id="city" name="city" placeholder="Enter city" required>

                            </div>


                            <!-- PINCODE -->

                            <div class="avenir-admission-field">

                                <label for="pincode">
                                    Pincode
                                    <span>*</span>
                                </label>

                                <input type="text" id="pincode" name="pincode" placeholder="Enter pincode" required>

                            </div>


                            <!-- PRESENT SCHOOL -->

                            <div class="avenir-admission-field">

                                <label for="presentSchool">
                                    Name of Present School
                                    <span>*</span>
                                </label>

                                <input type="text" id="presentSchool" name="present_school"
                                    placeholder="Enter present school name" required>

                            </div>


                            <!-- PRESENT GRADE -->

                            <div class="avenir-admission-field">

                                <label for="presentGrade">
                                    Present Grade
                                    <span>*</span>
                                </label>

                                <div class="avenir-admission-select">

                                    <select id="presentGrade" name="present_grade" required>
                                        <option value="" selected disabled>
                                            Select Present Grade
                                        </option>

                                        <option>Nursery</option>
                                        <option>Jr. KG</option>
                                        <option>Sr. KG</option>
                                        <option>Grade 1</option>
                                        <option>Grade 2</option>
                                        <option>Grade 3</option>
                                        <option>Grade 4</option>
                                        <option>Grade 5</option>
                                        <option>Grade 6</option>
                                        <option>Grade 7</option>
                                        <option>Grade 8</option>
                                        <option>Grade 9</option>
                                        <option>Grade 10</option>
                                        <option>Grade 11</option>
                                        <option>Grade 12</option>

                                    </select>

                                    <i class="fa-solid fa-angle-down"></i>

                                </div>

                            </div>


                            <!-- GRADE TO JOIN -->

                            <div class="avenir-admission-field">

                                <label for="gradeJoin">
                                    Grade to Join
                                    <span>*</span>
                                </label>

                                <div class="avenir-admission-select">

                                    <select id="gradeJoin" name="grade_to_join" required>
                                        <option value="" selected disabled>
                                            Select Grade
                                        </option>

                                        <option>Nursery</option>
                                        <option>Jr. KG</option>
                                        <option>Sr. KG</option>
                                        <option>Grade 1</option>
                                        <option>Grade 2</option>
                                        <option>Grade 3</option>
                                        <option>Grade 4</option>
                                        <option>Grade 5</option>
                                        <option>Grade 6</option>
                                        <option>Grade 7</option>
                                        <option>Grade 8</option>
                                        <option>Grade 9</option>
                                        <option>Grade 10</option>
                                        <option>Grade 11</option>
                                        <option>Grade 12</option>

                                    </select>

                                    <i class="fa-solid fa-angle-down"></i>

                                </div>

                            </div>


                            <!-- ACADEMIC YEAR -->

                            <div class="avenir-admission-field">

                                <label for="academicYear">
                                    Seeking Admission for Academic Year
                                    <span>*</span>
                                </label>

                                <div class="avenir-admission-select">

                                    <select id="academicYear" name="academic_year" required>
                                        <option value="" selected disabled>
                                            Select Academic Year
                                        </option>

                                        <option>2026 - 2027</option>
                                        <option>2027 - 2028</option>

                                    </select>

                                    <i class="fa-solid fa-angle-down"></i>

                                </div>

                            </div>


                            <!-- NATIONALITY -->

                            <div class="avenir-admission-field">

                                <label for="nationality">
                                    Nationality
                                    <span>*</span>
                                </label>

                                <div class="avenir-admission-select">

                                    <select id="nationality" name="nationality" required>

                                        <option value="" selected disabled>
                                            Select Nationality
                                        </option>

                                        <option>
                                            Indian
                                        </option>

                                        <option>
                                            Other
                                        </option>

                                    </select>

                                    <i class="fa-solid fa-angle-down"></i>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                     PARENT / GUARDIAN DETAILS
                ================================================== -->

                    <div class="avenir-admission-form-section">

                        <div class="avenir-admission-section-heading">

                            <div>

                                <span class="avenir-admission-section-kicker">
                                    Family Information
                                </span>

                                <h2>
                                    Parent / Guardian Details
                                </h2>

                            </div>

                            <span class="avenir-admission-heading-line"></span>

                        </div>


                        <div class="avenir-admission-parent-grid">


                            <!-- =================================================
                             FATHER / GUARDIAN
                        ================================================== -->

                            <div class="avenir-admission-parent-column">

                                <div class="avenir-admission-parent-title">

                                    <span></span>

                                    <h3>
                                        Father / Guardian
                                    </h3>

                                </div>


                                <div class="avenir-admission-field">

                                    <label>
                                        Father’s / Guardian Name
                                        <span>*</span>
                                    </label>

                                    <input type="text" name="father_name" placeholder="Enter name" required>

                                </div>


                                <div class="avenir-admission-field">

                                    <label>
                                        Mobile Number
                                        <span>*</span>
                                    </label>

                                    <div class="avenir-admission-phone">

                                        <span>
                                            +91
                                        </span>

                                        <input type="tel" name="father_mobile" placeholder="Enter mobile number"
                                            required>

                                    </div>

                                </div>


                                <div class="avenir-admission-two-field">

                                    <div class="avenir-admission-field">

                                        <label>
                                            Occupation
                                            <span>*</span>
                                        </label>

                                        <input type="text" name="father_occupation" placeholder="Occupation" required>

                                    </div>


                                    <div class="avenir-admission-field">

                                        <label>
                                            Designation
                                            <span>*</span>
                                        </label>

                                        <input type="text" name="father_designation" placeholder="Designation" required>

                                    </div>

                                </div>


                                <div class="avenir-admission-field">

                                    <label>
                                        Organisation
                                        <span>*</span>
                                    </label>

                                    <input type="text" name="father_organisation" placeholder="Organisation name"
                                        required>

                                </div>


                                <div class="avenir-admission-field">

                                    <label>
                                        Email
                                        <span>*</span>
                                    </label>

                                    <input type="email" name="father_email" placeholder="Enter email address" required>

                                </div>


                                <div class="avenir-admission-field">

                                    <label>
                                        Residence / Office No.
                                        <span>*</span>
                                    </label>

                                    <div class="avenir-admission-phone">

                                        <span>
                                            +91
                                        </span>

                                        <input type="tel" name="father_office_phone" placeholder="Enter contact number"
                                            required>

                                    </div>

                                </div>


                                <div class="avenir-admission-field">

                                    <label>
                                        Office Address
                                        <span>*</span>
                                    </label>

                                    <textarea name="father_office_address" rows="3" placeholder="Enter office address"
                                        required></textarea>

                                </div>

                            </div>


                            <!-- =================================================
                             MOTHER / GUARDIAN
                        ================================================== -->

                            <div class="avenir-admission-parent-column">

                                <div class="avenir-admission-parent-title">

                                    <span></span>

                                    <h3>
                                        Mother / Guardian
                                    </h3>

                                </div>


                                <div class="avenir-admission-field">

                                    <label>
                                        Mother’s / Guardian Name
                                        <span>*</span>
                                    </label>

                                    <input type="text" name="mother_name" placeholder="Enter name" required>

                                </div>


                                <div class="avenir-admission-field">

                                    <label>
                                        Mobile Number
                                        <span>*</span>
                                    </label>

                                    <div class="avenir-admission-phone">

                                        <span>
                                            +91
                                        </span>

                                        <input type="tel" name="mother_mobile" placeholder="Enter mobile number"
                                            required>

                                    </div>

                                </div>


                                <div class="avenir-admission-two-field">

                                    <div class="avenir-admission-field">

                                        <label>
                                            Occupation
                                            <span>*</span>
                                        </label>

                                        <input type="text" name="mother_occupation" placeholder="Occupation" required>

                                    </div>


                                    <div class="avenir-admission-field">

                                        <label>
                                            Designation
                                            <span>*</span>
                                        </label>

                                        <input type="text" name="mother_designation" placeholder="Designation" required>

                                    </div>

                                </div>


                                <div class="avenir-admission-field">

                                    <label>
                                        Organisation
                                        <span>*</span>
                                    </label>

                                    <input type="text" name="mother_organisation" placeholder="Organisation name"
                                        required>

                                </div>


                                <div class="avenir-admission-field">

                                    <label>
                                        Email
                                        <span>*</span>
                                    </label>

                                    <input type="email" name="mother_email" placeholder="Enter email address" required>

                                </div>


                                <div class="avenir-admission-field">

                                    <label>
                                        Residence / Office No.
                                        <span>*</span>
                                    </label>

                                    <div class="avenir-admission-phone">

                                        <span>
                                            +91
                                        </span>

                                        <input type="tel" name="mother_office_phone" placeholder="Enter contact number"
                                            required>

                                    </div>

                                </div>


                                <div class="avenir-admission-field">

                                    <label>
                                        Office Address
                                        <span>*</span>
                                    </label>

                                    <textarea name="mother_office_address" rows="3" placeholder="Enter office address"
                                        required></textarea>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                     SUBMIT
                ================================================== -->

                    <div class="avenir-admission-submit">

                        <button type="submit" class="avenir-why-btn">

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
</body>

</html>