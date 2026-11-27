<!-- =========================================================
            AVENIR FOOTER START
        ========================================================= -->
    <footer class="avenir-footer-new">

        <!-- =====================================================
                CONTACT STRIP
            ====================================================== -->

        <div class="avenir-footer-contact-strip">

            <div class="avenir-container">

                <div class="avenir-footer-contact-grid">

                    <!-- SCHOOL NUMBER -->
                    <div class="avenir-footer-contact-item" data-aos="fade-up" data-aos-delay="50">
                        <span class="avenir-footer-contact-label">
                            Contact No.
                        </span>

                        <a href="tel:+919877424242">
                            +91 98 77 42 42 42
                        </a>
                    </div>


                    <!-- EMAIL -->
                    <div class="avenir-footer-contact-item" data-aos="fade-up" data-aos-delay="100">
                        <span class="avenir-footer-contact-label">
                            Email
                        </span>

                        <a href="mailto:enquiry@avenirschool.org">
                            enquiry@avenirschool.org
                        </a>
                    </div>


                    <!-- ADDRESS -->
                    <div class="avenir-footer-contact-item avenir-footer-contact-address" data-aos="fade-up"
                        data-aos-delay="150">
                        <span class="avenir-footer-contact-label">
                            Address
                        </span>

                        <p>
                            Avenir International School, Opp. Sadguru Ashram, Club Babylon Road, Sola, Science City,
                                Ahmedabad - 380 060. Gujarat. INDIA.

                        </p>
                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================================
         MAIN FOOTER
    ====================================================== -->

        <div class="avenir-footer-main-area">

            <div class="avenir-container">

                <div class="avenir-footer-layout">


                    <!-- =============================================
                     BRAND
                ============================================== -->

                    <div class="avenir-footer-brand-block" data-aos="fade-up" data-aos-duration="800">

                        <a href="{{ route('home') }}" class="avenir-footer-logo">
                            <img src="{{ asset('assets/images/Avenir-Logo-footer.png') }}" alt="Avenir International School">
                        </a>


                        <!-- <div class="avenir-footer-brand-accent">

                        <span></span>

                        <p>
                            Wisdom of Values... Wings of Tomorrow...
                        </p>

                    </div> -->


                        <!-- SOCIAL -->
                        <div class="avenir-footer-social">

                            <a href="https://www.facebook.com/avenirinternationalschool26" target="_blank" aria-label="Facebook">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>

                            <a href="https://www.instagram.com/avenir_school_sciencecity/" target="_blank" aria-label="Instagram">
                                <i class="fa-brands fa-instagram"></i>
                            </a>

                            <a href="https://www.youtube.com/@AvenirInternationalSchool" target="_blank" aria-label="YouTube">
                                <i class="fa-brands fa-youtube"></i>
                            </a>

                            <a href="https://www.linkedin.com/company/avenir-international-school/home/" target="_blank" aria-label="LinkedIn">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>

                        </div>

                    </div>


                    <!-- =============================================
                     NAVIGATION
                ============================================== -->

                    <div class="avenir-footer-navigation" data-aos="fade-up" data-aos-delay="100">

                        <div class="avenir-footer-nav-column">

                            <span class="avenir-footer-nav-heading">
                                School
                            </span>

                            <ul>

                                <li>
                                    <a href="{{ route('our-story') }}#about-avenir-school">
                                        About
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('faqs') }}">
                                        Faqs
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('criteria-process') }}">
                                        Admission
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('blog') }}">
                                        Blog
                                    </a>
                                </li>

                            </ul>

                        </div>


                        <div class="avenir-footer-nav-column">

                            <span class="avenir-footer-nav-heading">
                                Experience
                            </span>

                            <ul>

                                <li>
                                    <a href="{{ route('photo-gallery') }}">
                                        Life at Avenir
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('announcement') }}">
                                        Bulletin Board
                                    </a>
                                </li>

                                <li>
                                    <a href="{{route('career')}}">
                                        Career
                                    </a>
                                </li>

                            </ul>

                        </div>


                        <div class="avenir-footer-nav-column">

                            <span class="avenir-footer-nav-heading">
                                Connect
                            </span>

                            <ul>

                                <li>
                                    <a href="{{ route('contact-us') }}">
                                        Contact Us
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('apply-admission') }}">
                                        Admissions Inquiry
                                    </a>
                                </li>

                            </ul>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                 BOTTOM
            ================================================== -->

                <div class="avenir-footer-bottom">

                    <p>
                        © <span id="avenirCurrentYear"></span>
                        Avenir International School. All Rights Reserved.
                    </p>

                     <p class="avenir-footer-legal">
                        <a href="{{ route('terms-and-conditions') }}">Terms &amp; Conditions</a>
                        <span aria-hidden="true">|</span>
                        <a href="{{ route('privacy-policy') }}">Privacy Policy</a>
                    </p> 

                </div>

            </div>

        </div>

    </footer>

    <!-- =========================================================
            AVENIR FOOTER END
        ========================================================= -->
        
