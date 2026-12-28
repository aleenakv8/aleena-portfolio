
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Aleena K V | Portfolio - Data Analyst & AI Enthusiast</title>

    <meta name="description" content="Explore Aleena K V's portfolio, featuring skills, projects, education, and experience in Data Analytics, Python, SQL, Excel, Power BI, and AI.">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="icon" type="image/png" href="/optimized/favicon.png?v=4">

</head>

<body>

<!-- NAVIGATION BAR -->
<nav class="main-nav">
    <span class="nav-logo">Aleena K.V.</span>

    <div class="nav-links">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#experience">Experience</a>
        <a href="#skills">Skills</a>
        <a href="#projects">Projects</a>
        <a href="#education">Education</a>
        <a href="#certifications">Certifications</a>
        <a href="#contact">Contact</a>
    </div>
</nav>

<main>

<!-- HOME SECTION -->
<section class="hero" id="home">

    <div class="hero-content">

        <p class="hero-subtitle">WELCOME TO MY PORTFOLIO</p>

        <h1>Hello, I'm Aleena K.V.</h1>

        <p class="hero-role">MIS & Reporting Analyst | Data Analytics Enthusiast</p>

        <p class="hero-description">
            I am a BCA graduate with professional training in Data Science
            and Artificial Intelligence, interested in MIS reporting,
            data analytics, and business intelligence. I enjoy working
            with data to generate meaningful insights and support
            informed business decisions.
        </p>

        <div class="hero-buttons">

            <a href="#projects" class="projects-btn">
                View My Projects
            </a>

            <a href="{{ asset('images/Aleena_KV_resume.pdf') }}"
               class="resume-btn"
               target="_blank"
               rel="noopener noreferrer">
                View My Resume
            </a>

        </div>

    </div>

    <div class="hero-image-container">
        <img src="{{ asset('images/profile.webp') }}"
            alt="Aleena's Profile Photo"
            class="profile-image"
            fetchpriority="high"
            decoding="async">
    </div>

</section>

<!-- ABOUT SECTION -->
<section id="about" class="about-section">

    <p class="section-subtitle">GET TO KNOW ME</p>

    <h2>About Me</h2>

    <div class="about-container">

        <p class="about-description">
            Hello! I'm Aleena K.V., a BCA graduate with professional
            training in Data Science and Artificial Intelligence.
            I am passionate about MIS reporting, data analytics,
            and business intelligence, with an interest in turning
            data into meaningful insights that support business decisions.
        </p>

        <p class="about-description">
            I have a foundation in Excel, Power BI, SQL, and Python.
            I enjoy analysing data, preparing reports, creating
            dashboards, and working on practical data-driven projects.
            I am continuously strengthening my technical skills through
            hands-on learning and expanding my web development knowledge
            using PHP and Laravel.
        </p>

    </div>

</section>

