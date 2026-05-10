@extends('layouts.app')

@section('title', 'Naina Camila — About')

@section('content')
<!-- Bagian Intro Section -->
<section class="section">
    <div class="intro">
        <div class="intro-image">
            <img src="{{ asset('img/hero.jpeg') }}" alt="Naina Camila" />
        </div>
        <div class="intro-text">
            <span class="label">About Me</span>
            <h1>Shaping <em>digital</em><br>experiences that captivate users</h1>
            <p>I'm Naina Camila — a UI/UX Designer and Frontend Developer passionate about creating user-centered digital experiences. I combine design thinking with front-end development to build functional and visually engaging products.</p>
            <p>I have been exploring UI/UX design through various personal projects and case studies, focusing on user research, wireframing, and prototyping to solve real-world problems.</p>
            <div class="divider"></div>
            <ul class="highlights">
                <li>User Interface (UI) Design</li>
                <li>User Experience (UX) Research</li>
                <li>Wireframing & Prototyping</li>
                <li>Frontend Development (ReactJS, JavaScript, Tailwind CSS, Etc)</li>
                <li>Responsive Web Design</li>
            </ul>
            <div class="intro-cta">
                <a href="{{ route('project') }}" class="btn btn-primary">View My Project</a>
                <a href="https://drive.google.com/uc?export=download&id=1YIOXQYTJZyem_wsz3L6Kb3FZvUb5NxSh" class="btn btn-outline" target="_blank">Download CV</a>
            </div>
        </div>
    </div>
</section>

<!-- Bagian motivasi dan prinsip design -->
<section class="section section-alt">
    <div style="max-width:1200px; margin:0 auto 40px;">
        <span class="label">What drives me</span>
        <h2 style="font-family:var(--font-display); font-size:clamp(2rem,3vw,3rem); font-weight:300;">
            My design <em style="font-style:italic;">philosophy</em>
        </h2>
    </div>
    <div class="values-grid">
        <div class="value-item">
            <span class="value-num">01</span>
            <div class="value-title">User-Centered Thinking</div>
            <p class="value-desc">I design with empathy — understanding user needs, behaviors, and pain points to create intuitive and meaningful digital experiences.</p>
        </div>
        <div class="value-item">
            <span class="value-num">02</span>
            <div class="value-title">Design meets Code</div>
            <p class="value-desc">I bridge the gap between design and development, turning ideas into responsive and functional interfaces using modern frontend technologies.</p>
        </div>
        <div class="value-item">
            <span class="value-num">03</span>
            <div class="value-title">Clarity & Simplicity</div>
            <p class="value-desc">I believe great design is invisible. Clean layouts, clear hierarchy, and thoughtful interactions help users focus on what truly matters.</p>
        </div>
    </div>
</section>

<!-- Bagian Timeline Pengalaman Kerja -->
<section class="section">
    <div class="timeline-wrap">
        <div class="section-head">
            <div>
                <span class="label">Work History</span>
                <h2>Experience <em>journey</em></h2>
            </div>
        </div>
        <div class="timeline">
            <div class="tl-item">
                <div class="tl-date">January 2025 — Present</div>
                <div class="tl-line"></div>
                <div class="tl-content">
                    <div class="tl-role">Freelance Graphic & Social Media Designer</div>
                    <div class="tl-company">Self-employed</div>
                    <p class="tl-desc">Designing posters, social media content, and promotional materials for various clients. Focused on creating visually engaging and brand-consistent designs. Collaborating with clients to translate ideas into effective visual communication.</p>
                    <span class="tl-status">Current</span>
                </div>
            </div>
            <div class="tl-item">
                <div class="tl-date">July 2025 — October 2025</div>
                <div class="tl-line"></div>
                <div class="tl-content">
                    <div class="tl-role">IT Business Analyst Intern</div>
                    <div class="tl-company">Paramadina University, Jakarta</div>
                    <p class="tl-desc">Conducted research and compiled documentation for the Technology and Information Systems Strategic Plan. Developed SOPs, policies, and system usage guidelines. Designed and analyzed questionnaires to assess IT maturity levels. Assisted in updating system documentation and supporting system updates, including Laravel-based systems.</p>
                    <span class="tl-status done">Completed</span>
                </div>
            </div>
            <div class="tl-item">
                <div class="tl-date">March 2024 — September 2024</div>
                <div class="tl-line"></div>
                <div class="tl-content">
                    <div class="tl-role">Community Engagement Assistant (MBKM Program)</div>
                    <div class="tl-company">Melati Waste Bank, South Tangerang</div>
                    <p class="tl-desc">Participated in a community service program focused on household waste management education. Created visual materials such as posters and infographics to support outreach activities. Assisted in program documentation, reporting, evaluation, and distribution of waste management tools.</p>
                    <span class="tl-status done">Completed</span>
                </div>
            </div>
            <div class="tl-item">
                <div class="tl-date">January 2024 — August 2024</div>
                <div class="tl-line"></div>
                <div class="tl-content">
                    <div class="tl-role">Volunteer Crew & Interviewer</div>
                    <div class="tl-company">The Sounds Project</div>
                    <p class="tl-desc">Conducted post-performance interviews with artists at the Room Stage. Supported media documentation and social media content production. Collaborated with the media team to ensure smooth and timely event coverage.</p>
                    <span class="tl-status done">Completed</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bagian Quote -->
<section class="quote-section">
    <blockquote>
        <p class="big-quote">"UI is what users see,<br>UX is what they feel,<br>Frontend is what brings it to life."</p>
        <cite class="quote-attr">— Naina Camila</cite>
    </blockquote>
</section>
@endsection