<!-- =========================================================
     AVENIR FLOATING WHATSAPP BUTTON
========================================================= -->

@php
    $avenirWhatsappNumber = '919877424242';

    $avenirWhatsappMessage = 'Hello, I would like to know more about Avenir International School and the admission process.';

    $avenirWhatsappUrl = 'https://wa.me/' .
        $avenirWhatsappNumber .
        '?text=' .
        rawurlencode($avenirWhatsappMessage);
@endphp

<a
    href="{{ $avenirWhatsappUrl }}"
    class="avenir-floating-whatsapp"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Contact Avenir International School on WhatsApp"
    title="Chat with us on WhatsApp"
>

    <!-- HOVER TEXT -->

    <span class="avenir-floating-whatsapp-tooltip">
        Chat with us
    </span>

    <!-- WHATSAPP ICON -->

    <span class="avenir-floating-whatsapp-icon">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    </span>

</a>




<!-- =========================================================
     FLOATING ADMISSION INQUIRY
========================================================= -->

<button
    type="button"
    class="avenir-floating-admission"
    id="avenirAdmissionInquiryTrigger"
    aria-label="Open Admission Inquiry Form"
    aria-haspopup="dialog"
    aria-controls="avenirAdmissionDialog"
>

    <span class="avenir-floating-admission-icon">
        <i class="fa-solid fa-user-graduate"></i>
    </span>

    <span class="avenir-floating-admission-text">
        Admission Inquiry
    </span>

    <i class="fa-solid fa-arrow-right avenir-floating-admission-arrow"></i>

</button>





<!-- =========================================================
     AVENIR INTERNATIONAL SCHOOL
     FIRST VISIT ADMISSION POPUP
========================================================= -->

@if (session('admission_popup_success'))

<div
    class="avenir-admp-success"
    id="avenirAdmpSuccess"
    role="status"
>
    <span>
        {{ session('admission_popup_success') }}
    </span>

    <button
        type="button"
        class="avenir-admp-success-close"
        onclick="this.parentElement.remove()"
        aria-label="Dismiss notification"
    >
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>

@endif


<!-- =========================================================
     POPUP OVERLAY
========================================================= -->

<div
    class="avenir-admp-overlay"
    id="avenirAdmissionOverlay"
    hidden
