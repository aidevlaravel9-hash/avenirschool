@include('frontend.partials.header')

<!-- =========================================================
     INNER PAGE BREADCRUMB (UNCHANGED)
========================================================= -->
<section class="avenir-breadcrumb" style="background-image: url('{{ asset('assets/images/breadcrumb.jpg') }}');">
    <div class="avenir-breadcrumb-overlay"></div>
    <div class="avenir-container">
        <div class="avenir-breadcrumb-content" data-aos="fade-right" data-aos-duration="900">
            <h1 class="avenir-breadcrumb-title">Signature Programs</h1>
            <nav class="avenir-breadcrumb-nav" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="avenir-breadcrumb-home" aria-label="Home"><i class="fa-solid fa-house"></i></a>
                <span class="avenir-breadcrumb-separator"><i class="fa-solid fa-angle-right"></i></span>
                <a href="#" class="avenir-breadcrumb-link">Education</a>
                <span class="avenir-breadcrumb-separator"><i class="fa-solid fa-angle-right"></i></span>
                <span class="avenir-breadcrumb-current">Signature Programs</span>
            </nav>
        </div>
    </div>
</section>

<!-- =========================================================
     SIGNATURE PROGRAMS - THREE DISTINCT TAB LAYOUTS
========================================================= -->
<section class="avenir-sig-section" id="signature-programs">
    <div class="avenir-container">
        <div class="avenir-sig-heading" data-aos="fade-up" data-aos-duration="800">
            <span class="avenir-sig-heading-line"></span>
            <h2>Signature Programs</h2>
            <span class="avenir-sig-heading-line"></span>
        </div>

        <!-- Existing Bootstrap bundle handles keyboard and click interactions. -->
        <div class="nav avenir-sig-tabs" id="avenir-sig-tabs" role="tablist" aria-label="Signature Programs">
            <button class="nav-link avenir-sig-tab active" id="avenir-space-tab"
                data-bs-toggle="tab" data-bs-target="#avenir-space-panel" type="button"
                role="tab" aria-controls="avenir-space-panel" aria-selected="true">
                <i class="fa-solid fa-satellite-dish" aria-hidden="true"></i><span>Space Gurukul</span>
            </button>
            <button class="nav-link avenir-sig-tab" id="avenir-kiddo-tab"
                data-bs-toggle="tab" data-bs-target="#avenir-kiddo-panel" type="button"
                role="tab" aria-controls="avenir-kiddo-panel" aria-selected="false">
                <i class="fa-regular fa-lightbulb" aria-hidden="true"></i><span>Kiddopreneur</span>
            </button>
            <button class="nav-link avenir-sig-tab" id="avenir-money-tab"
                data-bs-toggle="tab" data-bs-target="#avenir-money-panel" type="button"
                role="tab" aria-controls="avenir-money-panel" aria-selected="false">
                <i class="fa-solid fa-coins" aria-hidden="true"></i><span>MoneyWise</span>
            </button>
        </div>

        <div class="tab-content avenir-sig-tab-content" id="avenir-sig-tab-content">

            <!-- =================================================
                 TAB 1: SPACE GURUKUL - SQUARE PHOTO + OPEN CONTENT
            ================================================== -->
            <div class="tab-pane fade show active" id="avenir-space-panel" role="tabpanel"
                aria-labelledby="avenir-space-tab" tabindex="0">
                <article class="avenir-sig-space">

                    <div class="avenir-sig-space-content">

                        <!-- TOP: SIMPLE SQUARE PHOTO + INTRODUCTION + LEARNING ARC -->
                        <div class="avenir-sig-space-top">

                            <div class="avenir-sig-space-photo">
                                <img src="{{ asset('assets/images/space-gurukul.jpg') }}"
                                    alt="Student exploring astronomy with a telescope" loading="lazy">
                            </div>

                            <div class="avenir-sig-space-top-content">
                                <div class="avenir-sig-space-intro">
                                    <div class="avenir-sig-title-row">
                                        <!-- <span class="avenir-sig-icon"><i class="fa-solid fa-satellite-dish" aria-hidden="true"></i></span> -->
                                        <h3>Space Gurukul</h3>
                                    </div>
                                    <p class="avenir-sig-meta">Space and Astronomy <span>|</span> Grades 1 to 10 <span>|</span> One dedicated session every week</p>
                                    <p>Long before there were classrooms, people learnt by observing the sky. Space Gurukul brings this enduring human curiosity into the weekly life of the school. A dedicated program in space, astronomy and STEM learning, it connects classroom science with some of humanity’s most compelling questions, and encourages students to pursue them with method and rigour.</p>
                                    <p class="avenir-sig-emphasis">Its purpose is to turn the question “Why?” into the habit of “Let me find out.”</p>
                                </div>

                                <div class="avenir-sig-space-arc-col">
                                    <div class="avenir-sig-space-arc-heading">
                                        <h4 class="avenir-sig-subtitle">
                                            <!-- <i class="fa-solid fa-layer-group" aria-hidden="true"></i> -->
                                             The Learning Arc</h4>
                                        <p class="avenir-sig-caption">Space Gurukul shapes curiosity into scientific thought</p>
                                    </div>
                                    <div class="avenir-sig-arc" aria-label="Curiosity to Scientific Thinking to Exploration">
                                        <div class="avenir-sig-arc-step">
                                            <i class="fa-regular fa-lightbulb" aria-hidden="true"></i>
                                            <strong>Curiosity</strong>
                                            <small>Looking up at the sky and asking what lies beyond</small>
                                        </div>
                                        <span class="avenir-sig-flow-arrow" aria-hidden="true">→</span>
                                        <div class="avenir-sig-arc-step">
                                            <i class="fa-solid fa-atom" aria-hidden="true"></i>
                                            <strong>Scientific Thinking</strong>
                                            <small>Observing, testing and reasoning from evidence</small>
                                        </div>
                                        <span class="avenir-sig-flow-arrow" aria-hidden="true">→</span>
                                        <div class="avenir-sig-arc-step avenir-sig-arc-step-last">
                                            <i class="fa-solid fa-rocket" aria-hidden="true"></i>
                                            <strong>Exploration</strong>
                                            <small>Research, innovation and space technology</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BOTTOM: PROGRESSION AT LEFT; LEARNING NOTES AT RIGHT -->
                        <div class="avenir-sig-space-bottom">
                            <div class="avenir-sig-space-table">
                                <h4 class="avenir-sig-subtitle"><i class="fa-solid fa-chart-column" aria-hidden="true"></i> Learning Progression</h4>
                                <div class="avenir-sig-table-wrap">
                                    <table class="avenir-sig-table">
                                        <thead><tr><th scope="col">Grades</th><th scope="col">Focus of Study</th></tr></thead>
                                        <tbody>
                                            <tr><th scope="row">1 and 2</th><td>Curiosity about space and the foundations of astronomy</td></tr>
                                            <tr><th scope="row">3 to 5</th><td>The solar system, stars, planets and space exploration</td></tr>
                                            <tr><th scope="row">6 to 8</th><td>Astronomy, satellites, rockets and space technology</td></tr>
                                            <tr><th scope="row">9 and 10</th><td>Advanced concepts, research, space technology and innovation</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="avenir-sig-space-notes">
                                <div class="avenir-sig-space-note">
                                    <h4 class="avenir-sig-subtitle"><i class="fa-solid fa-people-group" aria-hidden="true"></i> How Students Learn</h4>
                                    <p>Students work through models, experiments, demonstrations, projects and observation-based activities, with exposure to telescopes wherever feasible. They study the Moon and planetary science, follow space missions, take on problem-solving challenges and present their own research. The weekly session is supported through the year by projects, events and special workshops.</p>
                                </div>
                                <div class="avenir-sig-space-note">
                                    <h4 class="avenir-sig-subtitle"><i class="fa-regular fa-star" aria-hidden="true"></i> What Makes It Distinctive</h4>
                                    <p>Science is often learnt as a body of settled answers. Space Gurukul asks students to look beyond the classroom and engage with questions that remain open, about the universe and their place within it. Across ten years, curiosity is shaped into the discipline of scientific thought.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SPACE GURUKUL CTA -->

                    <div class="avenir-sig-space-cta avenir-sig-cta-banner">

                        <div class="avenir-sig-cta-icon">
                            <i class="fa-solid fa-pencil"></i>
                        </div>

                        <p>
                            Give your child an education that reaches beyond the textbook.
                        </p>

                        <a href="{{ route('apply-admission') }}" class="avenir-why-btn avenir-why-btn-white" data-aos="fade-up">

                            <span>
                                Enroll Now
                            </span>

                            <span class="avenir-why-btn-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>

                        </a>

                    </div>

                </article>
            </div>

            <!-- =================================================
                 TAB 2: KIDDOPRENEUR - MATCHING SPACE GURUKUL DESIGN
            ================================================== -->
            <div class="tab-pane fade" id="avenir-kiddo-panel" role="tabpanel"
                aria-labelledby="avenir-kiddo-tab" tabindex="0">
                <article class="avenir-sig-kiddo">

                    <div class="avenir-sig-kiddo-content">
                        <!-- TOP: SQUARE PHOTO LEFT AND ORIGINAL INTRO RIGHT -->
                        <div class="avenir-sig-kiddo-hero">
                            <div class="avenir-sig-kiddo-photo">
                                <img src="{{ asset('assets/images/kiddopreneur.jpg') }}"
                                    alt="Students developing ideas together for a school venture" loading="lazy">
                            </div>
                            <div class="avenir-sig-kiddo-intro">
                                <div class="avenir-sig-title-row">
                                    <!-- <span class="avenir-sig-icon"><i class="fa-regular fa-lightbulb" aria-hidden="true"></i></span> -->
                                    <h3>Kiddopreneur</h3>
                                </div>
                                <p class="avenir-sig-meta">Entrepreneurship and Innovation <span>|</span> Grades 3 to 10 <span>|</span> Weekly or fortnightly sessions, with an annual Kiddopreneur Challenge</p>
                                <p>Every enterprise begins when someone notices a problem and decides to do something about it. From Grade 3, Kiddopreneur nurtures this disposition in students, introducing them to the habits of creating solutions, taking initiative and understanding how ideas can create value.</p>
                                <p class="avenir-sig-emphasis">The aim is to cultivate an entrepreneurial mindset in every student; a mindset grounded in initiative, creativity, resilience and the ability to solve problems, which helps regardless of the path they choose.</p>
                            </div>
                        </div>

                        <!-- THE KIDDOPRENEUR JOURNEY: FULL WIDTH -->
                        <div class="avenir-sig-kiddo-journey-wrap">
                            <h4 class="avenir-sig-subtitle"><i class="fa-solid fa-route" aria-hidden="true"></i> The Kiddopreneur Journey</h4>
                            <p class="avenir-sig-caption">Every idea travels from a problem noticed to value created</p>
                            <div class="avenir-sig-kiddo-journey-scroll">
                                <div class="avenir-sig-kiddo-journey" aria-label="Problem, Idea, Solution, Product, Customer, Value">
                                    <div><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><strong>Problem</strong></div>
                                    <div><i class="fa-regular fa-lightbulb" aria-hidden="true"></i><strong>Idea</strong></div>
                                    <div><i class="fa-solid fa-gears" aria-hidden="true"></i><strong>Solution</strong></div>
                                    <div><i class="fa-solid fa-cube" aria-hidden="true"></i><strong>Product</strong></div>
                                    <div><i class="fa-solid fa-users" aria-hidden="true"></i><strong>Customer</strong></div>
                                    <div><i class="fa-solid fa-gem" aria-hidden="true"></i><strong>Value</strong></div>
                                </div>
                            </div>
                            <p class="avenir-sig-journey-foot">Students carry their own ideas through every stage.</p>
                        </div>

                        <!-- LEARNING AND DISTINCTIVE DETAILS -->
                        <div class="avenir-sig-kiddo-bottom">
                            <div class="avenir-sig-kiddo-learning">
                                <div class="avenir-sig-kiddo-learning-heading">
                                    <h4 class="avenir-sig-subtitle"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i> What Students Learn</h4>
                                </div>
                                <div class="avenir-sig-kiddo-skills">
                                    <div class="avenir-sig-kiddo-skill">
                                        <span><i class="fa-solid fa-bullseye" aria-hidden="true"></i></span>
                                        <p><strong>Thinking like a founder:</strong> identifying problems, generating ideas, creativity and decision-making</p>
                                    </div>
                                    <div class="avenir-sig-kiddo-skill">
                                        <span><i class="fa-solid fa-cubes" aria-hidden="true"></i></span>
                                        <p><strong>Building something of value:</strong> product and service thinking, customer understanding, basic costing, pricing, branding and marketing</p>
                                    </div>
                                    <div class="avenir-sig-kiddo-skill">
                                        <span><i class="fa-solid fa-people-group" aria-hidden="true"></i></span>
                                        <p><strong>Leading with resilience:</strong> teamwork, presentation and pitching, and learning from failure</p>
                                    </div>
                                </div>
                                <p class="avenir-sig-kiddo-followup">As they progress, students develop business ideas, student ventures and product prototypes, and take part in entrepreneurial challenges. The year culminates in the annual Kiddopreneur Challenge, where students present their ventures.</p>

                            </div>
                            <div class="avenir-sig-kiddo-distinctive">
                                <h4 class="avenir-sig-subtitle"><i class="fa-regular fa-star" aria-hidden="true"></i> What Makes It Distinctive</h4>
                                <p>Entrepreneurship at Avenir is experienced, and never left as theory. Students carry their ideas through each stage, from identifying a problem to creating value for someone else. Along the way, they learn to think like creators, work collaboratively and approach setbacks with resilience.</p>
                            </div>
                        </div>
                    </div>

                    <!-- KIDDOPRENEUR CTA -->

                <div class="avenir-sig-kiddo-cta avenir-sig-cta-banner">

                    <div class="avenir-sig-cta-icon">
                        <i class="fa-solid fa-pencil"></i>
                    </div>

                    <p>
                        Let your child learn what tomorrow will ask of them.
                    </p>

                    <a href="{{ route('apply-admission') }}" class="avenir-why-btn avenir-why-btn-white" data-aos="fade-up">

                        <span>
                            Enroll Now
                        </span>

                        <span class="avenir-why-btn-arrow">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </a>

                </div>
                </article>
            </div>

            <!-- =================================================
                 TAB 3: MONEYWISE - MATCHING SPACE GURUKUL DESIGN
            ================================================== -->
            <div class="tab-pane fade" id="avenir-money-panel" role="tabpanel"
                aria-labelledby="avenir-money-tab" tabindex="0">
                <article class="avenir-sig-money">
                    <div class="avenir-sig-money-content">
                        <!-- TOP: SQUARE PHOTO LEFT AND ORIGINAL INTRO RIGHT -->
                        <div class="avenir-sig-money-hero">
                            <div class="avenir-sig-money-photo">
                                <img src="{{ asset('assets/images/moneywise.jpg') }}"
                                    alt="Student practising saving and understanding money" loading="lazy">
                            </div>
                            <div class="avenir-sig-money-intro">
                                <div class="avenir-sig-title-row">
                                    <!-- <span class="avenir-sig-icon"><i class="fa-solid fa-coins" aria-hidden="true"></i></span> -->
                                    <h3>MoneyWise</h3>
                                </div>
                                <p class="avenir-sig-meta">Financial Literacy <span>|</span> Grades 1 to 12 <span>|</span> Weekly or fortnightly sessions, integrated with Mathematics, Social Science and Kiddopreneur</p>
                                <p>Few decisions shape an adult life as consistently as decisions about money, yet the subject is often missing from traditional classroom learning. MoneyWise addresses that absence through a structured, age-appropriate program that runs from Grade 1 to Grade 12 and grows in complexity as students mature.</p>
                                <p class="avenir-sig-emphasis">Its goal is clear. Students should become financially aware long before they become financially independent.</p>
                            </div>
                        </div>

                        <!-- LOWER: PROGRESSION LEFT AND NOTES RIGHT -->
                        <div class="avenir-sig-money-lower">
                            <div class="avenir-sig-money-progression">
                                <h4 class="avenir-sig-subtitle"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i> Learning Progression</h4>
                                <div class="avenir-sig-table-wrap">
                                    <table class="avenir-sig-table">
                                        <thead><tr><th scope="col">Stage</th><th scope="col">Grades</th><th scope="col">What Students Learn</th></tr></thead>
                                        <tbody>
                                            <tr><th scope="row">Foundations</th><td>1 to 5</td><td>Understanding money, needs and wants, saving, spending and basic budgeting</td></tr>
                                            <tr><th scope="row">Systems</th><td>6 to 8</td><td>Banking, digital payments, budgeting, interest, financial choices and consumer awareness</td></tr>
                                            <tr><th scope="row">Planning</th><td>9 to 12</td><td>Personal budgeting, banking and credit, investment and risk, entrepreneurship finance and financial planning</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="avenir-sig-money-notes">
                                <div class="avenir-sig-money-note">
                                    <h4 class="avenir-sig-subtitle"><i class="fa-solid fa-book-open" aria-hidden="true"></i> How Students Learn</h4>
                                    <p>Financial concepts are woven into mathematics, social science and entrepreneurship, and practised through real-life projects. Students encounter money in familiar situations, so that each principle is applied as well as understood.</p>
                                    <div class="avenir-sig-money-subjects" aria-label="MoneyWise connects school subjects and practical projects">
                                        <span>Mathematics</span><span>Social Science</span><span>Kiddopreneur</span><span>Real-Life Projects</span>
                                    </div>
                                </div>
                                <div class="avenir-sig-money-note">
                                    <h4 class="avenir-sig-subtitle"><i class="fa-regular fa-star" aria-hidden="true"></i> What Makes It Distinctive</h4>
                                    <p>MoneyWise gives students the opportunity to develop a capability that will shape their future. The ability to make informed and responsible financial decisions. Over twelve years, this learning develops into the judgement of financially aware young adults.</p>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- MONEYWISE CTA -->

                <div class="avenir-sig-money-cta avenir-sig-cta-banner">

                    <div class="avenir-sig-cta-icon">
                        <i class="fa-solid fa-pencil"></i>
                    </div>

                    <p>
                        Let your child learn what tomorrow will ask of them.
                    </p>

                    <a href="{{ route('apply-admission') }}" class="avenir-why-btn avenir-why-btn-white" data-aos="fade-up">

                        <span>
                            Enroll Now
                        </span>

                        <span class="avenir-why-btn-arrow">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </a>

                </div>
                </article>
            </div>

        </div>
    </div>