<!-- EXPERIENCE -->
    <section id="experience" class="experience-section">

        <p class="section-subtitle">MY CAREER JOURNEY</p>

        <h2 class="experience-title">Professional Experience</h2>

        <p class="experience-intro">
            My professional journey, technical experience and career development.
        </p>

        <div class="experience-container">

            <!-- Business Analyst Intern -->
            <div class="experience-item">
                <div class="experience-date">
                    30 JUL 2026 – 27 AUG 2026
                </div>

                <div class="experience-card">
                    <h3>Business Analyst Intern</h3>
                    <h4>Yuva Intern by Henry Harvin</h4>

                    <ul>
                        <li>Completed a four-week Business Analyst internship.</li>
                        <li>Submitted all four assigned tasks for evaluation.</li>
                        <li>Gained practical exposure to Business Analysis concepts and activities.</li>
                    </ul>
                </div>
            </div>

            <!-- Python Developer -->
            <div class="experience-item">
                <div class="experience-date">
                    MAR 2024 – AUG 2024
                </div>

                <div class="experience-card">
                    <h3>Python Developer</h3>
                    <h4>Willowy Solutions Pvt. Ltd.</h4>

                    <ul>
                        <li>Developed two web applications using Python.</li>
                        <li>Performed website analysis for one project.</li>
                        <li>Worked on web scraping and data extraction using BeautifulSoup.</li>
                    </ul>
                </div>
            </div>

            <!-- Junior AI Developer -->
            <div class="experience-item">
                <div class="experience-date">
                    FEB 2022 – AUG 2023
                </div>

                <div class="experience-card">
                    <h3>Junior AI Developer</h3>
                    <h4>RGC Dynamics Better with AI</h4>

                    <ul>
                        <li>Contributed to the development of a Rasa-based AI chatbot.</li>
                        <li>Worked on recommendation system development.</li>
                        <li>Contributed to image-based analysis and quality assurance testing.</li>
                    </ul>
                </div>
            </div>

            <!-- Data Scientist Trainee -->
            <div class="experience-item">
                <div class="experience-date">
                    JAN 2021 – JAN 2022
                </div>

                <div class="experience-card">
                    <h3>Data Scientist Trainee</h3>
                    <h4>Techolas Technology Pvt. Ltd.</h4>

                    <ul>
                        <li>Worked on a Fruits and Vegetables Defects Detection project.</li>
                        <li>Developed a mini project on Animal Extinction Prediction.</li>
                        <li>Applied data analysis and machine learning concepts through practical project work.</li>
                    </ul>
                </div>
            </div>

        </div>

        <!-- Professional Development -->
        <div class="development-container">

            <p class="section-subtitle">CONTINUOUS LEARNING</p>

            <h2>Professional Development</h2>

            <div class="development-card">

                <span class="experience-date">
                    AUG 2024 – PRESENT
                </span>

                <h3>Career Break & Professional Development</h3>

                <h4>Independent Learning & Skill Development</h4>

                <ul>
                    <li>Continued professional learning in Excel, SQL, Power BI, and data analytics.</li>
                    <li>Strengthened practical skills through dashboard development and data analytics projects.</li>
                    <li>Completed relevant learning programs and certifications in Power BI and Data Visualization.</li>
                    <li>Completed professional learning activities and a Business Analyst internship.</li>
                    <li>Currently developing web development skills through hands-on PHP and Laravel projects.</li>
                </ul>

            </div>

        </div>

    </section>

<!-- SKILLS -->
    <section id="skills" class="skills-section">

        <p class="section-subtitle">MY TECHNICAL EXPERTISE</p>

        <h2>Skills & Technologies</h2>

        <p class="skills-intro">
            Tools and technologies I use for data analysis,
            business intelligence, reporting and development.
        </p>

        <div class="skills-container">

            <div class="skill-card">
                <h3>Excel & MIS Reporting</h3>
                <p>
                    Excel Fundamentals, Formulas, SUM, AVERAGE,
                    Data Cleaning, Basic Reporting
                </p>
            </div>

            <div class="skill-card">
                <h3>Business Intelligence</h3>
                <p>
                    Power BI, Dashboard Development, Data Visualization,
                    KPI Reporting, Tableau
                </p>
            </div>

            <div class="skill-card">
                <h3>Database Management</h3>
                <p>
                    SQL, MySQL, Basic Queries, Data Retrieval,
                    Database Fundamentals
                </p>
            </div>

            <div class="skill-card">
                <h3>Programming & Data Analysis</h3>
                <p>
                    Python, Pandas, NumPy, Data Cleaning,
                    Exploratory Data Analysis
                </p>
            </div>

            <div class="skill-card">
                <h3>AI & Machine Learning</h3>
                <p>
                    Machine Learning, Deep Learning, TensorFlow,
                    Scikit-learn, Natural Language Processing
                </p>
            </div>

            <div class="skill-card">
                <h3>Web Development & Automation</h3>
                <p>
                    Flask, Django, Selenium, BeautifulSoup,
                    PHP (Learning), Laravel (Learning)
                </p>
            </div>

        </div>

    </section>

