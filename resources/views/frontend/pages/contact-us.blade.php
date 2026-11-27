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
                    Contact Us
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
                        Contact Us
                    </span>

                </nav>

            </div>

        </div>

    </section>

    <!-- =========================================================
        INNER PAGE BREADCRUMB END
    ========================================================= -->

    <!-- =========================================================
     CONTACT PAGE START
========================================================= -->

    <section class="avenir-contact-page">

        <div class="avenir-container">

            <!-- =========================================================
     CONTACT INFO STRIP
========================================================= -->

            <section class="avenir-contact-info-strip">
                <!-- <div class="avenir-container"> -->
                    <div class="avenir-contact-info-grid">

                        <!-- CONTACT NO -->
                        <div class="avenir-contact-info-card" data-aos="fade-up" data-aos-duration="900"
                            data-aos-delay="0">
                            <div class="avenir-contact-info-icon">
                                <i class="fa-solid fa-phone-volume"></i>
                            </div>

                            <div class="avenir-contact-info-content">
                                <span class="avenir-contact-info-label">
                                    Contact No. 
                                </span>

                                <a href="tel:+919876543210" class="avenir-contact-info-value">
                                   <br/> +91 98765 43210
                                </a>
                            </div>
                        </div>

                        <!-- EMAIL -->
                        <div class="avenir-contact-info-card" data-aos="fade-up" data-aos-duration="900"
                            data-aos-delay="100">
                            <div class="avenir-contact-info-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>

                            <div class="avenir-contact-info-content">
                                <span class="avenir-contact-info-label" style="display:block;">
                                    Email
                                </span>

                                <a href="mailto:enquiry@avenirschool.org" class="avenir-contact-info-value">
                                    enquiry@avenirschool.org
                                </a>
                            </div>
                        </div>

                        <!-- ADDRESS -->
                        <div class="avenir-contact-info-card avenir-contact-info-card-address" data-aos="fade-up"
                            data-aos-duration="900" data-aos-delay="200">
                            <div class="avenir-contact-info-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>

                            <div class="avenir-contact-info-content">
                                <span class="avenir-contact-info-label">
                                    Address
                                </span>

                                <p class="avenir-contact-info-value avenir-contact-info-address-text">
                                    Avenir International School, Opp. Sadguru Ashram, Club Babylon Road,
                                    Sola, Science City, Ahmedabad - 380 060. Gujarat, India.
                                </p>
                            </div>
                        </div>

                    </div>
                <!-- </div> -->
            </section>


            <!-- =========================================================
                MAP + CONTACT FORM
            ========================================================= -->

            <div class="avenir-contact-main">

                <!-- =================================================
                    LEFT MAP
                ================================================== -->

                <div class="avenir-contact-map-side" data-aos="fade-right" data-aos-duration="900">

                    <div class="avenir-contact-map">

                        <iframe
                            src="https://www.google.com/maps?q=Survey%20No.%20952%2F2%2C%20Opp.%20Sadguru%20Ashram%2C%20Club%20Babylon%20Road%2C%20Sola%2C%20Science%20City%2C%20Ahmedabad%2C%20Gujarat&output=embed"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            title="Avenir International School Location"></iframe>

                    </div>


                    <!-- MAP BOTTOM LABEL -->

                    <div class="avenir-contact-map-footer">

                        <span class="avenir-contact-map-line"></span>

                        <div>
                            <small>
                                Visit Our Campus
                            </small>

                            <p>
                                Avenir International School
                            </p>
                        </div>

                    </div>

                </div>


                <!-- =================================================
                    RIGHT FORM
                ================================================== -->

                <div class="avenir-contact-form-panel" data-aos="fade-left" data-aos-duration="900">

                    <!-- GOLD TOP ACCENT -->

                    <span class="avenir-contact-form-accent"></span>


                    <!-- FORM HEADING -->

                    <div class="avenir-contact-form-head">

                        <span class="avenir-contact-form-label">
                            Contact Us
                        </span>

                        <h2>
                            Let’s Start a
                            <br>
                            Conversation
                        </h2>

                        <p>
                            Have a question? Share your details with us and our team
                            will get back to you.
                        </p>

                    </div>


                    <!-- =================================================
                        FORM
                    ================================================== -->

                    <form class="avenir-contact-form" action="{{ route('form.contact') }}" method="POST" data-avenir-form>
                        @csrf

                        <!-- ROW 1 -->

                        <div class="avenir-contact-form-row">

                            <div class="avenir-contact-field">

                                <label for="contactName">
                                    Name
                                </label>

                                <input type="text" id="contactName" name="name" placeholder="Enter your name" required>

                            </div>


                            <div class="avenir-contact-field">

                                <label for="contactEmail">
                                    Email
                                </label>

                                <input type="email" id="contactEmail" name="email" placeholder="Enter your email"
                                    required>

                            </div>

                        </div>


                        <!-- ROW 2 -->

                        <div class="avenir-contact-form-row">

                            <div class="avenir-contact-field">

                                <label for="contactPhone">
                                    Phone Number
                                </label>

                                <input type="tel" id="contactPhone" name="phone" placeholder="Enter phone number"
                                    required>

                            </div>


                            <div class="avenir-contact-field">

                                <label for="contactEnquiry">
                                    Type of Enquiry
                                </label>

                                <div class="avenir-contact-select-wrap">

                                    <select id="contactEnquiry" name="enquiry_type" required>

                                        <option value="" selected disabled>
                                            Select enquiry type
                                        </option>

                                        <option value="admission">
                                            Admission Enquiry
                                        </option>

                                        <option value="general">
                                            General Enquiry
                                        </option>

                                        <option value="career">
                                            Career Enquiry
                                        </option>

                                        <option value="other">
                                            Other
                                        </option>

                                    </select>

                                    <i class="fa-solid fa-angle-down"></i>

                                </div>

                            </div>
                        </div>
                        <!-- MESSAGE -->
                        <div class="avenir-contact-field avenir-contact-message">
                            <label for="contactMessage">
                                Message
                            </label>
                            <textarea id="contactMessage" name="message" placeholder="Write your message"
                                rows="4"></textarea>
                        </div>
                        <!-- BUTTON -->
                        <div class="avenir-contact-submit">
                            <button type="submit" class="avenir-why-btn avenir-why-btn-white">
                                <span>Submit</span>
                                <span class="avenir-why-btn-arrow" aria-hidden="true">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
     CONTACT PAGE END
========================================================= -->

    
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