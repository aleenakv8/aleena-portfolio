
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>

    <style>


        .project-card {
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: white;
            transition: 0.3s;

            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        .project-tools {
        margin-top: auto;
        padding-top: 20px;
        border-top: 1px solid #eee;
        font-size: 13px;
        color: #777;
        }

        .project-card .github-btn {
            align-self: flex-start;
        }    
 

        #skills {
            padding: 60px 8%;
            background: #ffffff;
        }

        #skills h2 {
            margin-bottom: 30px;
        }

        .skill-card h3 {
            margin-bottom: 15px;
        }

        .skill-card p {
            line-height: 1.7;
        }


        #contact {
            padding: 70px 8%;
            background: #ffffff;
        }

        #contact h2 {
            font-size: 32px;
            margin-bottom: 20px;
        }

        #contact p {
            color: #555;
            line-height: 1.8;
        }

        .contact-links {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            margin-top: 30px;
        }

        .contact-links a {
            display: inline-block;
            padding: 14px 25px;
            border: 1px solid #111;
            color: #111;
            background: #fff;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.3s;
        }
        .contact-links a i {
            margin-right: 8px;
        }
        .contact-links a:hover {
            background: #111;
            color: #fff;
        }
        @media (max-width: 768px) {
            #contact {
                padding: 50px 6%;
            }

            .contact-links {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
        }

        .hero-content {
            flex: 1;
        }

        .profile-image {
            width: 240px;
            height: 240px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #eeeeee;
        }


        .hero a {
            display: inline-block;
            padding: 13px 25px;
            text-decoration: none;
            margin-right: 10px;
            margin-top: 10px;
            border: 1px solid #111;
        }

        .hero .projects-btn {
            background: #111;
            color: white;
        }

        .hero .resume-btn {
            background: white;
            color: #111;
        }

        .hero .resume-btn:hover {
            background: #111;
            color: white;
        }


        .about-section {
            padding: 45px 8%;
            background: #f7f7f7;
        }

        .about-section h2 {
            font-size: 32px;
            margin-bottom: 18px;
        }

        .section-subtitle {
            letter-spacing: 3px;
            font-size: 12px;
            color: #777;
            margin-bottom: 10px;
        }

        .about-description {
            font-size: 17px;
            line-height: 1.9;
            max-width: 750px;
            color: #444;
        }

        #education {
            padding: 30px 8%;
            margin-top: 0;
            
        }

        .education-title {
            font-size: 32px;
            margin-bottom: 20px;
        }

        .education-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .education-item h3 {
            font-size: 20px;
            margin-bottom: 12px;
        }

        .education-item p {
            color: #666;
            line-height: 1.7;
        }

        @media (max-width: 768px) {
            .education-container {
                grid-template-columns: 1fr;
                gap: 25px;
            }
        }

        /* Professional Experience */

        #experience {
            padding: 60px 8%;
            background: #f7f7f7;
        }

        .experience-title {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .experience-intro {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.7;
        }

        .experience-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .experience-item {
            padding: 25px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
            transition: 0.3s;
        }

        .experience-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .experience-date {
            color: #777;
            font-size: 13px;
        }

        .experience-item h3 {
            margin: 12px 0 6px;
            font-size: 20px;
        }

        .experience-item h4 {
            color: #555;
            margin-bottom: 15px;
        }

        .experience-item ul {
            padding-left: 20px;
            color: #555;
            line-height: 1.8;
        }

        @media (max-width: 768px) {
            .experience-container {
                grid-template-columns: 1fr;
            }
        }
        /* Professional Development alignment */

        #development {
            padding: 60px 8%;
            background: #fff;
        }

        #development h2 {
            font-size: 32px;
            margin-bottom: 25px;
        }

        #development .experience-container {
            display: grid;
            grid-template-columns: 1fr;
        }

        #development .experience-item {
            width: 100%;
        }
        #certifications {
            padding: 45px 8%;
            
            background: #f7f7f7;
            
        }

        #certifications h2 {
            font-size: 32px;
            margin-bottom: 25px;
        }

        .certifications-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .certification-item {
            padding: 22px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .certification-item h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .certification-item p {
            color: #666;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .certifications-container {
                grid-template-columns: 1fr;
            }
        }


        .skills-intro {
            color: #666;
            margin-bottom: 25px;
            margin-top: 12px;
        }

        .skills-container {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
        }

        .skill-card {
            padding: 25px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fff;
            transition: 0.3s;
        }

        .skill-card:hover {
            background: #111;
            color: #fff;
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .skill-card:hover p {
            color: #fff;
        }
        

        @media (max-width: 768px) {
            .skills-container {
                grid-template-columns: 1fr;
            }
        }
                

        #projects {
            padding: 80px 8%;
            background: #f7f7f7;
        }

        #projects h2 {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .projects-intro {
            color: #666;
            margin-bottom: 35px;
            line-height: 1.7;
        }

        .projects-container {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
            align-items: stretch;
        }

        .project-number {
            font-size: 13px;
            color: #888;
            letter-spacing: 2px;
        }

        .project-status {
            display: inline-block;
            margin-top: 15px;
            padding: 6px 12px;
            border: 1px solid #999;
            border-radius: 20px;
            font-size: 12px;
            color: #666;
        }


        .project-card h3 {
            margin: 18px 0 12px;
            font-size: 21px;
        }

        .project-card p {
            color: #555;
            line-height: 1.8;
        }


        /* Projects Responsive Design */

        @media (max-width: 1024px) {
            .projects-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .skills-container,
            .projects-container {
                grid-template-columns: 1fr;
            }

            #projects {
                padding: 50px 6%;
            }

            .project-card {
                padding: 22px;
            }
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #ffffff;
            color: #111111;
        }

        nav {
            padding: 25px 8%;
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #eeeeee;
        }

        nav h2 {
            font-size: 22px;
        }

        nav a {
            color: #111111;
            text-decoration: none;
            margin-left: 20px;
        }

        .hero {
            padding: 65px 8%;
            min-height: auto;
        }

        .hero p {
            color: #666666;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 52px;
            margin-bottom: 20px;
        }

        .hero h3 {
            font-size: 24px;
            font-weight: normal;
            color: #555555;
            margin-bottom: 30px;
        }

        footer {
            padding: 25px 8%;
            border-top: 1px solid #eeeeee;
            background: #f7f7f7;
            color: #666;
            text-align: center;
            line-height: 1.8;
            font-size: 14px;
        }

        .github-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            border: 1px solid #111;
            color: #111;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .github-btn:hover {
            background: #111;
            color: white;
        }
        @media (max-width: 768px) {
            #projects .project-card {
                width: 100%;
                margin-right: 0;
            }

            nav {
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin-left: 0;
                margin-right: 12px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero {
                padding: 80px 8%;
            }

            .profile-image {
                width: 160px;
                height: 160px;
            }
        }
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
                padding: 18px 6%;
            }

            nav div {
                display: flex;
                flex-wrap: wrap;
                gap: 12px 16px;
                width: 100%;
            }

            nav a {
                margin: 0;
                font-size: 13px;
            }
        }



        /* Navigation and section layout */

        html {
            scroll-behavior: smooth;
        }

        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            min-height: 75px;
            background: #fff;
            z-index: 1000;
            align-items: center;
        }

        /* Keep content below fixed navigation */
        section {
            min-height: auto;
            height: auto;
            overflow: visible;
            scroll-margin-top: 85px;
        }

        /* Home section spacing */
        .hero {
            margin-top: 75px;
        }

        /* Mobile layout */
        @media (max-width: 768px) {
            nav {
                height: auto;
                min-height: 75px;
            }

            .hero {
                margin-top: 100px;
            }

            section {
                scroll-margin-top: 120px;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
   <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <nav>
        <h2>My Portfolio</h2>

        <div>
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#education">Education</a>
            <a href="#experience">Experience</a>
            <a href="#certifications">Certifications</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
        </div>
    </nav>


    <section class="hero" id="home">

        <div class="hero-content">

            <p>WELCOME TO MY PORTFOLIO</p>

            <h1>Hello, I'm Aleena.K.V.</h1>

            <h3>Aspiring MIS & Reporting Analyst | Data Analytics Enthusias</h3>

            <p>
                I am a BCA graduate with a background in Data Science and AI,
                passionate about data analysis, MIS reporting, and transforming
                data into meaningful insights.
            </p>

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

            <img src="{{ asset('images/profile.jpg') }}"
                alt="Aleena's Profile Photo"
                class="profile-image">

    </section>

    <section id="about" class="about-section">

        <p class="section-subtitle">GET TO KNOW ME</p>

        <h2>About Me</h2>


        <p class="about-description">
            Hello! I'm Aleena K.V , a BCA graduate with
            professional training in Data Science and AI.
            I am interested in MIS reporting, data analytics
            and business intelligence.
        </p>

        <p class="about-description">
            I have a foundation in Excel, Power BI, SQL, and Python.
            I enjoy analysing data, preparing meaningful reports,
            and creating practical solutions. I am continuously
            improving my technical skills through hands-on projects
            and expanding my web development knowledge with PHP
            and Laravel.
        </p>


    </section>


    <section id="education">

        <h2 class="education-title">Education</h2>

        <div class="education-container">

            <div class="education-item">
                <h3>Bachelor of Computer Applications (BCA)</h3>
                <p>Bharathiar University, Coimbatore</p>
                <p>Graduation (2017 – 2020)</p>
            </div>

            <div class="education-item">
                <h3>Data Science with AI</h3>
                <p>Techolas Technology Pvt. Ltd.</p>   
                <p>Professional Training (6 Months, 2021)</p>
            </div>

        </div>

    </section>


    <section id="experience">

        <h2 class="experience-title">Professional Experience</h2>

        <p class="experience-intro">
            My professional journey, technical experience and career development.
        </p>

        <div class="experience-container">

            <div class="experience-item">
                <span class="experience-date">Mar 2024 – Aug 2024</span>
                <h3>Python Developer</h3>
                <h4>Willowy Solutions Pvt. Ltd.</h4>
                <ul>
                    <li>Developed two web applications using Python.</li>
                    <li>Performed website analysis for one project.</li>
                    <li>Worked on web scraping and data extraction using BeautifulSoup.</li>
                </ul>
            </div>

            <div class="experience-item">
                <span class="experience-date">Feb 2022 – Aug 2023</span>
                <h3>Junior AI Developer</h3>
                <h4>RGC Dynamics Better with AI</h4>
                <ul>
                    <li>Contributed to the development of a Rasa-based AI chatbot.</li>
                    <li>Worked on recommendation system development.</li>
                    <li>Contributed to image-based analysis and quality assurance testing.</li>
                </ul>
            </div>

            <div class="experience-item">
                <span class="experience-date">Jan 2021 – Jan 2022</span>
                <h3>Data Scientist Trainee</h3>
                <h4>Techolas Technology Pvt. Ltd.</h4>
                <ul>
                    <li>Worked on a Fruits and Vegetables Defects Detection project using data science techniques.</li>
                    <li>Developed a mini project on Animal Extinction Prediction.</li>
                    <li>Applied data analysis and machine learning concepts through practical project work.</li>
                </ul>
            </div>

             <div class="experience-item">
                <span class="experience-date">30 July 2026 –  27 Aug 2026</span>
                <h3>Business Analyst Intern</h3>
                <h4>Yuva Intern by Henry Harvin</h4>
                <ul>
                    <li>Completed a four-week Business Analyst internship.</li>
                    <li>Successfully submitted all four assigned tasks, which were evaluated.</li>
                    <li>Gained practical exposure to Business Analysis concepts and activities.</li>
                </ul>
            </div> 

        </div>

    </section>

    <section id="development">
        <h2>Professional Development</h2>

        <div class="experience-container">
            <div class="experience-item">
                <span class="experience-date">Aug 2024 – Present</span>

                <h3>Career Break & Professional  Development</h3>

                <ul>
                    <li>Continued professional learning in Excel, SQL, Power BI, and data analytics.</li>
                    <li>Strengthened practical skills through dashboard development and data analytics projects.</li>
                    <li>Completed relevant learning programs and certifications in Power BI and Data Visualization.</li>
                    <li>Currently developing web development skills through hands-on PHP and Laravel projects.</li>
                </ul>
            </div>
        </div>
    </section>

    <section id="certifications">

        <h2>Certifications</h2>

        <div class="certifications-container">

            <div class="certification-item">
                <h3>Deloitte Australia</h3>
                <p>Data Analytics Job Simulation – Forage (Jul 2026)</p>
            </div>

            <div class="certification-item">
                <h3>PwC Switzerland</h3>
                <p>Power BI Job Simulation – Forage (Aug 2024)</p>
            </div>

            <div class="certification-item">
                <h3>Data Visualization with Power BI</h3>
                <p>Great Learning Academy</p>
            </div>

            <div class="certification-item">
                <h3>Data Science with AI</h3>
                <p>Techolas Technology Pvt. Ltd.</p>
            </div>

        </div>

    </section>

    <section id="skills">

        <h2>My Skills</h2>

        <p class="skills-intro">
            Technologies and tools I use for data analysis
            and development.
        </p>


        <div class="skills-container">

            <div class="skill-card">
                <h3>Excel & MIS Reporting</h3>
                <p>Excel Fundamentals, SUM, AVERAGE, Basic Formulas, Data Cleaning</p>
            </div>

            <div class="skill-card">
                <h3>Business Intelligence</h3>
                <p>Power BI, Dashboard Development, Data Visualization, KPI Reporting, Tableau</p>
            </div>

            <div class="skill-card">
                <h3>Database Management</h3>
                <p>SQL, MySQL, Basic Queries, Data Retrieval, Database Fundamentals</p>
            </div>

            <div class="skill-card">
                <h3>Programming & Data Analysis</h3>
                <p>Python, Pandas, NumPy, Data Cleaning, Exploratory Data Analysis</p>
            </div>

            <div class="skill-card">
                <h3>AI & Machine Learning</h3>
                <p>Machine Learning, Deep Learning, TensorFlow, Scikit-learn, Natural Language Processing (NLP)</p>
            </div>

            <div class="skill-card">
                <h3>Web Development & Automation</h3>
                <p>Python Flask, Django, Selenium, BeautifulSoup, PHP (Learning), Laravel (Learning)</p>
            </div>

        </div>


    </section>

    <section id="projects">

        <h2>My Projects</h2>

        <p class="projects-intro">
            A selection of my data analytics, AI and development projects.
        </p>

        <div class="projects-container">

            <div class="project-card">
                <span class="project-number">01</span>
                <h3>Customer Churn Analysis</h3>
                <p>
                    Developed a Power BI dashboard to analyse
                    customer churn patterns and understand
                    customer behaviour.
                </p>
                <div class="project-tools">
                    Power BI | Data Analytics
                </div>
                <a href="https://github.com/aleenakv8/Pwc_Task_2"
                target="_blank"
                rel="noopener noreferrer"
                class="github-btn">
                    View on GitHub →
                </a>
            </div>

            <div class="project-card">
                <span class="project-number">02</span>
                <h3>Apple Defect Detection</h3>
                <p>
                    An image-based project focused on identifying
                    defects in apples using data science techniques.
                </p>
                <div class="project-tools">
                    Python | Computer Vision | Image Processing
                </div>
                <a href="https://github.com/aleenakv8/Apple_defect"
                target="_blank"
                rel="noopener noreferrer"
                class="github-btn">
                    View on GitHub →
                </a>
            </div>

            <div class="project-card">
                <span class="project-number">03</span>
                <h3>Animal Extinction Prediction</h3>
                <p>
                    A mini project exploring animal extinction
                    prediction using data science techniques.
                </p>
                <div class="project-tools">
                    Python | Data Science
                </div>
                <a href="https://github.com/aleenakv8/animal_extinction_prediction"
                target="_blank"
                rel="noopener noreferrer"
                class="github-btn">
                    View on GitHub →
                </a>
            </div>

            <div class="project-card">
                <span class="project-number">04</span>
                <h3>Rasa-Based AI Chatbot</h3>
                <p>
                    Currently developing a conversational AI chatbot
                    using Rasa to understand user messages and provide
                    relevant responses to customer queries.
                </p>
                <div class="project-tools">
                    Python | Rasa | NLP
                </div>
                <span class="project-status">Coming Soon</span>
            </div>

            <div class="project-card">
                <span class="project-number">05</span>
                <h3>Personal Portfolio Website</h3>
                <p>
                    My personal portfolio website, built using PHP
                    and Laravel to showcase my education, technical
                    skills, projects and professional profile.
                </p>
                <div class="project-tools">
                    PHP | Laravel | HTML | CSS
                </div>

                <a href="https://github.com/aleenakv8/aleena-portfolio"
                target="_blank"
                rel="noopener noreferrer"
                class="github-btn">
                    View on GitHub →
                </a>

            </div>

            <!-- Project 6 -->
            <div class="project-card">
                <span class="project-number">06</span>

                <h3>Call Centre Trends Dashboard</h3>

                <p>
                    A Power BI dashboard analysing call centre
                    performance, customer satisfaction and
                    operational KPIs.
                </p>

                <div class="project-tools">
                    Power BI | Data Visualization | KPI Reporting
                </div>

                <a href="https://github.com/aleenakv8/Pwc_Task_1"
                target="_blank"
                rel="noopener noreferrer"
                class="github-btn">
                    View on GitHub →
                </a>
            </div>

            <!-- Project 7 -->
            <div class="project-card">
                <span class="project-number">07</span>

                <h3>Diversity & Inclusion Dashboard</h3>

                <p>
                    A Power BI dashboard exploring workforce
                    diversity and inclusion metrics to support
                    data-driven HR analysis.
                </p>

                <div class="project-tools">
                    Power BI | HR Analytics | Data Visualization
                </div>

                <a href="https://github.com/aleenakv8/Pwc_Task_3"
                target="_blank"
                rel="noopener noreferrer"
                class="github-btn">
                    View on GitHub →
                </a>
            </div>

        </div>

    </section>

    <section id="contact">

        <h2 style="font-size: 32px;">
            Contact Me
        </h2>

        <p style="font-size: 17px; margin-bottom: 20px;">
            Interested in working together or discussing an opportunity?
            Feel free to connect with me.
        </p>

        <div class="contact-links">


            <a href="mailto:aleenakv8@gmail.com">
                <i class="fa-solid fa-envelope"></i>
                Email Me
            </a>

            <a href="https://www.linkedin.com/in/aleena-kv/"
            target="_blank" rel="noopener noreferrer">
                <i class="fa-brands fa-linkedin"></i>
                LinkedIn
            </a>

            <a href="https://github.com/aleenakv8"
            target="_blank" rel="noopener noreferrer">
                <i class="fa-brands fa-github"></i>
                GitHub
            </a>


        </div>

    </section>
    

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

<footer>
    <p>© 2026 Aleena K.V. All Rights Reserved.</p>
    <p>Designed & Developed by Aleena K.V.</p>
</footer>


</body>
</html>
