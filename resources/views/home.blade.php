@extends('layouts.app')

@section('title', 'Home | Portofolio Eka')

@section('content')

    <!-- Navbar -->
    <nav class="navbar">
        <a href="#home" class="logo">Portofolio EKA<span>.</span></a>

        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">

        <div class="hero-content">

            <span class="hero-label">HELLO, WORLD! I'M</span>

            <h1>Eka Dwira<span>.</span></h1>

            <h2>Web Developer</h2>

            <p>
                Saya tertarik mengembangkan aplikasi web yang
                modern, terstruktur, dan optimal. Saat ini saya
                terus mempelajari Laravel, PHP, MySQL, serta
                mengeksplorasi teknologi AI dan IoT.
            </p>

            <div class="hero-buttons">
                <a href="#projects" class="btn-primary">Lihat Project</a>
                <a href="#contact" class="btn-outline">Hubungi Saya</a>
                <a class="btn-outline" title="CV segera tersedia">Download CV</a>
            </div>

        </div>

        <!-- Coding Illustration -->
        <div class="hero-visual">

            <div class="orbit orbit-one"></div>
            <div class="orbit orbit-two"></div>

            <div class="code-card">
                <div class="code-header">
                    <span></span>
                    <span></span>
                    <span></span>
                    <small>eka.dev</small>
                </div>

                <div class="code-content">
                    <p><span class="code-purple">const</span> developer = {</p>
                    <p>&nbsp;&nbsp;name: <span class="code-green">'Putu Eka Dwira Heryawan'</span>,</p>
                    <p>&nbsp;&nbsp;role: <span class="code-green">'Web Developer'</span>,</p>
                    <p>&nbsp;&nbsp;skills: [</p>
                    <p>&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-orange">'PHP'</span>,</p>
                    <p>&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-orange">'Laravel'</span>,</p>
                    <p>&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-orange">'MySQL'</span></p>
                    <p>&nbsp;&nbsp;]</p>
                    <p>};</p>
                </div>
            </div>

            <div class="floating-tech tech-html">HTML5</div>
            <div class="floating-tech tech-css">CSS3</div>
            <div class="floating-tech tech-laravel">Laravel</div>

        </div>

    </section>

    <!-- About Section -->
    <section class="about" id="about">

        <div class="section-heading">
            <span class="hero-label">ABOUT ME</span>
            <h2>Tentang Saya</h2>
        </div>

        <div class="about-grid">

            <div class="about-text">
                <p>
                    Halo, saya <strong>Putu Eka Dwira Heryawan</strong>,
                    seorang web developer yang tertarik membangun
                    aplikasi web yang modern, terstruktur, dan optimal.
                </p>
                <p>
                    Saat ini saya terus mempelajari Laravel, PHP, dan
                    MySQL, serta mengeksplorasi teknologi AI dan IoT.
                </p>

                <ul class="skill-list">
                    <li>HTML5</li>
                    <li>CSS3</li>
                    <li>PHP</li>
                    <li>Laravel</li>
                    <li>MySQL</li>
                </ul>
            </div>

            <div class="about-cards">
                <article class="about-card">
                    <span class="about-icon">&lt;/&gt;</span>
                    <div>
                        <h3>Web Development</h3>
                        <p>Membuat aplikasi web yang rapi dan terstruktur.</p>
                    </div>
                </article>

                <article class="about-card">
                    <span class="about-icon">DB</span>
                    <div>
                        <h3>Backend &amp; Database</h3>
                        <p>Mendalami PHP, Laravel, dan MySQL.</p>
                    </div>
                </article>

                <article class="about-card">
                    <span class="about-icon">AI</span>
                    <div>
                        <h3>AI &amp; IoT</h3>
                        <p>Mengeksplorasi teknologi AI dan Internet of Things.</p>
                    </div>
                </article>
            </div>

        </div>

        <!-- Pengalaman -->
        <div class="experience">

            <h3 class="experience-title">Pengalaman</h3>

            <div class="experience-grid">

                <article class="experience-card">
                    <div class="experience-head">
                        <span class="about-icon">&lt;/&gt;</span>
                        <div>
                            <span class="experience-badge">1 Oktober - 30 Maret · PKL</span>
                            <h4>Programmer di Kumtura Digital Solutions</h4>
                        </div>
                    </div>
                    <ul class="experience-list">
                        <li>Mengerjakan tugas sebagai programmer.</li>
                        <li>Mengelola postingan Instagram agar tampil rapi.</li>
                        <li>Bertemu dengan klien.</li>
                    </ul>
                    <ul class="skill-list">
                        <li>Programming</li>
                        <li>Instagram</li>
                        <li>Komunikasi Klien</li>
                    </ul>
                </article>

                <article class="experience-card">
                    <div class="experience-head">
                        <span class="about-icon">DB</span>
                        <div>
                            <span class="experience-badge">1 April - 1 Mei · Industri</span>
                            <h4>Tim Database di Sevanam Enterprise</h4>
                        </div>
                    </div>
                    <ul class="experience-list">
                        <li>Menjadi bagian yang menangani database.</li>
                        <li>Membantu pembuatan website.</li>
                        <li>Membantu desain website.</li>
                    </ul>
                    <ul class="skill-list">
                        <li>Database</li>
                        <li>Website</li>
                        <li>Web Design</li>
                    </ul>
                </article>

            </div>

        </div>

    </section>

    <!-- Projects Section -->
    <section class="projects" id="projects">

    <div class="section-heading">
        <span class="hero-label">PROJECTS</span>
        <h2>Proyek Saya</h2>
    </div>

    @if (session('success'))
        <p style="color:green;text-align:center;">{{ session('success') }}</p>
    @endif

    <div class="projects-grid">

        @forelse ($projects as $project)
    <article class="project-card">
        <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}">
        <div class="project-content">
            <h3>{{ $project->title }}</h3>
            <a href="{{ route('projects.show', $project) }}" class="btn-outline">Lihat Detail</a>
        </div>
    </article>