</section>

<!-- =========================================================
     ENRICHMENT PROGRAMS (CONTENT AND FORMAT PRESERVED)
========================================================= -->
<section class="avenir-sig-enrichment" id="enrichment-programs">
    <div class="avenir-container">
        <div class="avenir-sig-enrichment-heading" data-aos="fade-up" data-aos-duration="850">
            <span class="avenir-sig-heading-line"></span>
            <h2>Enrichment Programs</h2>
            <p>Six further programs strengthen the abilities that underpin every subject. Each holds a regular place in the school week.</p>
        </div>
        <div class="avenir-sig-enrichment-grid">
            <article class="avenir-sig-enrichment-item">
                <span class="avenir-sig-enrichment-icon"><i class="fa-solid fa-calculator" aria-hidden="true"></i></span>
                <div><h3>Mental Mathematics</h3>
                    <p class="avenir-sig-enrichment-meta">Grades 1 to 8 | 10 to 15 minutes of regular practice, with a weekly or fortnightly challenge</p>
                    <p>Mental calculation, number patterns, estimation, logical reasoning and inter-house challenges build number sense, speed and accuracy. The aim goes beyond faster arithmetic; it is about teaching students to think mathematically.</p></div>
            </article>
            <article class="avenir-sig-enrichment-item">
                <span class="avenir-sig-enrichment-icon"><i class="fa-solid fa-microphone-lines" aria-hidden="true"></i></span>
                <div><h3>Elocution and Public Speaking</h3>
                    <p class="avenir-sig-enrichment-meta">Grades 1 to 12 | Weekly practice, with monthly and term presentations and competitions</p>
                    <p>Through elocution, storytelling, recitation, debate, group discussion, extempore speaking and anchoring, every student is given regular opportunities to speak, present and express. Confident communication becomes part of everyday school life, well beyond a few annual events.</p></div>
            </article>
            <article class="avenir-sig-enrichment-item">
                <span class="avenir-sig-enrichment-icon"><i class="fa-solid fa-language" aria-hidden="true"></i></span>
                <div><h3>Vocabulary and Language Enrichment</h3>
                    <p class="avenir-sig-enrichment-meta">Grades 1 to 8, with advanced communication continuing through senior school | Short weekly activities</p>
                    <p>Word meanings and usage, word-building, spelling, reading, creative writing and word challenges develop a rich vocabulary and confidence with language. Vocabulary is cultivated as an ongoing habit, far beyond a chapter in an English textbook.</p></div>
            </article>
            <article class="avenir-sig-enrichment-item">
                <span class="avenir-sig-enrichment-icon"><i class="fa-solid fa-globe" aria-hidden="true"></i></span>
                <div><h3>GK, Quiz and Awareness</h3>
                    <p class="avenir-sig-enrichment-meta">Grades 1 to 12 | Weekly GK, with monthly and term quizzes</p>
                    <p>Students explore India and the world, science and technology, the environment, culture, history and current affairs through weekly questions, house quizzes and inter-school competitions. The program builds recall, research skills and a lasting curiosity about the world beyond the textbook.</p></div>
            </article>
            <article class="avenir-sig-enrichment-item">
                <span class="avenir-sig-enrichment-icon"><i class="fa-solid fa-hand-holding-heart" aria-hidden="true"></i></span>
                <div><h3>Value Education and Life Skills</h3>
                    <p class="avenir-sig-enrichment-meta">Nursery to Grade 12 | Weekly sessions, with daily integration into school life</p>
                    <p>Respect, integrity, empathy, responsibility, discipline, gratitude, resilience and citizenship are explored through stories, role play, real situations, reflection and community activities. Values at Avenir are experienced, practised and demonstrated, until they become part of how students conduct themselves.</p></div>
            </article>
            <article class="avenir-sig-enrichment-item">
                <span class="avenir-sig-enrichment-icon"><i class="fa-solid fa-robot" aria-hidden="true"></i></span>
                <div><h3>STEM and Innovation</h3>
                    <p class="avenir-sig-enrichment-meta">Grades 3 to 12 | Weekly or fortnightly lab sessions, with projects and innovation challenges</p>
                    <p>Experiments, building and making, coding, robotics, engineering challenges, design thinking, prototyping and AI awareness connect science and mathematics with real problems. Students learn to move from "What is it?" to "How does it work?", "Why does it work?" and "Can I make it better?"</p></div>
            </article>
        </div>
        <div class="avenir-sig-enrichment-cta">
            <p>Give your child opportunity to experience the future of education.</p>
            <a href="{{ route('apply-admission') }}" class="avenir-why-btn" data-aos="fade-up" data-aos-delay="240">
                <span>
                    Enroll now
                </span>

                <span class="avenir-why-btn-arrow">
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </a>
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
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const programTabs = {
            '#avenir-space-panel': 'avenir-space-tab',
            '#avenir-kiddo-panel': 'avenir-kiddo-tab',
            '#avenir-money-panel': 'avenir-money-tab'
        };

        function activateProgramTab() {

            const hash = window.location.hash;
            const tabId = programTabs[hash];

            if (!tabId) return;

            const tabButton = document.getElementById(tabId);
            const tabPanel = document.getElementById(hash.substring(1));

            if (tabButton) {

                const tab = bootstrap.Tab.getOrCreateInstance(tabButton);

                tab.show();

                setTimeout(function () {

                    // Remove unwanted browser focus
                    if (tabPanel && document.activeElement === tabPanel) {
                        tabPanel.blur();
                    }

                    document.getElementById('signature-programs')
                        .scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });

                    if (typeof AOS !== 'undefined') {
                        AOS.refresh();
                    }

                }, 200);
            }
        }

        activateProgramTab();

        window.addEventListener('hashchange', activateProgramTab);

    });
</script>
</body>
</html>