<!-- PROJECTS -->
    <section id="projects" class="projects-section">

        <p class="section-subtitle">MY WORK</p>
        <h2>Projects & Portfolio</h2>

        <p class="projects-intro">
            A selection of my data analytics, business intelligence,
            AI and web development projects.
        </p>

        <div class="projects-container">

            <div class="project-card">
                <span class="project-number">01 / ANALYTICS</span>
                <h3>Customer Churn Analysis</h3>
                <p>
                    Developed a Power BI dashboard to analyse customer
                    churn patterns and understand customer behaviour.
                </p>
                <div class="project-tools">Power BI | Data Analytics</div>
                <a href="https://github.com/aleenakv8/Pwc_Task_2"
                target="_blank" rel="noopener noreferrer"
                class="github-btn">Customer Churn Analysis Project →</a>
            </div>

            <div class="project-card">
                <span class="project-number">02 / COMPUTER VISION</span>
                <h3>Apple Defect Detection</h3>
                <p>
                    An image-based project focused on identifying
                    defects in apples using data science techniques.
                </p>
                <div class="project-tools">Python | Computer Vision | Image Processing</div>
                <a href="https://github.com/aleenakv8/Apple_defect"
                target="_blank" rel="noopener noreferrer"
                class="github-btn">Apple Defect Detection Project →</a>
            </div>

            <div class="project-card">
                <span class="project-number">03 / DATA SCIENCE</span>
                <h3>Animal Extinction Prediction</h3>
                <p>
                    A mini project exploring animal extinction
                    prediction using data science techniques.
                </p>
                <div class="project-tools">Python | Data Science</div>
                <a href="https://github.com/aleenakv8/animal_extinction_prediction"
                target="_blank" rel="noopener noreferrer"
                class="github-btn">Animal Extinction Prediction Project →</a>
            </div>

            <div class="project-card">
                <span class="project-number">04 / ARTIFICIAL INTELLIGENCE</span>
                <h3>Rasa-Based AI Chatbot</h3>
                <p>
                    Developed a conversational AI chatbot using Rasa,
                    Python and NLP to answer questions about portfolio
                    information, skills, education and projects.
                </p>
                <div class="project-tools">Python | Rasa | NLP</div>
                <a href="https://github.com/aleenakv8/aleena-portfolio-chatbot"
                target="_blank" rel="noopener noreferrer"
                class="github-btn">Rasa-Based AI Chatbot Project →</a>
            </div>

            <div class="project-card">
                <span class="project-number">05 / WEB DEVELOPMENT</span>
                <h3>Personal Portfolio Website</h3>
                <p>
                    A personal portfolio built using PHP and Laravel
                    to showcase my professional profile, skills,
                    projects and contact information.
                </p>
                <div class="project-tools">PHP | Laravel | HTML | CSS</div>
                <a href="https://github.com/aleenakv8/aleena-portfolio"
                target="_blank" rel="noopener noreferrer"
                class="github-btn">Personal Portfolio Website Project →</a>
            </div>

            <div class="project-card">
                <span class="project-number">06 / BUSINESS INTELLIGENCE</span>
                <h3>Call Centre Trends Dashboard</h3>
                <p>
                    A Power BI dashboard analysing call centre
                    performance, customer satisfaction and
                    operational KPIs.
                </p>
                <div class="project-tools">Power BI | Data Visualization | KPI Reporting</div>
                <a href="https://github.com/aleenakv8/Pwc_Task_1"
                target="_blank" rel="noopener noreferrer"
                class="github-btn">Call Centre Trends Dashboard Project →</a>
            </div>

            <div class="project-card">
                <span class="project-number">07 / HR ANALYTICS</span>
                <h3>Diversity & Inclusion Dashboard</h3>
                <p>
                    A Power BI dashboard exploring workforce
                    diversity and inclusion metrics to support
                    data-driven HR analysis.
                </p>
                <div class="project-tools">Power BI | HR Analytics | Data Visualization</div>
                <a href="https://github.com/aleenakv8/Pwc_Task_3"
                target="_blank" rel="noopener noreferrer"
                class="github-btn">Diversity & Inclusion Dashboard Project →</a>
            </div>

            <div class="project-card">
                <span class="project-number">08 / MIS REPORTING</span>

                <h3>MIS Report Automation</h3>

                <p>
                    Developed an MIS reporting automation project to
                    streamline report preparation and improve reporting
                    efficiency.
                </p>

                <div class="project-tools">
                    MIS Reporting | Report Automation
                </div>

                <a href="https://github.com/aleenakv8/Project-1-MIS-Report-Automation"
                target="_blank"
                rel="noopener noreferrer"
                class="github-btn">
                    MIS Report Automation Project →
                </a>
            </div>

            <div class="project-card">
                <span class="project-number">09 / MACHINE LEARNING</span>

                <h3>Similar Product Recommendation System</h3>

                <p>
                    Developed a Python-based recommendation system
                    to identify and suggest similar products based
                    on product similarity.
                </p>

                <div class="project-tools">
                    Python | Machine Learning | Recommendation Systems
                </div>

                <a href="https://github.com/aleenakv8/Recommendation_1"
                target="_blank"
                rel="noopener noreferrer"
                class="github-btn">
                    Similar Product Recommendation System Project →
                </a>
            </div>
        </div>
    </section>