>

    <div
        class="avenir-admp-dialog"
        id="avenirAdmissionDialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="avenirAdmissionTitle"
        tabindex="-1"
    >

        <!-- =============================================
             HEADER
        ============================================== -->

        <div class="avenir-admp-header">

            <div class="avenir-admp-heading">

                <span class="avenir-admp-eyebrow">
                    AVENIR INTERNATIONAL SCHOOL
                </span>

                <h2 id="avenirAdmissionTitle">
                    Apply for Admission
                </h2>

                <!--<p>-->
                <!--    Begin your child's journey with Avenir.-->
                <!--    Share your details and our admissions-->
                <!--    team will get in touch.-->
                <!--</p>-->

            </div>


            <!-- CLOSE BUTTON -->

            <button
                type="button"
                class="avenir-admp-close"
                data-avenir-admp-close
                aria-label="Close admission popup"
            >
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>


        <!-- =============================================
             FORM
        ============================================== -->

        <form
            action="{{ route('admission.popup.store') }}"
            method="POST"
            class="avenir-admp-form"
            id="avenirAdmissionPopupForm"
        >

            @csrf


            <!-- FORM TITLE -->

            <!--<div class="avenir-admp-form-heading">-->

            <!--    <span class="avenir-admp-heading-line"></span>-->

            <!--    <h3>-->
            <!--        Student &amp; Parent Details-->
            <!--    </h3>-->

            <!--    <p>-->
            <!--        Please fill in the details below.-->
            <!--        Fields marked * are required.-->
            <!--    </p>-->

            <!--</div>-->


            <!-- =============================================
                 FORM FIELDS
            ============================================== -->

            <div class="avenir-admp-grid">


                <!-- STUDENT NAME -->

                <div class="avenir-admp-field">

                    <label for="admp-student-name">
                        Student Name <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="admp-student-name"
                        name="student_name"
                        placeholder="Enter student name"
                        value="{{ old('student_name') }}"
                        maxlength="100"
                        autocomplete="name"
                        required
                    >

                    @error('student_name', 'admissionPopup')
                        <small class="avenir-admp-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>


                <!-- GRADE TO JOIN -->

                <div class="avenir-admp-field">

                    <label for="admp-grade">
                        Grade to Join <span>*</span>
                    </label>

                    <select
                        id="admp-grade"
                        name="grade_to_join"
                        required
                    >

                        <option value="">
                            Select Grade
                        </option>

                        <option value="Nursery" @selected(old('grade_to_join') === 'Nursery')>
                            Nursery
                        </option>

                        <option value="Junior KG" @selected(old('grade_to_join') === 'Junior KG')>
                            Junior KG
                        </option>

                        <option value="Senior KG" @selected(old('grade_to_join') === 'Senior KG')>
                            Senior KG
                        </option>

                        @for ($i = 1; $i <= 12; $i++)

                            <option
                                value="Grade {{ $i }}"
                                @selected(old('grade_to_join') === 'Grade ' . $i)
                            >
                                Grade {{ $i }}
                            </option>

                        @endfor

                    </select>

                    @error('grade_to_join', 'admissionPopup')
                        <small class="avenir-admp-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>


                <!-- FATHER NAME -->

                <div class="avenir-admp-field">

                    <label for="admp-father-name">
                        Father Name <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="admp-father-name"
                        name="father_name"
                        placeholder="Enter father name"
                        value="{{ old('father_name') }}"
                        maxlength="100"
                        required
                    >

                    @error('father_name', 'admissionPopup')
                        <small class="avenir-admp-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>


                <!-- MOTHER NAME -->

                <div class="avenir-admp-field">

                    <label for="admp-mother-name">
                        Mother Name <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="admp-mother-name"
                        name="mother_name"
                        placeholder="Enter mother name"
                        value="{{ old('mother_name') }}"
                        maxlength="100"
                        required
                    >

                    @error('mother_name', 'admissionPopup')
                        <small class="avenir-admp-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>


                <!-- PRIMARY CONTACT NUMBER -->

                <div class="avenir-admp-field">

                    <label for="admp-primary-contact">
                        Primary Contact Number <span>*</span>
                    </label>

                    <div class="avenir-admp-phone">

                        <span class="avenir-admp-country-code">
                            +91
                        </span>

                        <input
                            type="tel"
                            id="admp-primary-contact"
                            name="primary_contact_number"
                            placeholder="Enter contact number"
                            value="{{ old('primary_contact_number') }}"
                            inputmode="numeric"
                            pattern="[6-9][0-9]{9}"
                            minlength="10"
                            maxlength="10"
                            title="Enter a valid 10-digit Indian mobile number"
                            required
                        >

                    </div>

                    @error('primary_contact_number', 'admissionPopup')
                        <small class="avenir-admp-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>


                <!-- SECONDARY CONTACT NUMBER -->

                <div class="avenir-admp-field">

                    <label for="admp-secondary-contact">
                        Secondary Contact Number
                    </label>

                    <div class="avenir-admp-phone">

                        <span class="avenir-admp-country-code">
                            +91
                        </span>

                        <input
                            type="tel"
                            id="admp-secondary-contact"
                            name="secondary_contact_number"
                            placeholder="Enter contact number"
                            value="{{ old('secondary_contact_number') }}"
                            inputmode="numeric"
                            pattern="[6-9][0-9]{9}"
                            minlength="10"
                            maxlength="10"
                            title="Enter a valid 10-digit Indian mobile number"
                        >

                    </div>

                    @error('secondary_contact_number', 'admissionPopup')
                        <small class="avenir-admp-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>


            </div>


            <!-- =============================================
                 FORM ACTIONS
            ============================================== -->

            <div class="avenir-admp-actions">

                <!-- CONTINUE WEBSITE -->

                <button
                    type="button"
                    class="avenir-admp-skip"
                    data-avenir-admp-close
                >
                    Continue to Website
                </button>


                <!-- SUBMIT BUTTON -->

                <button
                    type="submit"
                    class="avenir-why-btn avenir-admp-submit"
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



