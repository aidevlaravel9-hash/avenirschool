@include('frontend.partials.header')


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
                CBSE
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

                <span class="avenir-breadcrumb-current">
                    CBSE
                </span>

            </nav>

        </div>

    </div>

</section>


<!-- =========================================================
     CBSE MANDATORY PUBLIC DISCLOSURE SECTION
========================================================= -->

<section class="avenir-cbsd-page" id="cbse-disclosure">

    <div class="avenir-container">

        <!-- =============================================
             MAIN HEADING
        ============================================== -->

        <header
            class="avenir-cbsd-intro"
            data-aos="fade-up"
            data-aos-duration="800"
        >

            <!-- <span class="avenir-cbsd-eyebrow">
                CBSE
            </span> -->

            <h2>
                Mandatory Public Disclosure
            </h2>

            <!-- <p>
                School Information &amp; Documents
            </p> -->

        </header>


        <!-- =============================================
             SECTION A: GENERAL INFORMATION
        ============================================== -->

        <section
            class="avenir-cbsd-panel"
            id="cbse-general-information"
            aria-labelledby="cbsd-general-heading"
            data-aos="fade-up"
            data-aos-duration="750"
        >

            <h3
                class="avenir-cbsd-panel-title"
                id="cbsd-general-heading"
            >
                A: General Information
            </h3>


            <div
                class="avenir-cbsd-table-scroll"
                tabindex="0"
                role="region"
                aria-label="General information table"
            >

                <table class="avenir-cbsd-table">

                    <thead>
                        <tr>

                            <th
                                scope="col"
                                class="avenir-cbsd-serial"
                            >
                                S. No.
                            </th>

                            <th scope="col">
                                Information
                            </th>

                            <th scope="col">
                                Details
                            </th>

                        </tr>
                    </thead>


                    <tbody>
                        @if ($groups->has('General Information'))
                        {{-- ROWS FROM ADMIN PANEL (Admin > CBSE disclosure > General Information) --}}
                        @foreach ($groups['General Information'] as $row)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}.</th>

                            <td>
                                {{ $row->information }}
                            </td>

                            @if ($row->detail !== null && trim($row->detail) !== '')
                            <td>
                                {!! nl2br(e($row->detail)) !!}
                            </td>
                            @else
                            <td class="avenir-cbsd-pending">
                                N/A
                            </td>
                            @endif
                        </tr>
                        @endforeach
                        @else
                        {{-- DEFAULT STATIC ROWS (shown until records are added in admin) --}}

                        <!-- 1 -->

                        <tr>
                            <th scope="row">1.</th>

                            <td>
                                Name of the School
                            </td>

                            <td>
                                Avenir International School
                            </td>
                        </tr>


                        <!-- 2 -->

                        <tr>
                            <th scope="row">2.</th>

                            <td>
                                Affiliation No. (If Applicable)
                            </td>

                            <td class="avenir-cbsd-pending">
                                To be updated
                            </td>
                        </tr>


                        <!-- 3 -->

                        <tr>
                            <th scope="row">3.</th>

                            <td>
                                School Code (If Applicable)
                            </td>

                            <td class="avenir-cbsd-pending">
                                To be updated
                            </td>
                        </tr>


                        <!-- 4 -->

                        <tr>
                            <th scope="row">4.</th>

                            <td>
                                Complete Address with Pincode
                            </td>

                            <td>
                                Avenir International School, Opp. Sadguru Ashram, Club Babylon Road, Sola, Science City, Ahmedabad - 380 060. Gujarat. INDIA.
                            </td>
                        </tr>


                        <!-- 5 -->

                        <tr>
                            <th scope="row">5.</th>

                            <td>
                                Principal Name &amp; Qualification
                            </td>

                            <td class="avenir-cbsd-pending">
                                To be updated
                            </td>
                        </tr>


                        <!-- 6 -->

                        <tr>
                            <th scope="row">6.</th>

                            <td>
                                School Email ID
                            </td>

                            <td>
                                <a
                                    href="mailto:info@avenirschool.com"
                                    class="avenir-cbsd-text-link"
                                >
                                    info@avenirschool.com
                                </a>
                            </td>
                        </tr>


                        <!-- 7 -->

                        <tr>
                            <th scope="row">7.</th>

                            <td>
                                Contact Details (Landline/Mobile)
                            </td>

                            <td>
                                <a
                                    href="tel:+919877424242"
                                    class="avenir-cbsd-text-link"
                                >
                                    +91 98 77 42 42 42
                                </a>
                            </td>
                        </tr>

                        @endif
                    </tbody>

                </table>

            </div>

        </section>



        <!-- =============================================
             SECTION B: DOCUMENTS AND INFORMATION

             IMPORTANT:
             Upload the actual PDFs to assets/documents/
             using the filenames below, or update each href.
        ============================================== -->

        <section
            class="avenir-cbsd-panel"
            id="cbse-documents"
            aria-labelledby="cbsd-documents-heading"
            data-aos="fade-up"
            data-aos-duration="750"
        >

            <h3
                class="avenir-cbsd-panel-title"
                id="cbsd-documents-heading"
            >
                B: Documents and Information
            </h3>


            <div
                class="avenir-cbsd-table-scroll"
                tabindex="0"
                role="region"
                aria-label="CBSE documents table"
            >

                <table
                    class="avenir-cbsd-table avenir-cbsd-documents-table"
                >

                    <thead>
                        <tr>

                            <th
                                scope="col"
                                class="avenir-cbsd-serial"
                            >
                                S. No.
                            </th>

                            <th scope="col">
                                Documents / Information
                            </th>

                            <th
                                scope="col"
                                class="avenir-cbsd-file-col"
                            >
                                Upload Documents
                            </th>

                        </tr>
                    </thead>


                    <tbody>
                        @if ($groups->has('Documents and Information'))
                        {{-- ROWS FROM ADMIN PANEL (Admin > CBSE disclosure > Documents and Information) --}}
                        @foreach ($groups['Documents and Information'] as $row)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}.</th>

                            <td>
                                {{ $row->information }}
                            </td>

                            @if ($row->file_url)
                            <td>
                                <a
                                    href="{{ $row->file_url }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>
                            @else
                            <td class="avenir-cbsd-pending">
                                N/A
                            </td>
                            @endif
                        </tr>
                        @endforeach
                        @else
                        {{-- DEFAULT STATIC ROWS (shown until records are added in admin) --}}

                        <!-- DOCUMENT 1 -->

                        <tr>

                            <th scope="row">1.</th>

                            <td>
                                Copies of affiliation / upgradation
                                letter and recent extension of
                                affiliation, if any
                            </td>

                            <td>
                                <a
                                    href="{{ asset('assets/documents/affiliation-letter.pdf') }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>

                        </tr>


                        <!-- DOCUMENT 2 -->

                        <tr>

                            <th scope="row">2.</th>

                            <td>
                                Copies of societies / trust / company
                                registration / renewal certificate,
                                as applicable
                            </td>

                            <td>
                                <a
                                    href="{{ asset('assets/documents/registration-certificate.pdf') }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>

                        </tr>


                        <!-- DOCUMENT 3 -->

                        <tr>

                            <th scope="row">3.</th>

                            <td>
                                Copy of No Objection Certificate (NOC)
                                issued, if applicable, by the
                                State Govt. / UT
                            </td>

                            <td>
                                <a
                                    href="{{ asset('assets/documents/noc-certificate.pdf') }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>

                        </tr>


                        <!-- DOCUMENT 4 -->

                        <tr>

                            <th scope="row">4.</th>

                            <td>
                                Copies of recognition certificate
                                under RTE Act, 2009, and its renewal
                                if applicable
                            </td>

                            <td>
                                <a
                                    href="{{ asset('assets/documents/rte-certificate.pdf') }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>

                        </tr>


                        <!-- DOCUMENT 5 -->

                        <tr>

                            <th scope="row">5.</th>

                            <td>
                                Copy of valid building safety certificate
                                as per the National Building Code
                            </td>

                            <td>
                                <a
                                    href="{{ asset('assets/documents/building-safety.pdf') }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>

                        </tr>


                        <!-- DOCUMENT 6 -->

                        <tr>

                            <th scope="row">6.</th>

                            <td>
                                Copy of valid fire safety certificate
                                issued by the competent authority
                            </td>

                            <td>
                                <a
                                    href="{{ asset('assets/documents/fire-safety.pdf') }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>

                        </tr>


                        <!-- DOCUMENT 7 -->

                        <tr>

                            <th scope="row">7.</th>

                            <td>
                                Copy of the DEO certificate submitted
                                by the school for affiliation /
                                upgradation / extension of affiliation
                                or self-certification by school
                            </td>

                            <td>
                                <a
                                    href="{{ asset('assets/documents/deo-certificate.pdf') }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>

                        </tr>


                        <!-- DOCUMENT 8 -->

                        <tr>

                            <th scope="row">8.</th>

                            <td>
                                Copies of valid water, health and
                                sanitation certificates
                            </td>

                            <td>
                                <a
                                    href="{{ asset('assets/documents/water-health-sanitation.pdf') }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>

                        </tr>

                        @endif
                    </tbody>

                </table>

            </div>

        </section>



        <!-- =============================================
             SECTION C: RESULT AND ACADEMICS
        ============================================== -->

        <section
            class="avenir-cbsd-panel"
            id="cbse-results-academics"
            aria-labelledby="cbsd-results-heading"
            data-aos="fade-up"
            data-aos-duration="750"
        >

            <h3
                class="avenir-cbsd-panel-title"
                id="cbsd-results-heading"
            >
                C: Result and Academics
            </h3>


            <div
                class="avenir-cbsd-table-scroll"
                tabindex="0"
                role="region"
                aria-label="Result and academics table"
            >

                <table
                    class="avenir-cbsd-table avenir-cbsd-documents-table"
                >

                    <thead>
                        <tr>

                            <th
                                scope="col"
                                class="avenir-cbsd-serial"
                            >
                                S. No.
                            </th>

                            <th scope="col">
                                Documents / Information
                            </th>

                            <th
                                scope="col"
                                class="avenir-cbsd-file-col"
                            >
                                Upload Documents
                            </th>

                        </tr>
                    </thead>


                    <tbody>
                        @if ($groups->has('Result and Academics'))
                        {{-- ROWS FROM ADMIN PANEL (Admin > CBSE disclosure > Result and Academics) --}}
                        @foreach ($groups['Result and Academics'] as $row)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}.</th>

                            <td>
                                {{ $row->information }}
                            </td>

                            @if ($row->file_url)
                            <td>
                                <a
                                    href="{{ $row->file_url }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>
                            @else
                            <td class="avenir-cbsd-pending">
                                N/A
                            </td>
                            @endif
                        </tr>
                        @endforeach
                        @else
                        {{-- DEFAULT STATIC ROWS (shown until records are added in admin) --}}

                        <!-- DOCUMENT 1 -->

                        <tr>

                            <th scope="row">1.</th>

                            <td>
                                Fee structure of the school
                            </td>

                            <td>
                                <a
                                    href="{{ asset('assets/documents/fee-structure.pdf') }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>

                        </tr>


                        <!-- DOCUMENT 2 -->

                        <tr>

                            <th scope="row">2.</th>

                            <td>
                                Annual academic calendar
                            </td>

                            <td>
                                <a
                                    href="{{ asset('assets/documents/academic-calendar.pdf') }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>

                        </tr>


                        <!-- DOCUMENT 3 -->

                        <tr>

                            <th scope="row">3.</th>

                            <td>
                                List of School Management Committee (SMC)
                            </td>

                            <td>
                                <a
                                    href="{{ asset('assets/documents/smc.pdf') }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>

                        </tr>


                        <!-- DOCUMENT 4 -->

                        <tr>

                            <th scope="row">4.</th>

                            <td>
                                List of Parents Teachers Association
                                (PTA) members
                            </td>

                            <td>
                                <a
                                    href="{{ asset('assets/documents/pta-members.pdf') }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>

                        </tr>


                        <!-- DOCUMENT 5 -->

                        <tr>

                            <th scope="row">5.</th>

                            <td>
                                Last three-year result of the board
                                examination as per applicability
                            </td>

                            <td>
                                <a
                                    href="{{ asset('assets/documents/board-results.pdf') }}"
                                    class="avenir-cbsd-file-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    View File
                                </a>
                            </td>

                        </tr>

                        @endif
                    </tbody>

                </table>

            </div>

        </section>

    </div>

</section>

<!-- =========================================================
     CBSE MANDATORY PUBLIC DISCLOSURE SECTION END
========================================================= -->


@include('frontend.partials.footer')

<!-- =========================================================
     SCRIPTS (UNCHANGED)
========================================================= -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