<!-- EDUCATION -->
    <section id="education" class="education-section">

        <p class="section-subtitle">MY ACADEMIC BACKGROUND</p>

        <h2 class="education-title">Education</h2>

        <p class="education-intro">
            My academic qualifications and professional training.
        </p>

        <div class="education-container">

            <div class="education-item">
                <span class="education-number">01</span>

                <h3>Bachelor of Computer Applications (BCA)</h3>

                <h4>Bharathiar University, Coimbatore</h4>

                <p class="education-period">
                    Graduation | 2017 – 2020
                </p>
            </div>

            <div class="education-item">
                <span class="education-number">02</span>

                <h3>Data Science with AI</h3>

                <h4>Techolas Technology Pvt. Ltd.</h4>

                <p class="education-period">
                    Professional Training | 6 Months, 2021
                </p>
            </div>

        </div>

    </section>

<!-- CERTIFICATION -->
    <section id="certifications" class="certifications-section">

        <p class="section-subtitle">PROFESSIONAL LEARNING</p>

        <h2 class="certifications-title">Certifications & Training</h2>

        <p class="certifications-intro">
            Professional learning programs and certifications
            that support my knowledge of data analytics and business intelligence.
        </p>

        <div class="certifications-container">

            <div class="certification-item">
                <span class="certification-number">01</span>
                <h3>Data Analytics Job Simulation</h3>
                <h4>Deloitte Australia</h4>
                <p>Forage | July 2026</p>
            </div>

            <div class="certification-item">
                <span class="certification-number">02</span>
                <h3>Power BI Job Simulation</h3>
                <h4>PwC Switzerland</h4>
                <p>Forage | August 2024</p>
            </div>

            <div class="certification-item">
                <span class="certification-number">03</span>
                <h3>Data Visualization with Power BI</h3>
                <h4>Great Learning Academy</h4>
                <p>Professional Learning Program</p>
            </div>

            <div class="certification-item">
                <span class="certification-number">04</span>
                <h3>Data Science with AI</h3>
                <h4>Techolas Technology Pvt. Ltd.</h4>
                <p>Professional Training</p>
            </div>

        </div>

    </section>

<!-- CONTACT -->
    <section id="contact" class="contact-section">

        <!-- LEFT COLUMN -->
        <div class="contact-left">

            <h2>Contact Me</h2>

            <p>
                Interested in working together?
                Feel free to connect with me.
            </p>

            <div class="contact-links">

                <a href="mailto:aleenakv8@gmail.com">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                        <path d="m3 7 9 6 9-6"></path>
                    </svg>
                    Email Me
                </a>

                <a href="https://www.linkedin.com/in/aleena-kv/" target="_blank" rel="noopener noreferrer">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2ZM8.34 18H5.67V9.42h2.67ZM7 8.25a1.55 1.55 0 1 1 0-3.1 1.55 1.55 0 0 1 0 3.1ZM18.34 18h-2.67v-4.17c0-1-.02-2.28-1.39-2.28-1.39 0-1.6 1.09-1.6 2.21V18h-2.67V9.42h2.56v1.17h.04a2.81 2.81 0 0 1 2.53-1.39c2.7 0 3.2 1.78 3.2 4.09Z"></path>
                    </svg>
                    LinkedIn
                </a>

                <a href="https://github.com/aleenakv8" target="_blank" rel="noopener noreferrer">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 .9a11.1 11.1 0 0 0-3.51 21.63c.56.1.76-.24.76-.54v-2.1c-3.1.67-3.76-1.32-3.76-1.32-.51-1.29-1.24-1.63-1.24-1.63-1.02-.7.08-.69.08-.69 1.12.08 1.71 1.15 1.71 1.15 1 1.7 2.62 1.21 3.26.93.1-.72.39-1.21.71-1.49-2.48-.28-5.09-1.24-5.09-5.52 0-1.22.44-2.22 1.15-3-.12-.28-.5-1.42.11-2.96 0 0 .94-.3 3.05 1.15a10.6 10.6 0 0 1 5.55 0c2.11-1.45 3.05-1.15 3.05-1.15.61 1.54.23 2.68.11 2.96.72.78 1.15 1.78 1.15 3 0 4.29-2.61 5.23-5.1 5.51.4.35.76 1.03.76 2.08v3.08c0 .3.2.65.77.54A11.1 11.1 0 0 0 12 .9Z"></path>
                    </svg>
                    GitHub
                </a>

            </div>

        </div>


        <!-- RIGHT COLUMN -->
        <div class="contact-right">

            <h3>Send Me a Message</h3>

            @if (session('success'))
                <p class="contact-success">
                    {{ session('success') }}
                </p>
            @endif

            @if ($errors->any())
                <div class="contact-errors">
                    <p>Please correct the following errors:</p>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf

                <div class="contact-form-grid">

                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter your name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Your Email</label>
                        <input type="email" id="email" name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject"
                            value="{{ old('subject') }}"
                            placeholder="Enter subject">
                    </div>

                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message"
                            rows="3"
                            aria-label="Type your message to Aleena's assistant"
                            placeholder="Write your message..."
                            required>{{ old('message') }}</textarea>
                    </div>

                </div>

                <button type="submit" class="contact-submit">
                    Send Message
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="m22 2-7 20-4-9-9-4Z"></path>
                        <path d="M22 2 11 13"></path>
                    </svg>
                </button>

            </form>

        </div>

    </section>