<!-- =========================================================
     POPUP CSS
     SAME BLADE FILE - NO EXTERNAL CSS REQUIRED
========================================================= -->

<style>

/* =========================================================
   POPUP OVERLAY
========================================================= */

.avenir-admp-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 25px;

    background: rgba(30, 13, 25, 0.76);
    backdrop-filter: blur(5px);

    overflow-y: auto;
}

.avenir-admp-overlay[hidden] {
    display: none !important;
}

body.avenir-admp-open {
    overflow: hidden;
}


/* =========================================================
   POPUP DIALOG
========================================================= */

.avenir-admp-dialog {
    width: 100%;
    max-width: 850px;
    max-height: calc(100dvh - 50px);

    overflow-y: auto;
    overscroll-behavior: contain;

    background: var(--avenir-white);
    border-radius: 20px;

    box-shadow: 0 20px 65px rgba(0, 0, 0, 0.25);

    scrollbar-width: thin;
    scrollbar-color: var(--avenir-gold) transparent;
}

.avenir-admp-dialog *,
.avenir-admp-dialog *::before,
.avenir-admp-dialog *::after {
    box-sizing: border-box;
}


/* =========================================================
   POPUP HEADER
========================================================= */

.avenir-admp-header {
    position: relative;

    display: flex;
    align-items: flex-start;
    justify-content: space-between;

    gap: 20px;

    padding: 30px 38px;

    background: linear-gradient(
        110deg,
        var(--avenir-primary-dark),
        var(--avenir-primary)
    );

    color: var(--avenir-white);
}

.avenir-admp-heading {
    flex: 1;
    min-width: 0;
}

.avenir-admp-eyebrow {
    display: block;

    margin-bottom: 10px;

    color: var(--avenir-gold-light);

    font-family: var(--avenir-font-body);
    font-size: 11px;
    font-weight: 700;

    letter-spacing: 1.5px;
}

.avenir-admp-heading h2 {
    margin: 0 0 10px;

    color: var(--avenir-white);

    font-family: var(--avenir-font-heading);
    font-size: 34px;
    font-weight: 600;

    line-height: 1.25;
}


/* =========================================================
   CLOSE BUTTON
========================================================= */

.avenir-admp-close {
    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    width: 36px;
    height: 36px;

    padding: 0;

    border: 1px solid rgba(255, 255, 255, 0.45);
    border-radius: 50%;

    background: transparent;
    color: var(--avenir-white);

    font-size: 16px;
    cursor: pointer;

    transition:
        background 0.25s ease,
        color 0.25s ease;
}

.avenir-admp-close:hover {
    background: var(--avenir-white);
    color: var(--avenir-primary-dark);
}


/* =========================================================
   FORM
========================================================= */

.avenir-admp-form {
    padding: 28px 38px 32px;
}

.avenir-admp-form-heading {
    margin-bottom: 23px;
}

.avenir-admp-heading-line {
    display: block;

    width: 50px;
    height: 3px;

    margin-bottom: 12px;

    background: var(--avenir-gold);
}

.avenir-admp-form-heading h3 {
    margin: 0 0 7px;

    color: var(--avenir-primary-dark);

    font-family: var(--avenir-font-heading);
    font-size: 23px;
    font-weight: 600;
}

.avenir-admp-form-heading p {
    margin: 0;

    color: var(--avenir-text);

    font-family: var(--avenir-font-body);
    font-size: 13px;
    line-height: 1.6;
}


/* =========================================================
   TWO COLUMN GRID
========================================================= */

.avenir-admp-grid {
    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    column-gap: 24px;
    row-gap: 20px;
}


/* =========================================================
   FIELD
========================================================= */

.avenir-admp-field {
    display: flex;
    flex-direction: column;

    min-width: 0;
}

.avenir-admp-field label {
    margin-bottom: 9px;

    color: var(--avenir-primary-dark);

    font-family: var(--avenir-font-body);
    font-size: 13px;
    font-weight: 600;

    line-height: 1.4;
}

.avenir-admp-field label span {
    color: var(--avenir-gold-dark);
}


/* =========================================================
   INPUT AND SELECT
========================================================= */

