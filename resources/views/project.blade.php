@extends('layouts.app')

@section('title', 'Naina Camila — Projects')

@section('content')
<style>
    .project-card {
        position: relative;
    }
    .project-links {
        position: relative;
        z-index: 10;
    }
    .project-links a.link-primary {
        position: relative;
        z-index: 10;
        display: inline-block;
        pointer-events: auto !important;
        cursor: pointer !important;
    }
    .project-content {
        padding: 28px 28px 32px !important;
    }
    .project-description {
        font-size: 0.95rem !important;
        line-height: 1.7 !important;
        margin-bottom: 16px !important;
        color: var(--muted);
    }
</style>

<section class="section" style="text-align: center; padding-top: 80px;">
    <div style="max-width: 800px; margin: 0 auto;">
        <span class="label">My Works</span>
        <h1 style="font-family: var(--font-display); font-size: clamp(2.6rem, 4vw, 4rem); font-weight: 300; line-height: 1.1; margin-bottom: 24px;">
            Projects &amp; <em style="font-style: italic;">accomplishments</em>
        </h1>
        <p style="color: var(--muted); font-size: 1rem; line-height: 1.7; max-width: 700px; margin: 0 auto;">
            A selection of recent projects showcasing my expertise in web design, development, and user experience.
        </p>
    </div>
</section>

<section class="section">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div class="projects-grid">

            <!-- Project 1 -->
            <div class="project-card">
                <div class="project-image"><img src="{{ asset('img/project1.jpeg') }}" alt="Ruang Hijau Jakarta Pusat Website" /></div>
                <div class="project-content">
                    <h3>Central Jakarta Green Space Website</h3>
                    <p class="project-description">
                        A website design for Ruang Hijau Jakarta Pusat, a green open space management platform serving the Central Jakarta region. 
                        This project focuses on creating an intuitive platform for residents to find and learn about green open spaces, 
                        promoting environmental awareness and sustainable urban living through clean, nature-inspired design.
                    </p>
                    <div class="project-tags">
                        <span class="tag">Figma</span>
                        <span class="tag">UI/UX</span>
                        <span class="tag">Web Design</span>
                    </div>
                    <div class="project-links">
                        <a href="https://www.figma.com/proto/UBfmWfU67yaq0pvGYTTk7O/Untitled?node-id=535-2617&t=jb6fnSUzLwSzkT64-1" target="_blank" rel="noopener noreferrer" class="link-primary">View Project ↗</a>
                    </div>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="project-card">
                <div class="project-image"><img src="{{ asset('img/project2.jpeg') }}" alt="Masak Yuk Nusantara Recipe App" /></div>
                <div class="project-content">
                    <h3>Masak Yuk — Nusantara Recipe App</h3>
                    <p class="project-description">
                        A mobile application design dedicated to Indonesian traditional cuisine, helping users explore and cook authentic Nusantara recipes. 
                        Masak Yuk features step-by-step cooking guides, regional recipe collections, and personalized saved favorites, 
                        all wrapped in a warm, spice-inspired color palette that celebrates Indonesia's rich culinary heritage.
                    </p>
                    <div class="project-tags">
                        <span class="tag">Figma</span>
                        <span class="tag">Mobile Design</span>
                        <span class="tag">UX</span>
                    </div>
                    <div class="project-links">
                        <a href="https://www.figma.com/proto/X5bxBAg4172GDQJWBqzYC1/Untitled?node-id=40-106&t=EfRUVxcEWUqSRN1j-1" target="_blank" rel="noopener noreferrer" class="link-primary">View Project ↗</a>
                    </div>
                </div>
            </div>

            <!-- Project 3 -->
            <div class="project-card">
                <div class="project-image"><img src="{{ asset('img/project3.jpeg') }}" alt="Smart Trash Bin IoT Mobile App" /></div>
                <div class="project-content">
                    <h3>Smart Trash Bin — IoT Mobile App</h3>
                    <p class="project-description">
                        A mobile application interface for an IoT-based smart trash bin system, enabling real-time waste monitoring and management. 
                        This app connects to IoT-enabled trash bins to provide fill level tracking, location mapping, and waste sorting education, 
                        helping waste management teams optimize collection routes and promoting better recycling habits in communities.
                    </p>
                    <div class="project-tags">
                        <span class="tag">Figma</span>
                        <span class="tag">IoT</span>
                        <span class="tag">Mobile Design</span>
                    </div>
                    <div class="project-links">
                        <a href="https://www.figma.com/proto/F4osj4BLs8y9rRF634DTOk/Untitled?node-id=50-162&t=6MJDixLL1hSMI4KN-1" target="_blank" rel="noopener noreferrer" class="link-primary">View Project ↗</a>
                    </div>
                </div>
            </div>

            <!-- Project 4 -->
            <div class="project-card">
                <div class="project-image"><img src="{{ asset('img/project4.jpeg') }}" alt="Export Decision Support System" /></div>
                <div class="project-content">
                    <h3>Export Decision Support System</h3>
                    <p class="project-description">
                        A web-based decision support system designed to assist businesses in making informed export-related decisions. 
                        The platform features interactive data visualization, market analysis tools, risk assessment modules, and smart recommendations, 
                        all presented through a clean, professional dashboard that makes complex export data easy to understand and act upon.
                    </p>
                    <div class="project-tags">
                        <span class="tag">Figma</span>
                        <span class="tag">Web Design</span>
                        <span class="tag">DSS</span>
                    </div>
                    <div class="project-links">
                        <a href="https://www.figma.com/proto/za7CBx8tQ0YHJyWo94UX8q/Untitled?node-id=17-51&t=4NTbBACP6PD1mwBa-1" target="_blank" rel="noopener noreferrer" class="link-primary">View Project ↗</a>
                    </div>
                </div>
            </div>

            <!-- Project 5 -->
            <div class="project-card">
                <div class="project-image"><img src="{{ asset('img/project5.jpeg') }}" alt="Stradivarius Mobile App Maintenance" /></div>
                <div class="project-content">
                    <h3>Stradivarius — Mobile App (Maintenance)</h3>
                    <p class="project-description">
                        A redesign and maintenance project for the Stradivarius mobile shopping application, focusing on improved usability and visual consistency. 
                        Key improvements include streamlined order tracking, detailed product care guides, easy warranty access, and integrated customer support, 
                        all designed to enhance the post-purchase experience and build long-term customer loyalty.
                    </p>
                    <div class="project-tags">
                        <span class="tag">Figma</span>
                        <span class="tag">Mobile Design</span>
                        <span class="tag">Shopping</span>
                    </div>
                    <div class="project-links">
                        <a href="https://www.figma.com/proto/qQSuni5lQN4E6kPlAS1kWF/Untitled?node-id=1-3&t=4NTbBACP6PD1mwBa-1" target="_blank" rel="noopener noreferrer" class="link-primary">View Project ↗</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection