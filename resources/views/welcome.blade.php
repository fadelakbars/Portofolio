<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Portfolio') }} - Professional IT Services</title>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --vscode-bg: #1e1e1e;
            --vscode-sidebar: #252526;
            --vscode-activitybar: #333333;
            --vscode-statusbar: #007acc;
            --vscode-editor: #1e1e1e;
            --vscode-text: #d4d4d4;
            --vscode-text-secondary: #858585;
            --vscode-border: #454545;
            --vscode-hover: #2a2d2e;
            --vscode-accent: #007acc;
            --vscode-green: #4ec9b0;
            --vscode-yellow: #dcdcaa;
            --vscode-orange: #ce9178;
            --vscode-purple: #c586c0;
            --vscode-blue: #569cd6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--vscode-bg);
            color: var(--vscode-text);
            overflow-x: hidden;
        }

        code, pre {
            font-family: 'Fira Code', 'Courier New', monospace;
        }

        /* Activity Bar (Left Sidebar) */
        .activity-bar {
            position: fixed;
            left: 0;
            top: 0;
            width: 48px;
            height: 100vh;
            background: var(--vscode-activitybar);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 10px 0;
            z-index: 1000;
            border-right: 1px solid var(--vscode-border);
        }

        .activity-item {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            color: var(--vscode-text-secondary);
            transition: color 0.2s;
        }

        .activity-item:hover, .activity-item.active {
            color: var(--vscode-text);
        }

        .activity-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--vscode-accent);
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 48px;
            top: 0;
            width: 250px;
            height: calc(100vh - 22px);
            background: var(--vscode-sidebar);
            padding: 20px 0;
            overflow-y: auto;
            border-right: 1px solid var(--vscode-border);
            z-index: 999;
        }

        .sidebar-header {
            padding: 0 15px 10px;
            font-size: 11px;
            text-transform: uppercase;
            color: var(--vscode-text-secondary);
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .sidebar-item {
            padding: 5px 15px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
            color: var(--vscode-text);
            text-decoration: none;
            font-size: 13px;
        }

        .sidebar-item:hover {
            background: var(--vscode-hover);
        }

        .sidebar-item.active {
            background: var(--vscode-hover);
        }

        .file-icon {
            width: 16px;
            height: 16px;
        }

        /* Main Editor Area */
        .main-content {
            margin-left: 298px;
            margin-top: 0;
            margin-bottom: 22px;
            min-height: calc(100vh - 22px);
        }

        /* Tab Bar */
        .tab-bar {
            background: var(--vscode-editor);
            border-bottom: 1px solid var(--vscode-border);
            display: flex;
            height: 35px;
        }

        .tab {
            padding: 0 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--vscode-sidebar);
            border-right: 1px solid var(--vscode-border);
            cursor: pointer;
            font-size: 13px;
            color: var(--vscode-text-secondary);
        }

        .tab.active {
            background: var(--vscode-editor);
            color: var(--vscode-text);
        }

        /* Editor Content */
        .editor-content {
            padding: 40px 60px;
            max-width: 1400px;
        }

        /* Hero Section */
        .hero {
            padding: 60px 0;
            border-bottom: 1px solid var(--vscode-border);
            margin-bottom: 60px;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero .code-line {
            font-family: 'Fira Code', monospace;
            font-size: 16px;
            margin: 8px 0;
        }

        .keyword { color: var(--vscode-purple); }
        .function { color: var(--vscode-yellow); }
        .string { color: var(--vscode-orange); }
        .type { color: var(--vscode-green); }
        .variable { color: var(--vscode-blue); }
        .comment { color: var(--vscode-text-secondary); font-style: italic; }

        /* Services Section */
        .section {
            margin-bottom: 80px;
        }

        .section-title {
            font-size: 28px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title::before {
            content: '▼';
            font-size: 12px;
            color: var(--vscode-text-secondary);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }

        .service-card {
            background: var(--vscode-sidebar);
            border: 1px solid var(--vscode-border);
            padding: 30px;
            border-radius: 4px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .service-card:hover {
            border-color: var(--vscode-accent);
            box-shadow: 0 4px 20px rgba(0, 122, 204, 0.1);
            transform: translateY(-2px);
        }

        .service-icon {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .service-card h3 {
            font-size: 20px;
            margin-bottom: 12px;
            color: var(--vscode-yellow);
        }

        .service-card p {
            color: var(--vscode-text-secondary);
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .tech-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 15px;
        }

        .tech-badge {
            background: var(--vscode-activitybar);
            padding: 4px 10px;
            border-radius: 3px;
            font-size: 11px;
            font-family: 'Fira Code', monospace;
            color: var(--vscode-blue);
            border: 1px solid var(--vscode-border);
        }

        /* Code Block */
        .code-block {
            background: var(--vscode-activitybar);
            border: 1px solid var(--vscode-border);
            border-radius: 4px;
            padding: 20px;
            margin: 20px 0;
            overflow-x: auto;
        }

        .code-block pre {
            font-family: 'Fira Code', monospace;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Contact Section */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .contact-item {
            background: var(--vscode-sidebar);
            padding: 20px;
            border-radius: 4px;
            border: 1px solid var(--vscode-border);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s;
        }

        .contact-item:hover {
            border-color: var(--vscode-accent);
            transform: translateX(5px);
        }

        .contact-icon {
            font-size: 24px;
            color: var(--vscode-accent);
        }

        /* Status Bar */
        .status-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 22px;
            background: var(--vscode-statusbar);
            display: flex;
            align-items: center;
            padding: 0 10px;
            font-size: 12px;
            z-index: 1001;
            color: white;
        }

        .status-item {
            margin-right: 20px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Breadcrumb */
        .breadcrumb {
            background: var(--vscode-editor);
            padding: 8px 15px;
            font-size: 12px;
            border-bottom: 1px solid var(--vscode-border);
            font-family: 'Fira Code', monospace;
            color: var(--vscode-text-secondary);
        }

        /* Line Numbers */
        .line-number {
            color: var(--vscode-text-secondary);
            margin-right: 20px;
            user-select: none;
            font-family: 'Fira Code', monospace;
            font-size: 13px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .activity-bar {
                width: 100%;
                height: 50px;
                flex-direction: row;
                bottom: 22px;
                top: auto;
                border-top: 1px solid var(--vscode-border);
                border-right: none;
            }

            .sidebar {
                left: 0;
                top: 0;
                width: 100%;
                height: auto;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s;
            }

            .sidebar.open {
                max-height: 50vh;
            }

            .main-content {
                margin-left: 0;
                margin-bottom: 72px;
            }

            .editor-content {
                padding: 20px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .service-card {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .service-card:nth-child(1) { animation-delay: 0.1s; }
        .service-card:nth-child(2) { animation-delay: 0.2s; }
        .service-card:nth-child(3) { animation-delay: 0.3s; }
    </style>
</head>
<body>
    <!-- Activity Bar -->
    <div class="activity-bar">
        <div class="activity-item active" title="Explorer">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                <path d="M9.5 3h-6C2.673 3 2 3.673 2 4.5v15c0 .827.673 1.5 1.5 1.5h13c.827 0 1.5-.673 1.5-1.5V11h-2v8H4V5h5V3h.5z"/>
                <path d="M14.5 3L13 4.5 15.793 7.293 11 7.293 11 9.293 15.793 9.293 13 12.086 14.5 13.5 19 9z"/>
            </svg>
        </div>
        <div class="activity-item" title="Search">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
            </svg>
        </div>
        <div class="activity-item" title="Extensions">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                <path d="M10.5 4.5c.28 0 .5.22.5.5v2h6v6h2c.28 0 .5.22.5.5s-.22.5-.5.5h-2v6h-2.12c-.68-1.75-2.39-3-4.38-3s-3.7 1.25-4.38 3H4v-2.12c1.75-.68 3-2.39 3-4.38 0-1.99-1.25-3.7-3-4.38V4h2.12c.68 1.75 2.39 3 4.38 3 1.99 0 3.7-1.25 4.38-3H17v2h-6V5c0-.28.22-.5.5-.5z"/>
            </svg>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">Explorer</div>
        <a href="#home" class="sidebar-item active">
            <span class="file-icon">📄</span>
            <span>home.php</span>
        </a>
        <a href="#services" class="sidebar-item">
            <span class="file-icon">⚙️</span>
            <span>services.php</span>
        </a>
        <a href="#skills" class="sidebar-item">
            <span class="file-icon">💻</span>
            <span>skills.php</span>
        </a>
        <a href="#contact" class="sidebar-item">
            <span class="file-icon">📧</span>
            <span>contact.php</span>
        </a>
        <div style="margin-top: 30px;"></div>
        <div class="sidebar-header">Technologies</div>
        <div class="sidebar-item">
            <span class="file-icon">🔴</span>
            <span>Laravel</span>
        </div>
        <div class="sidebar-item">
            <span class="file-icon">🔵</span>
            <span>Go</span>
        </div>
        <div class="sidebar-item">
            <span class="file-icon">🟢</span>
            <span>NestJS</span>
        </div>
        <div class="sidebar-item">
            <span class="file-icon">🟡</span>
            <span>JavaScript</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Tab Bar -->
        <div class="tab-bar">
            <div class="tab active">
                <span class="file-icon">📄</span>
                <span>portfolio.blade.php</span>
            </div>
        </div>

        <!-- Breadcrumb -->
        <div class="breadcrumb">
            workspace > resources > views > portfolio.blade.php
        </div>

        <!-- Editor Content -->
        <div class="editor-content">
            <!-- Hero Section -->
            <section id="home" class="hero">
                <div class="code-line"><span class="comment">// Welcome to my portfolio</span></div>
                <div class="code-line"><span class="keyword">class</span> <span class="type">Developer</span> {</div>
                <div class="code-line" style="margin-left: 20px;">
                    <span class="keyword">public</span> <span class="variable">$name</span> = <span class="string">"Fadhel Akbar (Fadel)"</span>;
                </div>
                <div class="code-line" style="margin-left: 20px;">
                    <span class="keyword">public</span> <span class="variable">$role</span> = <span class="string">"Full Stack Developer & IT Teacher"</span>;
                </div>
                <div class="code-line">}</div>
                <div style="margin-top: 30px;">
                    <h1>Transforming Ideas into <span style="color: var(--vscode-accent);">Digital Solutions</span></h1>
                    <p style="font-size: 18px; color: var(--vscode-text-secondary); margin-top: 15px; line-height: 1.6;">
                        Profesional IT dengan pengalaman dalam web development, server administration, dan IT education.
                        Membantu bisnis dan individu mencapai tujuan teknologi anda.
                    </p>
                </div>
            </section>

            <!-- Services Section -->
            <section id="services" class="section">
                <h2 class="section-title">Services & Expertise</h2>
                <div class="services-grid">
                    <!-- Web Development -->
                    <div class="service-card">
                        <div class="service-icon">🚀</div>
                        <h3>Web Development</h3>
                        <p>Membangun aplikasi web modern, scalable, dan performa tinggi menggunakan teknologi terkini.</p>
                        <div class="code-block">
                            <pre><span class="comment">// Tech Stack</span>
<span class="keyword">const</span> <span class="variable">stack</span> = {
  <span class="variable">backend</span>: [<span class="string">'Laravel'</span>, <span class="string">'Go'</span>, <span class="string">'NestJS'</span>],
  <span class="variable">frontend</span>: [<span class="string">'Vue.js'</span>, <span class="string">'React'</span>],
  <span class="variable">database</span>: [<span class="string">'MySQL'</span>, <span class="string">'PostgreSQL'</span>]
};</pre>
                        </div>
                        <div class="tech-stack">
                            <span class="tech-badge">Laravel</span>
                            <span class="tech-badge">Go</span>
                            <span class="tech-badge">NestJS</span>
                            <span class="tech-badge">REST API</span>
                            <span class="tech-badge">GraphQL</span>
                        </div>
                    </div>

                    <!-- Server Administration -->
                    <div class="service-card">
                        <div class="service-icon">🔧</div>
                        <h3>Server Administration</h3>
                        <p>Manajemen server, deployment automation, monitoring, dan optimization untuk performa maksimal.</p>
                        <div class="code-block">
                            <pre><span class="comment"># Server Management</span>
<span class="keyword">server</span>:
  - <span class="variable">Linux</span> (Ubuntu, CentOS)
  - <span class="variable">Web Servers</span> (Nginx, Apache)
  - <span class="variable">CI/CD</span> (GitHub Actions, GitLab CI)
  - <span class="variable">Containers</span> (Docker, Docker Compose)</pre>
                        </div>
                        <div class="tech-stack">
                            <span class="tech-badge">Linux</span>
                            <span class="tech-badge">Docker</span>
                            <span class="tech-badge">Nginx</span>
                            <span class="tech-badge">CI/CD</span>
                            <span class="tech-badge">AWS/GCP</span>
                        </div>
                    </div>

                    <!-- IT Tutor -->
                    <div class="service-card">
                        <div class="service-icon">📚</div>
                        <h3>IT Tutor & Mentoring</h3>
                        <p>Pembelajaran programming dan networking dengan pendekatan praktis dan project-based learning.</p>
                        <div class="code-block">
                            <pre><span class="comment">// Learning Path</span>
<span class="keyword">const</span> <span class="variable">topics</span> = {
  <span class="variable">programming</span>: [
    <span class="string">'PHP/Laravel'</span>,
    <span class="string">'JavaScript/Node.js'</span>,
    <span class="string">'Go Programming'</span>
  ],
  <span class="variable">networking</span>: [
    <span class="string">'Network Fundamentals'</span>,
    <span class="string">'Server Configuration'</span>,
    <span class="string">'NAS/Cloud Storage'</span>
  ]
};</pre>
                        </div>
                        <div class="tech-stack">
                            <span class="tech-badge">Programming</span>
                            <span class="tech-badge">Networking</span>
                            <span class="tech-badge">Database</span>
                            <span class="tech-badge">DevOps</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Skills Section -->
            <section id="skills" class="section">
                <h2 class="section-title">Technical Skills</h2>
                <div class="code-block">
                    <pre><span class="line-number">1</span>  <span class="keyword">interface</span> <span class="type">TechStack</span> {
<span class="line-number">2</span>    <span class="variable">languages</span>: <span class="string">'PHP'</span> | <span class="string">'Go'</span> | <span class="string">'TypeScript'</span> | <span class="string">'JavaScript'</span> | <span class="string">'Python'</span>;
<span class="line-number">3</span>    <span class="variable">frameworks</span>: {
<span class="line-number">4</span>      <span class="variable">backend</span>: [<span class="string">'Laravel'</span>, <span class="string">'NestJS'</span>, <span class="string">'Gin'</span>, <span class="string">'Fiber'</span>],
<span class="line-number">5</span>      <span class="variable">frontend</span>: [<span class="string">'Vue.js'</span>, <span class="string">'React'</span>, <span class="string">'Alpine.js'</span>]
<span class="line-number">6</span>    };
<span class="line-number">7</span>    <span class="variable">databases</span>: [<span class="string">'MySQL'</span>, <span class="string">'PostgreSQL'</span>, <span class="string">'MongoDB'</span>, <span class="string">'Redis'</span>];
<span class="line-number">8</span>    <span class="variable">devops</span>: [<span class="string">'Docker'</span>, <span class="string">'Git'</span>, <span class="string">'Linux'</span>, <span class="string">'Nginx'</span>, <span class="string">'CI/CD'</span>];
<span class="line-number">9</span>    <span class="variable">tools</span>: [<span class="string">'VS Code'</span>, <span class="string">'Postman'</span>, <span class="string">'Vim'</span>, <span class="string">'Terminal'</span>];
<span class="line-number">10</span>  }</pre>
                </div>
            </section>

            <!-- Contact Section -->
            <section id="contact" class="section">
                <h2 class="section-title">Get In Touch</h2>
                <div class="code-block" style="margin-bottom: 30px;">
                    <pre><span class="comment">// Let's work together!</span>
<span class="keyword">function</span> <span class="function">getInTouch</span>() {
  <span class="keyword">return</span> {
    <span class="variable">email</span>: <span class="string">"fadhelakbarsallang@gmail.com"</span>,
    <span class="variable">phone</span>: <span class="string">"+6282334227110"</span>,
    <span class="variable">location</span>: <span class="string">"Makassar, Indonesia"</span>,
    <span class="variable">availability</span>: <span class="string">"Open for projects and teaching"</span>
  };
}</pre>
                </div>

                <div class="contact-grid">
                    <div class="contact-item">
                        <div class="contact-icon">📧</div>
                        <div>
                            <div style="font-weight: 600; margin-bottom: 4px;">Email</div>
                            <div style="color: var(--vscode-text-secondary); font-size: 14px;">fadhelakbarsallang@gmail.com</div>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">📱</div>
                        <div>
                            <div style="font-weight: 600; margin-bottom: 4px;">Phone</div>
                            <div style="color: var(--vscode-text-secondary); font-size: 14px;">+6282334227110</div>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">💼</div>
                        <div>
                            <div style="font-weight: 600; margin-bottom: 4px;">LinkedIn</div>
                            <div style="color: var(--vscode-text-secondary); font-size: 14px;">linkedin.com/in/yourprofile</div>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">🐙</div>
                        <div>
                            <div style="font-weight: 600; margin-bottom: 4px;">GitHub</div>
                            <div style="color: var(--vscode-text-secondary); font-size: 14px;">github.com/fadelakbars</div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Status Bar -->
    <div class="status-bar">
        <div class="status-item">
            <span>⚡</span>
            <span>Laravel 10.x</span>
        </div>
        <div class="status-item">
            <span>📦</span>
            <span>Blade Template</span>
        </div>
        <div class="status-item">
            <span>✓</span>
            <span>Ready to Deploy</span>
        </div>
        <div style="margin-left: auto;"></div>
        <div class="status-item">
            <span>UTF-8</span>
        </div>
        <div class="status-item">
            <span>Ln 1, Col 1</span>
        </div>
    </div>

    <script>
        // Smooth scrolling untuk navigasi
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Toggle sidebar pada mobile
        document.querySelector('.activity-item').addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('open');
        });
    </script>
</body>
</html>