.avenir-admp-field > input,
.avenir-admp-field > select {
    width: 100%;
    height: 49px;

    padding: 0 15px;

    border: 1px solid #e4d6df;
    border-radius: 9px;

    outline: none;

    background: var(--avenir-white);
    color: var(--avenir-primary-dark);

    font-family: var(--avenir-font-body);
    font-size: 14px;

    transition:
        border-color 0.2s ease,
        box-shadow 0.2s ease;
}

.avenir-admp-field input::placeholder {
    color: #a49ba2;
}

.avenir-admp-field input:focus,
.avenir-admp-field select:focus {
    border-color: var(--avenir-gold);

    box-shadow: 0 0 0 3px rgba(222, 188, 105, 0.12);
}


/* =========================================================
   PHONE NUMBER
========================================================= */

.avenir-admp-phone {
    display: flex;
    align-items: center;

    width: 100%;
    height: 49px;

    border: 1px solid #e4d6df;
    border-radius: 9px;

    overflow: hidden;

    background: var(--avenir-white);
}

.avenir-admp-phone:focus-within {
    border-color: var(--avenir-gold);

    box-shadow: 0 0 0 3px rgba(222, 188, 105, 0.12);
}

.avenir-admp-country-code {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 58px;
    height: 100%;

    flex-shrink: 0;

    border-right: 1px solid #e4d6df;

    background: var(--avenir-bg-soft);
    color: var(--avenir-primary);

    font-size: 13px;
    font-weight: 700;
}

.avenir-admp-phone input {
    width: 100%;
    min-width: 0;
    height: 100%;

    padding: 0 14px;

    border: none;
    background: transparent;
    outline: none;

    color: var(--avenir-primary-dark);

    font-family: var(--avenir-font-body);
    font-size: 14px;
}


/* =========================================================
   VALIDATION ERRORS
========================================================= */

.avenir-admp-error {
    display: block;

    margin-top: 6px;

    color: #b73535;

    font-family: var(--avenir-font-body);
    font-size: 12px;
    line-height: 1.5;
}


/* =========================================================
   FORM ACTIONS
========================================================= */

.avenir-admp-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 20px;

    margin-top: 27px;
    padding-top: 22px;

    border-top: 1px solid #eadde6;
}


/* SKIP BUTTON */

.avenir-admp-skip {
    padding: 10px 0;

    border: none;
    background: transparent;

    color: var(--avenir-primary);

    font-family: var(--avenir-font-body);
    font-size: 14px;
    font-weight: 600;

    cursor: pointer;
}

.avenir-admp-skip:hover {
    text-decoration: underline;
}


/* SUBMIT BUTTON - WEBSITE THEME */

/*.avenir-admp-actions .avenir-admp-submit {*/
/*    display: inline-flex;*/
/*    align-items: center;*/
/*    justify-content: center;*/
/*    gap: 13px;*/

/*    min-width: 200px;*/
/*    min-height: 46px;*/

/*    padding: 11px 20px;*/

/*    border: 1px solid var(--avenir-primary);*/
/*    border-radius: 50px;*/

/*    background: var(--avenir-primary);*/
/*    color: var(--avenir-white);*/

/*    font-family: var(--avenir-font-body);*/
/*    font-size: 14px;*/
/*    font-weight: 600;*/

/*    cursor: pointer;*/

/*    transition:*/
/*        background 0.25s ease,*/
/*        color 0.25s ease;*/
/*}*/

/*.avenir-admp-actions .avenir-admp-submit span,*/
/*.avenir-admp-actions .avenir-admp-submit i {*/
/*    color: inherit;*/
/*}*/

/*.avenir-admp-actions .avenir-admp-submit:hover {*/
/*    background: var(--avenir-primary-dark);*/
/*    color: var(--avenir-white);*/
/*}*/


/* =========================================================
   SUCCESS NOTIFICATION
========================================================= */

.avenir-admp-success {
    position: fixed;
    top: 20px;
    right: 20px;

    z-index: 100001;

    display: flex;
    align-items: center;
    gap: 15px;

    max-width: 450px;
    padding: 16px 20px;

    border-left: 4px solid var(--avenir-gold);
    border-radius: 10px;

    background: var(--avenir-white);
    color: var(--avenir-primary-dark);

    font-family: var(--avenir-font-body);
    font-size: 14px;
    line-height: 1.6;

    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
}