@empty
    <p style="text-align:center;grid-column:1/-1;">Belum ada proyek.</p>
@endforelse

    </div>

</section>

    <!-- Contact Section -->
    <section class="contact" id="contact">

        <div class="section-heading">
            <span class="hero-label">CONTACT</span>
            <h2>Hubungi Saya</h2>
            <p class="contact-intro">
                Punya project, pertanyaan, atau sekadar ingin berkenalan?
                Silakan hubungi saya lewat salah satu kontak di bawah ini.
            </p>
        </div>

        <div class="contact-grid">

            <a href="mailto:emailkamu@gmail.com" class="contact-card">
                <span class="about-icon">@</span>
                <div>
                    <h3>Email</h3>
                    <p>emailkamu@gmail.com</p>
                </div>
            </a>

            <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="contact-card">
                <span class="about-icon">WA</span>
                <div>
                    <h3>WhatsApp</h3>
                    <p>+62 812-3456-7890</p>
                </div>
            </a>

            <a href="https://instagram.com/usernamekamu" target="_blank" rel="noopener" class="contact-card">
                <span class="about-icon">IG</span>
                <div>
                    <h3>Instagram</h3>
                    <p>@usernamekamu</p>
                </div>
            </a>

            <a href="https://github.com/usernamekamu" target="_blank" rel="noopener" class="contact-card">
                <span class="about-icon">GH</span>
                <div>
                    <h3>GitHub</h3>
                    <p>github.com/usernamekamu</p>
                </div>
            </a>

        </div>

        <footer class="site-footer">
            <p>&copy; {{ date('Y') }} Putu Eka Dwira Heryawan. All rights reserved.</p>
            @guest
                <!-- link login sengaja tidak ditampilkan -->
            @endguest
            @auth
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="footer-logout">Logout</button>
                </form>
            @endauth
        </footer>

    </section>

    <!-- Animasi muncul saat di-scroll -->
    <script>
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });

            document.querySelectorAll('.section-heading, .about-text, .about-card, .experience-title, .experience-card')
                .forEach((el) => {
                    el.classList.add('reveal');
                    observer.observe(el);
                });
        }
        document.querySelectorAll('.section-heading, .about-text, .about-card, .experience-title, .experience-card, .contact-card')
    </script>

@endsection
</body>
</html>
