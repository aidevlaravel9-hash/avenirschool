@include('frontend.partials.header')

<!-- =========================================================
     INNER PAGE BREADCRUMB (UNCHANGED)
========================================================= -->
<section class="avenir-breadcrumb" style="background-image: url('{{ asset('assets/images/breadcrumb.jpg') }}');">
    <div class="avenir-breadcrumb-overlay"></div>
    <div class="avenir-container">
        <div class="avenir-breadcrumb-content" data-aos="fade-right" data-aos-duration="900">
            <h1 class="avenir-breadcrumb-title">Career</h1>
            <nav class="avenir-breadcrumb-nav" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="avenir-breadcrumb-home" aria-label="Home">
                    <i class="fa-solid fa-house"></i>
                </a>
                <span class="avenir-breadcrumb-separator"><i class="fa-solid fa-angle-right"></i></span>
                <span class="avenir-breadcrumb-current">Career</span>
            </nav>
        </div>
    </div>
</section>

<!-- =========================================================
     CAREER PAGE MAIN AREA
========================================================= -->
<section class="avenir-career-page" id="avenir-career">
    <div class="avenir-container">

        <!-- INTRO: ORIGINAL CLIENT CONTENT -->
        <div class="avenir-career-intro">
            <div class="avenir-career-intro-copy" data-aos="fade-right" data-aos-duration="850">
                <span class="avenir-career-gold-rule"></span>
                <h2>Shape the Minds <br/><span>That Will Shape Tomorrow</span></h2>
                <p>
                    A school is shaped not only by what it teaches, but also by the people who
                    bring its purpose to life. At Avenir International School, we blend our
                    CBSE curriculum with Cambridge International Education and thoughtfully
                    designed Signature Programs. We welcome capable educators and school
                    professionals who believe in the possibilities of education and understand
                    their vital role in a child’s growth. If you bring initiative, a shared sense
                    of responsibility, and passion for helping young people grow in confidence
                    and character, we invite you to explore an opportunity to bring this approach
                    to life.
                </p>
            </div>
            <div class="avenir-career-intro-visual" data-aos="fade-left" data-aos-duration="850">
                <img src="{{ asset('assets/images/career-hero.jpg') }}" alt="Teacher supporting Avenir students in their learning" loading="lazy">
            </div>
        </div>

        <!-- FULL-WIDTH BOOTSTRAP TABS -->
        <div class="avenir-career-tabs nav" id="avenirCareerTabs" role="tablist" aria-label="Career opportunity type">
            <button class="avenir-career-tab active" id="avenir-career-teaching-tab"
                    data-bs-toggle="tab" data-bs-target="#avenir-career-teaching"
                    type="button" role="tab" aria-controls="avenir-career-teaching" aria-selected="true">
                Teaching Opportunities
            </button>
            <button class="avenir-career-tab" id="avenir-career-nonteaching-tab"
                    data-bs-toggle="tab" data-bs-target="#avenir-career-nonteaching"
                    type="button" role="tab" aria-controls="avenir-career-nonteaching" aria-selected="false">
                Non-Teaching Opportunities
            </button>
        </div>

        <div class="tab-content avenir-career-tab-content" id="avenirCareerTabContent">

            <!-- =================================================
                 TEACHING OPPORTUNITIES
            ================================================== -->
            <div class="tab-pane fade show active" id="avenir-career-teaching" role="tabpanel"
                 aria-labelledby="avenir-career-teaching-tab" tabindex="0">
                <div class="avenir-career-form-panel">
                    <div class="avenir-career-panel-heading">
                        <h3>Teaching Opportunities</h3>
                        <p>Tell us which grades and subjects you would like to teach at Avenir.</p>
                    </div>

                    <!-- Replace action with your real server-side form processing URL. -->
                    <form class="avenir-career-form" action="{{ route('career-submit') }}" method="post" enctype="multipart/form-data" data-avenir-form>
                        @csrf
                        <input type="hidden" name="application_type" value="teaching">

                        <div class="avenir-career-fields">
                            <div class="avenir-career-field">
                                <label for="career-t-name">Full name <span>*</span></label>
                                <input id="career-t-name" name="full_name" type="text" autocomplete="name"
                                       placeholder="Enter your full name" maxlength="150" required>
                            </div>
                            <div class="avenir-career-field">
                                <label for="career-t-email">Email address <span>*</span></label>
                                <input id="career-t-email" name="email" type="email" autocomplete="email"
                                       placeholder="Enter your email address" maxlength="254" required>
                            </div>
                            <div class="avenir-career-field">
                                <label for="career-t-mobile">Mobile number <span>*</span></label>
                                <input id="career-t-mobile" name="mobile" type="tel" autocomplete="tel"
                                       placeholder="Enter your mobile number" maxlength="20" required>
                            </div>
                            <div class="avenir-career-field">
                                <label for="career-t-city">Current city <span>*</span></label>
                                <input id="career-t-city" name="current_city" type="text"
                                       placeholder="Enter your current city" maxlength="120" required>
                            </div>

                            <!-- MULTIPLE GRADES -->
                            <div class="avenir-career-field">
                                <label id="career-t-grades-label">Preferred grades <span>*</span></label>
                                <!-- <small>Select all that apply</small> -->
                                <details class="avenir-career-multi" data-required-multi="preferred_grades[]">
                                    <summary aria-labelledby="career-t-grades-label">
                                        <span class="avenir-career-multi-selection">Select preferred grades</span>
                                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                                    </summary>
                                    <div class="avenir-career-multi-options">
                                        <label><input type="checkbox" name="preferred_grades[]" value="Nursery"> Nursery</label>
                                        <label><input type="checkbox" name="preferred_grades[]" value="Junior KG"> Junior KG</label>
                                        <label><input type="checkbox" name="preferred_grades[]" value="Senior KG"> Senior KG</label>
                                        <label><input type="checkbox" name="preferred_grades[]" value="Grade 1"> Grade 1</label>
                                        <label><input type="checkbox" name="preferred_grades[]" value="Grade 2"> Grade 2</label>
                                        <label><input type="checkbox" name="preferred_grades[]" value="Grade 3"> Grade 3</label>
                                        <label><input type="checkbox" name="preferred_grades[]" value="Grade 4"> Grade 4</label>
                                        <label><input type="checkbox" name="preferred_grades[]" value="Grade 5"> Grade 5</label>
                                        <label><input type="checkbox" name="preferred_grades[]" value="Grade 6"> Grade 6</label>
                                        <label><input type="checkbox" name="preferred_grades[]" value="Grade 7"> Grade 7</label>
                                        <label><input type="checkbox" name="preferred_grades[]" value="Grade 8"> Grade 8</label>
                                    </div>
                                </details>
                                <span class="avenir-career-error" aria-live="polite"></span>
                            </div>

                            <!-- MULTIPLE SUBJECTS -->
                            <div class="avenir-career-field">
                                <label id="career-t-subjects-label">Subject or specialisation <span>*</span></label>
                                <!-- <small>Select all that apply</small> -->
                                <details class="avenir-career-multi" data-required-multi="specialisations[]">
                                    <summary aria-labelledby="career-t-subjects-label">
                                        <span class="avenir-career-multi-selection">Select subjects or specialisations</span>
                                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                                    </summary>
                                    <div class="avenir-career-multi-options">
                                        <label><input type="checkbox" name="specialisations[]" value="Early Years"> Early Years</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Primary Generalist"> Primary Generalist</label>
                                        <label><input type="checkbox" name="specialisations[]" value="English"> English</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Hindi"> Hindi</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Gujarati"> Gujarati</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Mathematics"> Mathematics</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Environmental Studies"> Environmental Studies</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Science"> Science</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Social Science"> Social Science</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Computing and Coding"> Computing and Coding</label>
                                        <label><input type="checkbox" name="specialisations[]" value="STEM and Robotics"> STEM and Robotics</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Visual Arts"> Visual Arts</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Music"> Music</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Dance and Drama"> Dance and Drama</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Physical Education"> Physical Education</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Learning Support"> Learning Support</label>
                                        <label><input type="checkbox" name="specialisations[]" value="Other" data-reveal="career-t-other-wrap"> Other</label>
                                    </div>
                                </details>
                                <span class="avenir-career-error" aria-live="polite"></span>
                            </div>

                            <div class="avenir-career-field avenir-career-full" id="career-t-other-wrap" hidden>
                                <label for="career-t-other">Please specify your subject or specialisation <span>*</span></label>
                                <input id="career-t-other" name="other_specialisation" type="text"
                                       placeholder="Specify your subject or specialisation" maxlength="150" disabled>
                            </div>

                            <div class="avenir-career-field">
                                <label for="career-t-qualification">Qualifications <span>*</span></label>
                                <input id="career-t-qualification" name="qualifications" type="text"
                                       placeholder="List your highest academic qualification and any teaching qualifications" required>
                            </div>
                            <div class="avenir-career-field">
                                <label for="career-t-experience">Teaching experience <span>*</span></label>
                                <select id="career-t-experience" name="experience" required>
                                    <option value="" disabled selected>Select your teaching experience</option>
                                    <option>No experience yet</option>
                                    <option>Less than 1 year</option>
                                    <option>1–2 years</option>
                                    <option>3–5 years</option>
                                    <option>6–10 years</option>
                                    <option>11+ years</option>
                                </select>
                            </div>
                            <div class="avenir-career-field avenir-career-full">
                                <label for="career-t-school">Current or most recent school</label>
                                <input id="career-t-school" name="most_recent_school" type="text"
                                       placeholder="Enter the school name, if applicable">
                            </div>
                            <div class="avenir-career-field avenir-career-full">
                                <label for="career-t-cv">Upload your CV <span>*</span></label>
                                <label class="avenir-career-upload" for="career-t-cv">
                                    <i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i>
                                    <strong>Upload your CV</strong>
                                    <span>Choose a PDF, DOC or DOCX file</span>
                                    <span class="avenir-career-upload-name" aria-live="polite">Click to browse from your device</span>
                                </label>
                                <input class="avenir-career-file-input" id="career-t-cv" name="cv"
                                       type="file" accept=".pdf,.doc,.docx" required>
                            </div>
                        </div>

                        <label class="avenir-career-consent">
                            <input type="checkbox" name="recruitment_consent" value="1" required>
                            <span>I agree to Avenir International School using my application details and CV for recruitment purposes.</span>
                        </label>
                        <div class="avenir-career-actions">

                            <button type="submit" class="avenir-why-btn">

                                <span>Submit Application</span>

                                <span class="avenir-why-btn-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>

                            </button>

                        </div>
                    </form>
                </div>
            </div>

            <!-- =================================================
                 NON-TEACHING OPPORTUNITIES
            ================================================== -->
            <div class="tab-pane fade" id="avenir-career-nonteaching" role="tabpanel"
                 aria-labelledby="avenir-career-nonteaching-tab" tabindex="0">
                <div class="avenir-career-form-panel">
                    <div class="avenir-career-panel-heading">
                        <h3>Non-Teaching Opportunities</h3>
                        <p>Tell us about the role you have in mind and the skills you would bring to Avenir.</p>
                    </div>
                    <form class="avenir-career-form" action="{{ route('career-submit') }}" method="post" enctype="multipart/form-data" data-avenir-form>
                        @csrf
                        <input type="hidden" name="application_type" value="non_teaching">

                        <div class="avenir-career-fields">
                            <div class="avenir-career-field">
                                <label for="career-n-name">Full name <span>*</span></label>
                                <input id="career-n-name" name="full_name" type="text" autocomplete="name"
                                       placeholder="Enter your full name" maxlength="150" required>
                            </div>
                            <div class="avenir-career-field">
                                <label for="career-n-email">Email address <span>*</span></label>
                                <input id="career-n-email" name="email" type="email" autocomplete="email"
                                       placeholder="Enter your email address" maxlength="254" required>
                            </div>
                            <div class="avenir-career-field">
                                <label for="career-n-mobile">Mobile number <span>*</span></label>
                                <input id="career-n-mobile" name="mobile" type="tel" autocomplete="tel"
                                       placeholder="Enter your mobile number" maxlength="20" required>
                            </div>
                            <div class="avenir-career-field">
                                <label for="career-n-city">Current city <span>*</span></label>
                                <input id="career-n-city" name="current_city" type="text"
                                       placeholder="Enter your current city" maxlength="120" required>
                            </div>
                            <div class="avenir-career-field">
                                <label for="career-n-department">Preferred department <span>*</span></label>
                                <!-- <small>Select one</small> -->
                                <select id="career-n-department" name="preferred_department" required data-other-select="career-n-other-wrap">
                                    <option value="" disabled selected>Select preferred department</option>
                                    <option>Admissions and Parent Relations</option>
                                    <option>Administration and Front Office</option>
                                    <option>Finance and Accounts</option>
                                    <option>Human Resources</option>
                                    <option>IT Support</option>
                                    <option>Library Services</option>
                                    <option>Laboratory Support</option>
                                    <option>Counselling and Student Wellbeing</option>
                                    <option>Health Services</option>
                                    <option>Facilities and Maintenance</option>
                                    <option>Communications and Events</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="avenir-career-field">
                                <label for="career-n-role">Preferred role <span>*</span></label>
                                <input id="career-n-role" name="preferred_role" type="text" required
                                       placeholder="E.g. admissions counsellor or laboratory assistant">
                            </div>
                            <div class="avenir-career-field avenir-career-full" id="career-n-other-wrap" hidden>
                                <label for="career-n-other">Please specify your department <span>*</span></label>
                                <input id="career-n-other" name="other_department" type="text"
                                       placeholder="Specify your department" disabled>
                            </div>
                            <div class="avenir-career-field">
                                <label for="career-n-qualification">Qualifications <span>*</span></label>
                                <input id="career-n-qualification" name="qualifications" type="text" required
                                       placeholder="Enter your highest qualification or relevant professional certification">
                            </div>
                            <div class="avenir-career-field">
                                <label for="career-n-experience">Relevant experience <span>*</span></label>
                                <select id="career-n-experience" name="experience" required>
                                    <option value="" disabled selected>Select relevant experience</option>
                                    <option>No experience yet</option>
                                    <option>Less than 1 year</option>
                                    <option>1–2 years</option>
                                    <option>3–5 years</option>
                                    <option>6–10 years</option>
                                    <option>11+ years</option>
                                </select>
                            </div>
                            <div class="avenir-career-field avenir-career-full">
                                <label for="career-n-employer">Current or most recent employer</label>
                                <input id="career-n-employer" name="most_recent_employer" type="text"
                                       placeholder="Enter the organisation name, if applicable">
                            </div>
                            <div class="avenir-career-field avenir-career-full">
                                <label for="career-n-cv">Upload your CV <span>*</span></label>
                                <label class="avenir-career-upload" for="career-n-cv">
                                    <i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i>
                                    <strong>Upload your CV</strong>
                                    <span>Choose a PDF, DOC or DOCX file</span>
                                    <span class="avenir-career-upload-name" aria-live="polite">Click to browse from your device</span>
                                </label>
                                <input class="avenir-career-file-input" id="career-n-cv" name="cv"
                                       type="file" accept=".pdf,.doc,.docx" required>
                            </div>
                        </div>
                        <label class="avenir-career-consent">
                            <input type="checkbox" name="recruitment_consent" value="1" required>
                            <span>I agree to Avenir International School using my application details and CV for recruitment purposes.</span>
                        </label>
                        <div class="avenir-career-actions">

                            <button type="submit" class="avenir-why-btn">

                                <span>Submit Application</span>

                                <span class="avenir-why-btn-arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>

                            </button>

                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Confirmation copy supplied by the client: display only after confirmed server success. -->
        <div class="avenir-career-confirmation" hidden role="status">
            Thank you for your interest in joining Avenir International School. We have received your application and will reach out if your profile matches an open role.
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
@include('frontend.partials.form-scripts')
<script src="{{ asset('assets/js/avenir-career.js') }}"></script>
</body>
</html>