.avenir-admp-success-close {
    border: 0;
    background: transparent;
    color: var(--avenir-primary);

    cursor: pointer;
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 991px) {

    .avenir-admp-dialog {
        max-width: 720px;
    }

    .avenir-admp-header {
        padding: 27px 30px;
    }

    .avenir-admp-form {
        padding: 25px 30px 30px;
    }

    .avenir-admp-heading h2 {
        font-size: 30px;
    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    .avenir-admp-overlay {
        align-items: center;
        padding: 12px;
    }

    .avenir-admp-dialog {
        max-height: calc(100dvh - 24px);
        border-radius: 15px;
    }

    .avenir-admp-header {
        padding: 23px 20px;
        gap: 12px;
    }

    .avenir-admp-eyebrow {
        font-size: 9px;
        letter-spacing: 1px;
    }

    .avenir-admp-heading h2 {
        font-size: 25px;
    }

    .avenir-admp-close {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }

    .avenir-admp-form {
        padding: 22px 18px 25px;
    }

    .avenir-admp-form-heading h3 {
        font-size: 20px;
    }

    .avenir-admp-grid {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .avenir-admp-field label {
        font-size: 12px;
    }

    .avenir-admp-field > input,
    .avenir-admp-field > select,
    .avenir-admp-phone {
        height: 46px;
        font-size: 13px;
    }

    .avenir-admp-actions {
        flex-direction: column-reverse;
        align-items: stretch;
        gap: 12px;
    }

    .avenir-admp-actions .avenir-admp-submit {
        width: 100%;
        min-width: 0;
    }

    .avenir-admp-skip {
        text-align: center;
        display:none;
    }

    .avenir-admp-success {
        top: 12px;
        left: 12px;
        right: 12px;
        max-width: none;
    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .avenir-admp-heading h2 {
        font-size: 22px;
    }

    .avenir-admp-form-heading h3 {
        font-size: 18px;
    }

    .avenir-admp-form {
        padding: 19px 15px 22px;
    }

}


/* MAIN FLOATING BUTTON */

.avenir-floating-whatsapp {
    position: fixed;
    right: 25px;
    bottom: 25px;
    z-index: 9990;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 60px;
    height: 60px;

    border-radius: 50%;
    background: #25D366;

    color: #ffffff;
    text-decoration: none;

    box-shadow: 0 6px 22px rgba(37, 211, 102, 0.30);

    transition:
        transform 0.3s ease,
        box-shadow 0.3s ease,
        background 0.3s ease;
}


/* INNER ICON */

.avenir-floating-whatsapp-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 100%;
    height: 100%;
}

.avenir-floating-whatsapp-icon i {
    font-size: 34px;
    color: #ffffff;
    line-height: 1;
}


/* HOVER EFFECT */

.avenir-floating-whatsapp:hover {
    transform: translateY(-5px);
    background: #1ebe5d;

    box-shadow: 0 10px 28px rgba(37, 211, 102, 0.40);

    color: #ffffff;
}

.avenir-floating-whatsapp:focus-visible {
    outline: 3px solid var(--avenir-gold);
    outline-offset: 4px;
}


/* TOOLTIP TEXT */

.avenir-floating-whatsapp-tooltip {
    position: absolute;
    right: 73px;
    top: 50%;

    transform: translate(8px, -50%);

    padding: 11px 17px;

    border-radius: 9px;

    background: var(--avenir-primary);
    color: var(--avenir-white);

    font-family: var(--avenir-font-body);
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;

    box-shadow: 0 5px 18px rgba(0, 0, 0, 0.12);

    opacity: 0;
    visibility: hidden;
    pointer-events: none;

    transition:
        opacity 0.25s ease,
        visibility 0.25s ease,
        transform 0.25s ease;
}


/* TOOLTIP ARROW */

.avenir-floating-whatsapp-tooltip::after {
    content: "";

    position: absolute;
    top: 50%;
    right: -5px;

    width: 10px;
    height: 10px;

    background: var(--avenir-primary);

    transform: translateY(-50%) rotate(45deg);
}


/* SHOW TOOLTIP */

.avenir-floating-whatsapp:hover
.avenir-floating-whatsapp-tooltip,
.avenir-floating-whatsapp:focus-visible
.avenir-floating-whatsapp-tooltip {

    opacity: 1;
    visibility: visible;

    transform: translate(0, -50%);
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 991px) {

    .avenir-floating-whatsapp {
        right: 20px;
        bottom: 20px;

        width: 56px;
        height: 56px;
    }

    .avenir-floating-whatsapp-icon i {
        font-size: 31px;
    }
}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    .avenir-floating-whatsapp {
        right: 16px;
        bottom: calc(16px + env(safe-area-inset-bottom, 0px));

        width: 52px;
        height: 52px;
    }

    .avenir-floating-whatsapp-icon i {
        font-size: 29px;
    }

    .avenir-floating-whatsapp-tooltip {
        display: none;
    }

}


/* =========================================================
   REDUCED MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .avenir-floating-whatsapp,
    .avenir-floating-whatsapp-tooltip {
        transition: none;
    }

}




/* =========================================================
   FLOATING ADMISSION INQUIRY - NEW DESIGN
========================================================= */

.avenir-floating-admission {
    position: fixed;
    top: 50%;
    right: 0;
    z-index: 9980;

    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: row;
    gap: 12px;

    min-height: 56px;
    width: auto;

    padding: 8px 18px 8px 12px;

    border: 1px solid var(--avenir-gold);
    border-left: 4px solid var(--avenir-gold);
    border-right: none;
    border-radius: 16px 0 0 16px;

    background: var(--avenir-white);
    color: var(--avenir-primary);

    box-shadow: -5px 6px 24px rgba(60, 24, 48, 0.15);

    transform: translateY(-50%);

    cursor: pointer;

    transition:
        background 0.3s ease,
        color 0.3s ease,
        box-shadow 0.3s ease;
}


/* =========================================================
   ICON
========================================================= */

.avenir-floating-admission-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    width: 35px;
    height: 35px;

    border-radius: 50%;

    background: var(--avenir-primary);
    color: var(--avenir-white);

    font-size: 15px;

    transition:
        background 0.3s ease,
        color 0.3s ease;
}