</main>
    <script>
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', function(event) {
                event.preventDefault();

                const target = document.querySelector(
                    this.getAttribute('href')
                );

                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>


<!-- FOOTER -->
<footer class="site-footer">
    <p>© 2026 Aleena K.V. All Rights Reserved.</p>
    <p>Designed & Developed by Aleena K.V.</p>
</footer>


<!-- Rasa Chatbot -->
<div id="chatbot-container">

<!-- Welcome popup -->
    <div id="chatbot-welcome">
        Hi! 👋 I'm Aleena's Assistant.
        <br>
        What would you like to know?
        <button onclick="dismissWelcome()">×</button>
    </div>

<!-- Floating chatbot icon -->
    <button id="chatbot-toggle" onclick="toggleChatbot()">
        <img src="{{ asset('optimized/akv-chatbot.webp') }}" alt="AKV Assistant">
    </button>

<!-- Chatbot window -->
    <div id="chatbot-window">

        <!-- 1. Header -->
        <div id="chatbot-header">
            <span>Aleena's Virtual Assistant</span>
            <button onclick="toggleChatbot()">×</button>
        </div>

        <!-- 2. Chat messages and FAQ -->
        <div id="chatbot-messages">

            <!-- Welcome message -->
            <div class="bot-message">
                Hello! 👋 Welcome to Aleena's portfolio.
                What would you like to know?
            </div>

            <!-- FAQ topics -->
            <div id="chatbot-suggestions">
                <p class="suggestion-heading">SELECT A TOPIC</p>

                <button class="suggestion-btn"
                    onclick="sendSuggestedMessage('Tell me about Aleena')">
                    <span>👩</span> About Aleena
                </button>

                <button class="suggestion-btn"
                    onclick="sendSuggestedMessage('What is her education?')">
                    <span>🎓</span> Education
                </button>

                <button class="suggestion-btn"
                    onclick="sendSuggestedMessage('What are her skills?')">
                    <span>💻</span> Skills
                </button>

                <button class="suggestion-btn"
                    onclick="sendSuggestedMessage('Tell me about her projects')">
                    <span>📁</span> Projects
                </button>

                <button class="suggestion-btn"
                    onclick="sendSuggestedMessage('How can I contact Aleena?')">
                    <span>✉️</span> Contact
                </button>
            </div>

            <!-- Follow-up questions -->
            <div id="chatbot-followups"></div>

        </div>

        <!-- 3. Message input -->
        <div id="chatbot-input-area">
            <input
                type="text"
                id="chatbot-input"
                placeholder="Type your message..."
                onkeydown="if(event.key === 'Enter') sendMessage()"
            >
            <button id="chatbot-send" onclick="sendMessage()">Send</button>
        </div>

    </div>
</div>

