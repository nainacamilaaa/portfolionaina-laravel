@extends('layouts.app')

@section('title', 'Naina Camila — Skills')

@section('content')
<!-- Hero Section Skills -->
<section class="section hero-skills">
    <div style="max-width: 800px; margin: 0 auto; text-align: center;">
        <span class="label">My Expertise</span>
        <h1>Skills &amp; <em>capabilities</em></h1>
        <p>A comprehensive overview of my technical expertise, design proficiency, and professional tools across web development and UX design.</p>
    </div>
</section>

<!-- Konten Skills -->
<section class="section">
    <div style="max-width: 1200px; margin: 0 auto;">
        
        <!-- Design & UX Tools Cards -->
        <div class="skill-category">
            <div class="skill-header">
                <h2>Design &amp; <em>User Experience Tools</em></h2>
                <span class="skill-badge">2+ years experience</span>
            </div>
            
            <div class="skills-showcase">
                <div class="skill-card-modern">
                    <div class="skill-icon">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/figma/figma-original.svg" alt="Figma">
                    </div>
                    <h3>Figma</h3>
                    <span class="skill-level">Expert (92%)</span>
                    <p class="skill-desc">Prototyping, auto-layout, components, variants, and collaborative design workflows for seamless team collaboration.</p>
                    <div class="skill-tools">
                        <span class="tool-tag">Auto Layout</span>
                        <span class="tool-tag">Components</span>
                        <span class="tool-tag">Variants</span>
                        <span class="tool-tag">Dev Mode</span>
                        <span class="tool-tag">Plugins</span>
                    </div>
                </div>

                <div class="skill-card-modern">
                    <div class="skill-icon">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/photoshop/photoshop-plain.svg" alt="Adobe Photoshop">
                    </div>
                    <h3>Adobe Photoshop</h3>
                    <span class="skill-level">Advanced (85%)</span>
                    <p class="skill-desc">Photo editing, digital painting, image manipulation, and creating visual assets for web and print.</p>
                    <div class="skill-tools">
                        <span class="tool-tag">Layer Management</span>
                        <span class="tool-tag">Color Correction</span>
                        <span class="tool-tag">Masking</span>
                        <span class="tool-tag">Retouching</span>
                    </div>
                </div>

                <div class="skill-card-modern">
                    <div class="skill-icon">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/illustrator/illustrator-plain.svg" alt="Adobe Illustrator">
                    </div>
                    <h3>Adobe Illustrator</h3>
                    <span class="skill-level">Advanced (82%)</span>
                    <p class="skill-desc">Vector graphics, logo design, icon creation, and scalable illustrations for branding and interfaces.</p>
                    <div class="skill-tools">
                        <span class="tool-tag">Vector Art</span>
                        <span class="tool-tag">Typography</span>
                        <span class="tool-tag">Brand Identity</span>
                        <span class="tool-tag">Icon Design</span>
                    </div>
                </div>

                <div class="skill-card-modern">
                    <div class="skill-icon">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/xd/xd-plain.svg" alt="Adobe XD">
                    </div>
                    <h3>Adobe XD</h3>
                    <span class="skill-level">Advanced (85%)</span>
                    <p class="skill-desc">Wireframing, interactive prototyping, user flows, and design system management.</p>
                    <div class="skill-tools">
                        <span class="tool-tag">Interactive Prototypes</span>
                        <span class="tool-tag">Voice Prototyping</span>
                        <span class="tool-tag">Repeat Grid</span>
                        <span class="tool-tag">Co-editing</span>
                    </div>
                </div>

                <div class="skill-card-modern">
                    <div class="skill-icon">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/canva/canva-original.svg" alt="Canva">
                    </div>
                    <h3>Canva</h3>
                    <span class="skill-level">Expert (92%)</span>
                    <p class="skill-desc">Quick design creation, social media graphics, presentations, and marketing materials.</p>
                    <div class="skill-tools">
                        <span class="tool-tag">Templates</span>
                        <span class="tool-tag">Brand Kit</span>
                        <span class="tool-tag">Magic Design</span>
                        <span class="tool-tag">Animation</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Frontend Development Cards -->
        <div class="skill-category">
            <div class="skill-header">
                <h2>Frontend <em>Development</em></h2>
                <span class="skill-badge">1.5+ years experience</span>
            </div>
            
            <div class="skills-showcase">
                <div class="skill-card-modern">
                    <div class="skill-icon">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg" alt="React">
                    </div>
                    <h3>React.js</h3>
                    <span class="skill-level">Advanced (80%)</span>
                    <p class="skill-desc">Building dynamic, component-based applications with hooks, context API, and modern React patterns.</p>
                    <div class="skill-tools">
                        <span class="tool-tag">Hooks</span>
                        <span class="tool-tag">Redux</span>
                        <span class="tool-tag">React Router</span>
                        <span class="tool-tag">Next.js</span>
                    </div>
                </div>

                <div class="skill-card-modern">
                    <div class="skill-icon">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" alt="JavaScript">
                    </div>
                    <h3>JavaScript (ES6+)</h3>
                    <span class="skill-level">Advanced (85%)</span>
                    <p class="skill-desc">Modern JavaScript features, asynchronous programming, DOM manipulation, and framework integration.</p>
                    <div class="skill-tools">
                        <span class="tool-tag">ES6+</span>
                        <span class="tool-tag">Async/Await</span>
                        <span class="tool-tag">Fetch API</span>
                        <span class="tool-tag">TypeScript</span>
                    </div>
                </div>

                <div class="skill-card-modern">
                    <div class="skill-icon">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/typescript/typescript-original.svg" alt="TypeScript">
                    </div>
                    <h3>TypeScript</h3>
                    <span class="skill-level">Intermediate (75%)</span>
                    <p class="skill-desc">Static typing, interfaces, generics, and improved code maintainability for large-scale applications.</p>
                    <div class="skill-tools">
                        <span class="tool-tag">Interfaces</span>
                        <span class="tool-tag">Generics</span>
                        <span class="tool-tag">Union Types</span>
                        <span class="tool-tag">Utility Types</span>
                    </div>
                </div>

                <div class="skill-card-modern">
                    <div class="skill-icon">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg" alt="Tailwind CSS">
                    </div>
                    <h3>Tailwind CSS</h3>
                    <span class="skill-level">Expert (90%)</span>
                    <p class="skill-desc">Utility-first CSS framework for rapid UI development with custom configurations and responsive design.</p>
                    <div class="skill-tools">
                        <span class="tool-tag">Responsive</span>
                        <span class="tool-tag">Custom Config</span>
                        <span class="tool-tag">Plugins</span>
                        <span class="tool-tag">Dark Mode</span>
                    </div>
                </div>

                <div class="skill-card-modern">
                    <div class="skill-icon">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vuejs/vuejs-original.svg" alt="Vue.js">
                    </div>
                    <h3>Vue.js</h3>
                    <span class="skill-level">Intermediate (70%)</span>
                    <p class="skill-desc">Progressive framework for building user interfaces with reactive components and Vue ecosystem.</p>
                    <div class="skill-tools">
                        <span class="tool-tag">Vue Router</span>
                        <span class="tool-tag">Vuex/Pinia</span>
                        <span class="tool-tag">Composition API</span>
                        <span class="tool-tag">Nuxt.js</span>
                    </div>
                </div>

                <div class="skill-card-modern">
                    <div class="skill-icon">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nextjs/nextjs-original.svg" alt="Next.js">
                    </div>
                    <h3>Next.js</h3>
                    <span class="skill-level">Intermediate (70%)</span>
                    <p class="skill-desc">React framework for production with server-side rendering, static site generation, and API routes.</p>
                    <div class="skill-tools">
                        <span class="tool-tag">SSR</span>
                        <span class="tool-tag">SSG</span>
                        <span class="tool-tag">API Routes</span>
                        <span class="tool-tag">Image Optimization</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tools & Technologies -->
        <div class="skill-category">
            <div class="skill-header">
                <h2>Tools &amp; <em>Technologies</em></h2>
                <span class="skill-badge">Daily drivers</span>
            </div>
            
            <div class="tool-stack">
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/figma/figma-original.svg" alt="Figma"></div><div class="tool-name">Figma</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg" alt="Git"></div><div class="tool-name">Git</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/github/github-original.svg" alt="GitHub"></div><div class="tool-name">GitHub</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vscode/vscode-original.svg" alt="VS Code"></div><div class="tool-name">VS Code</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg" alt="React"></div><div class="tool-name">React</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg" alt="Tailwind"></div><div class="tool-name">Tailwind</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/photoshop/photoshop-plain.svg" alt="Photoshop"></div><div class="tool-name">Photoshop</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/illustrator/illustrator-plain.svg" alt="Illustrator"></div><div class="tool-name">Illustrator</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/xd/xd-plain.svg" alt="Adobe XD"></div><div class="tool-name">Adobe XD</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg" alt="Node.js"></div><div class="tool-name">Node.js</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg" alt="Python"></div><div class="tool-name">Python</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/canva/canva-original.svg" alt="Canva"></div><div class="tool-name">Canva</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mongodb/mongodb-original.svg" alt="MongoDB"></div><div class="tool-name">MongoDB</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" alt="MySQL"></div><div class="tool-name">MySQL</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/googlecloud/googlecloud-original.svg" alt="Google Cloud Console"></div><div class="tool-name">GCP Console</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/jira/jira-original.svg" alt="Jira"></div><div class="tool-name">Jira</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/notion/notion-original.svg" alt="Notion"></div><div class="tool-name">Notion</div></div>
                <div class="tool-item"><div class="tool-icon"><img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/claude.svg" alt="Claude"></div><div class="tool-name">Claude</div></div>
            </div>
        </div>
    </div>
</section>

<!-- Certifications Table -->
<section class="section certifications-section">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div class="skill-header">
            <h2>Certifications &amp; <em>Achievements</em></h2>
            <span class="skill-badge">Recognition</span>
        </div>

        <table class="certifications-table">
            <thead>
                <tr>
                    <th>Certification</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td data-label="Certification">Scientific Writing Competition – IT FEST 5.0</td>
                    <td data-label="Description">Participated in a scientific writing competition focused on innovation and technology-based research.</td>
                </tr>
                <tr>
                    <td data-label="Certification">Volunteer Crew & Interviewer – The Sounds Project Vol. 7</td>
                    <td data-label="Description">Contributed as a volunteer and interviewer, engaging with participants and supporting event operations.</td>
                </tr>
                <tr>
                    <td data-label="Certification">Community Service – Bank Sampah Melati</td>
                    <td data-label="Description">Involved in a household waste management project to promote environmental awareness and sustainability.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
@endsection