/* =========================================================
   TEXT
========================================================= */

.avenir-floating-admission-text {
    display: block;

    writing-mode: horizontal-tb;
    transform: none;

    color: inherit;

    font-family: var(--avenir-font-body);
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.2px;
    line-height: 1.4;
    white-space: nowrap;
}


/* =========================================================
   ARROW
========================================================= */

.avenir-floating-admission-arrow {
    color: var(--avenir-primary);

    font-size: 12px;

    transition:
        transform 0.3s ease,
        color 0.3s ease;
}


/* =========================================================
   HOVER EFFECT
========================================================= */

.avenir-floating-admission:hover {
    background: var(--avenir-primary);
    color: var(--avenir-white);

    box-shadow: -7px 8px 28px rgba(60, 24, 48, 0.22);
}

.avenir-floating-admission:hover
.avenir-floating-admission-icon {
    background: var(--avenir-gold);
    color: var(--avenir-primary-dark);
}

.avenir-floating-admission:hover
.avenir-floating-admission-arrow {
    transform: translateX(4px);
    color: var(--avenir-gold-light);
}


/* FOCUS */

.avenir-floating-admission:focus-visible {
    outline: 3px solid var(--avenir-gold);
    outline-offset: 3px;
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 991px) {

    .avenir-floating-admission {
        min-height: 50px;
        gap: 9px;
        padding: 7px 14px 7px 10px;
    }

    .avenir-floating-admission-icon {
        width: 31px;
        height: 31px;
        font-size: 13px;
    }

    .avenir-floating-admission-text {
        font-size: 12px;
    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    .avenir-floating-admission {
        top: 50%;
        min-height: 45px;

        gap: 7px;
        padding: 6px 10px 6px 8px;

        border-radius: 12px 0 0 12px;
    }

    .avenir-floating-admission-icon {
        width: 28px;
        height: 28px;
        font-size: 12px;
    }

    .avenir-floating-admission-text {
        font-size: 11px;
    }

    .avenir-floating-admission-arrow {
        font-size: 10px;
    }

}


/* =========================================================
   REDUCED MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .avenir-floating-admission,
    .avenir-floating-admission-icon,
    .avenir-floating-admission-arrow {
        transition: none;
    }

}

</style>



<!-- =========================================================
     POPUP JAVASCRIPT
     SAME BLADE FILE - NO EXTERNAL JS REQUIRED
========================================================= -->

<script>

document.addEventListener("DOMContentLoaded", function () {

    "use strict";

    const overlay = document.getElementById(
        "avenirAdmissionOverlay"
    );

    const dialog = document.getElementById(
        "avenirAdmissionDialog"
    );

    const form = document.getElementById(
        "avenirAdmissionPopupForm"
    );

    if (!overlay || !dialog || !form) {
        return;
    }


    /* =====================================================
       FIRST VISIT STORAGE KEY
    ===================================================== */

    const storageKey = "avenir_admission_popup_seen_v1";

    // Reopen after Laravel validation errors.
    const hasValidationErrors =
        {{ $errors->getBag('admissionPopup')->any() ? 'true' : 'false' }};

    let alreadySeen = false;
    let previouslyFocused = null;


    try {

        alreadySeen =
            localStorage.getItem(storageKey) === "1";

    } catch (error) {

        // Continue displaying the popup if storage is blocked.
        alreadySeen = false;

    }


    /* =====================================================
       OPEN POPUP
    ===================================================== */

    function openPopup() {

        previouslyFocused = document.activeElement;

        overlay.hidden = false;

        document.body.classList.add(
            "avenir-admp-open"
        );

        document.addEventListener(
            "keydown",
            handleKeyboard
        );

        const closeButton = overlay.querySelector(
            ".avenir-admp-close"
        );

        if (closeButton) {
            closeButton.focus();
        }

    }


    /* =====================================================
       CLOSE POPUP
    ===================================================== */

    function closePopup() {

        overlay.hidden = true;

        document.body.classList.remove(
            "avenir-admp-open"
        );

        document.removeEventListener(
            "keydown",
            handleKeyboard
        );

        if (
            previouslyFocused &&
            typeof previouslyFocused.focus === "function"
        ) {
            previouslyFocused.focus();
        }

    }


    /* =====================================================
       KEYBOARD ACCESSIBILITY
    ===================================================== */

    function handleKeyboard(event) {

        if (event.key === "Escape") {

            event.preventDefault();

            closePopup();

            return;
        }

        if (event.key !== "Tab") {
            return;
        }

        const elements = Array.from(
            dialog.querySelectorAll(
                'button:not([disabled]), ' +
                'input:not([disabled]), ' +
                'select:not([disabled]), ' +
                'a[href]'
            )
        ).filter(element => element.getClientRects().length > 0);

        if (!elements.length) {
            return;
        }

        const first = elements[0];
        const last = elements[elements.length - 1];

        if (
            event.shiftKey &&
            document.activeElement === first
        ) {

            event.preventDefault();

            last.focus();

        } else if (
            !event.shiftKey &&
            document.activeElement === last
        ) {

            event.preventDefault();

            first.focus();

        }

    }


    /* =====================================================
       CLOSE BUTTONS
    ===================================================== */

    overlay.querySelectorAll(
        "[data-avenir-admp-close]"
    ).forEach(function (button) {

        button.addEventListener("click", function () {

            closePopup();

        });

    });


    /* =====================================================
       CLOSE WHEN CLICKING OUTSIDE
    ===================================================== */

    overlay.addEventListener("click", function (event) {

        if (event.target === overlay) {

            closePopup();

        }

    });


    /* =====================================================
       MOBILE NUMBER INPUT
    ===================================================== */

    [
        "admp-primary-contact",
        "admp-secondary-contact"
    ].forEach(function (id) {

        const input = document.getElementById(id);

        if (!input) {
            return;
        }

        input.addEventListener("input", function () {

            input.value = input.value
                .replace(/\D/g, "")
                .slice(0, 10);

        });

    });


    /* =====================================================
       SHOW FIRST TIME ONLY
    ===================================================== */

    if (hasValidationErrors || !alreadySeen) {

        // Remember immediately so closing also counts as seen.
        try {

            localStorage.setItem(storageKey, "1");

        } catch (error) {

            // Storage unavailable.
        }

        openPopup();

    }
    
    
    
/* =====================================================
   FLOATING ADMISSION INQUIRY BUTTON - FIXED
===================================================== */

const admissionInquiryButton = document.getElementById(
    "avenirAdmissionInquiryTrigger"
);

if (admissionInquiryButton) {

    admissionInquiryButton.addEventListener("click", function (event) {

        event.preventDefault();

        // Reuse the existing popup function.
        // It handles the overlay, focus and keyboard events.

        if (overlay.hidden) {
            openPopup();
        }

    });

}


});

</script>

<!-- =========================================================
     END ADMISSION POPUP
========================================================= -->
@if(
    !empty($bodyCode) &&
    preg_match(
        '~\A\s*(?:(?:<script\b[^>]*>.*?</script\s*>|<!--.*?-->)\s*)+\z~is',
        $bodyCode
    )
)
    {!! $bodyCode !!}
@endif