<script>
    function toggleChatbot() {
        const chatWindow = document.getElementById('chatbot-window');
        const welcome = document.getElementById('chatbot-welcome');

        const isOpen = chatWindow.style.display === 'block';

        chatWindow.style.display = isOpen ? 'none' : 'block';
        welcome.style.display = 'none';
    }

    function dismissWelcome() {
        document.getElementById('chatbot-welcome').style.display = 'none';
    }


    function showFollowUpQuestions(message) {
        const followups = document.getElementById('chatbot-followups');
        const messages = document.getElementById('chatbot-messages');

        followups.innerHTML = '';

        let questions = [];
        const text = message.toLowerCase();

        if (text.includes('about aleena')) {
            questions = [
                'What is her education?',
                'What are her skills?',
                'Tell me about her experience'
            ];
        }
        else if (text.includes('education')) {
            questions = [
                'What are her skills?',
                'Tell me about her experience',
                'Tell me about her projects'
            ];
        }
        else if (text.includes('skills')) {
            questions = [
                'Programming Languages',
                'Data Analytics Tools',
                'Machine Learning and AI',
                'Web Development'
            ];
        }
        else if (text.includes('projects')) {
            questions = [
                'Customer Churn Analysis',
                'Apple Defect Detection',
                'Animal Extinction Prediction',
                'Rasa-Based AI Chatbot',
                'Personal Portfolio Website',
                'Call Centre Trends Dashboard',
                'Diversity & Inclusion Dashboard',
                'MIS Report Automation',
                'Similar Product Recommendation System'
            ];
        }
        else if (text.includes('contact')) {
            questions = [
                'Email Aleena',
                'LinkedIn Profile',
                'GitHub Profile'
            ];
        }
        else if (text.includes('experience')) {
            questions = [
                'Python Developer - Willowy Solutions',
                'Junior AI Developer - RGC Dynamics',
                'Data Scientist Trainee - Techolas Technology',
                'Business Analyst Intern - Yuva Intern'
            ];
        }

        if (questions.length > 0) {
            const heading = document.createElement('p');
            heading.className = 'suggestion-heading';
            heading.textContent = 'YOU MAY ALSO ASK';

            followups.appendChild(heading);

            questions.forEach(question => {
                const button = document.createElement('button');

                button.className = 'suggestion-btn';
                button.textContent = question;

                button.onclick = function () {
                    sendSuggestedMessage(question);
                };

                followups.appendChild(button);
            });
        }

        // IMPORTANT: Always move follow-up buttons
        // below the latest chatbot response.
        messages.appendChild(followups);

        messages.scrollTop = messages.scrollHeight;
    }





    function sendSuggestedMessage(message) {
        const originalSuggestions =
            document.getElementById('chatbot-suggestions');

        const followups =
            document.getElementById('chatbot-followups');

        // Hide the original FAQ buttons
        originalSuggestions.style.display = 'none';

        // Remove previous follow-up questions
        followups.innerHTML = '';

        // Send the selected question
        document.getElementById('chatbot-input').value = message;

        sendMessage();
    }





    async function sendMessage(hideUserMessage = false) {

        const input = document.getElementById('chatbot-input');
        const sendButton = document.getElementById('chatbot-send');
        const suggestions = document.querySelectorAll('.suggestion-btn');
        const messages = document.getElementById('chatbot-messages');
        const message = input.value.trim();

        if (!message || input.disabled) return;

        input.disabled = true;
        sendButton.disabled = true;
        suggestions.forEach(button => button.disabled = true);

        /*const userMessage = document.createElement('div');
        userMessage.className = 'user-message';
        userMessage.textContent = message;
        messages.appendChild(userMessage);*/
        // Hide technical Rasa category commands
        if (!hideUserMessage) {
            const userMessage = document.createElement('div');
            userMessage.className = 'user-message';
            userMessage.textContent = message;
            messages.appendChild(userMessage);
        }

        input.value = '';
        messages.scrollTop = messages.scrollHeight;

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const response = await fetch('/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    sender: 'portfolio-visitor',
                    message: message
                })
            });

            if (!response.ok) {
                throw new Error('Could not connect to chatbot.');
            }

            const data = await response.json();

            if (data.length === 0) {
                const botMessage = document.createElement('div');
                botMessage.className = 'bot-message';
                botMessage.textContent = 'Sorry, I could not find an answer.';
                messages.appendChild(botMessage);
            }

            data.forEach(reply => {

                /*const botMessage = document.createElement('div');
                botMessage.className = 'bot-message';
                botMessage.textContent = reply.text || '';
                messages.appendChild(botMessage);*/

                const botMessage = document.createElement('div');
                botMessage.className = 'bot-message';

                const isContactResponse =
                    message.toLowerCase().includes('contact') &&
                    (reply.text || '').includes('aleenakv8@gmail.com');

                if (isContactResponse) {
                    botMessage.textContent = 'You can connect with Aleena through:';
                } else {
                    botMessage.textContent = reply.text || '';
                }

                messages.appendChild(botMessage);

                // Contact icon buttons
                if (isContactResponse) {

                    const contactButtons = document.createElement('div');
                    contactButtons.className = 'chatbot-contact-icons';

                    const contacts = [
                        {
                            icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                <path d="m3 7 9 6 9-6"></path>
                            </svg>`,
                            label: 'Email Aleena',
                            url: 'mailto:aleenakv8@gmail.com'
                        },
                        {
                            icon: `<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2ZM8.34 18H5.67V9.42h2.67ZM7 8.25a1.55 1.55 0 1 1 0-3.1 1.55 1.55 0 0 1 0 3.1ZM18.34 18h-2.67v-4.17c0-1-.02-2.28-1.39-2.28-1.39 0-1.6 1.09-1.6 2.21V18h-2.67V9.42h2.56v1.17h.04a2.81 2.81 0 0 1 2.53-1.39c2.7 0 3.2 1.78 3.2 4.09Z"></path>
                            </svg>`,
                            label: 'LinkedIn',
                            url: 'https://www.linkedin.com/in/aleena-kv/'
                        },
                        {
                            icon: `<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 .9a11.1 11.1 0 0 0-3.51 21.63c.56.1.76-.24.76-.54v-2.1c-3.1.67-3.76-1.32-3.76-1.32-.51-1.29-1.24-1.63-1.24-1.63-1.02-.7.08-.69.08-.69 1.12.08 1.71 1.15 1.71 1.15 1 1.7 2.62 1.21 3.26.93.1-.72.39-1.21.71-1.49-2.48-.28-5.09-1.24-5.09-5.52 0-1.22.44-2.22 1.15-3-.12-.28-.5-1.42.11-2.96 0 0 .94-.3 3.05 1.15a10.6 10.6 0 0 1 5.55 0c2.11-1.45 3.05-1.15 3.05-1.15.61 1.54.23 2.68.11 2.96.72.78 1.15 1.78 1.15 3 0 4.29-2.61 5.23-5.1 5.51.4.35.76 1.03.76 2.08v3.08c0 .3.2.65.77.54A11.1 11.1 0 0 0 12 .9Z"></path>
                            </svg>`,
                            label: 'GitHub',
                            url: 'https://github.com/aleenakv8'
                        }
                    ];

                    contacts.forEach(contact => {

                        const link = document.createElement('a');
                        link.className = 'chatbot-contact-icon';
                        link.href = contact.url;
                        link.title = contact.label;
                        link.setAttribute('aria-label', contact.label);

                        if (!contact.url.startsWith('mailto:')) {
                            link.target = '_blank';
                            link.rel = 'noopener noreferrer';
                        }

                        link.innerHTML = contact.icon;

                        contactButtons.appendChild(link);

                    });

                    messages.appendChild(contactButtons);
                }


                // Display Rasa response buttons
                if (reply.buttons && reply.buttons.length > 0) {

                    reply.buttons.forEach(button => {

                        if (!button.title || !button.payload) return;

                        // GitHub project link
                        if (button.payload.startsWith('https://')) {

                            const projectLink = document.createElement('a');
                            projectLink.className = 'project-link-btn';
                            projectLink.textContent = button.title;
                            projectLink.href = button.payload;
                            projectLink.target = '_blank';
                            projectLink.rel = 'noopener noreferrer';

                            messages.appendChild(projectLink);


                        } else {

                            // Rasa category selection button
                            const categoryButton = document.createElement('button');
                            categoryButton.className = 'suggestion-btn';

                            // Display a friendly category name
                            categoryButton.textContent = button.title
                                .replace(/^\/select_category_/, '')
                                .replace(/_/g, ' ')
                                .replace(/\b\w/g, char => char.toUpperCase());

                            categoryButton.onclick = () => {
                                input.value = button.payload;
                                sendMessage(true);
                            };

                            messages.appendChild(categoryButton);
                        }


                    });
                }

            });

            /*showFollowUpQuestions(message);*/

        } catch (error) {

            const errorMessage = document.createElement('div');
            errorMessage.className = 'bot-message';
            errorMessage.textContent =
                'Sorry, I cannot connect right now. Please try again.';
            messages.appendChild(errorMessage);

        } finally {

            input.disabled = false;
            sendButton.disabled = false;
            suggestions.forEach(button => button.disabled = false);

            input.focus();
            messages.scrollTop = messages.scrollHeight;
        }
    }


</script>

</body>
</html>
