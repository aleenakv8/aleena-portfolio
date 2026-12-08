
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>

    <style>

        #projects {
            padding: 60px 8%;
        }

        .project-card {
            border: 1px solid #ddd;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #fff;
            transition: 0.3s;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .project-card h3 {
            margin-bottom: 10px;
        }

        .project-card p {
            color: #555;
            line-height: 1.6;
        }

        #projects h2 {
            margin-bottom: 30px;
        }

       

        #skills {
            padding: 60px 8%;
            background: #f7f7f7;
        }

        #skills h2 {
            margin-bottom: 30px;
        }

        .skills-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .skill-box {
            border: 1px solid #ddd;
            padding: 15px 25px;
            background: #fff;
            border-radius: 6px;
            font-size: 16px;
            transition: 0.3s;
        }

        .skill-box:hover {
            background: #111;
            color: #fff;
        }
        .skill-card h3 {
            margin-bottom: 15px;
        }

        .skill-card p {
            line-height: 1.7;
        }


        #contact {
            padding: 60px 8%;
        }

        #contact h2 {
            margin-bottom: 25px;
        }

        .contact-links {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 25px;
        }

        .contact-links a {
            display: inline-block;
            padding: 12px 22px;
            border: 1px solid #111;
            color: #111;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }

        .contact-links a:hover {
            background: #111;
            color: #fff;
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
            padding: 80px 8%;
            background: #f7f7f7;
        }

        .about-section h2 {
            font-size: 32px;
            margin-bottom: 25px;
        }

        .section-subtitle {
            letter-spacing: 3px;
            font-size: 12px;
            color: #777;
            margin-bottom: 15px;
        }

        .about-description {
            font-size: 17px;
            line-height: 1.9;
            max-width: 750px;
            color: #444;
        }

        #education {
            padding: 60px 8%;
            
        }

        .education-title {
            font-size: 32px;
            margin-bottom: 30px;
        }

        .education-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 50px;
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


        .skills-intro {
            color: #666;
            margin-bottom: 25px;
            margin-top: 12px;
        }

        .skills-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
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
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            align-items: stretch;
        }

        .project-card {
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: white;
            transition: 0.3s;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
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

        .project-tools {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            font-size: 13px;
            color: #777;
        }

        @media (max-width: 768px) {
            .projects-container {
                grid-template-columns: 1fr;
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

        .hero a {
            display: inline-block;
            padding: 13px 25px;
            background: #111111;
            color: white;
            text-decoration: none;
        }

        footer {
            padding: 25px 8%;
            border-top: 1px solid #eeeeee;
            color: #777777;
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
            .hero {
                flex-direction: column-reverse;
                align-items: flex-start;
                padding: 45px 6%;
                min-height: auto;
            }

            .profile-image {
                width: 160px;
                height: 160px;
            }
        }
        /* Mobile Responsive Fix */
        @media (max-width: 768px) {

            nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }

            nav div {
                display: flex;
                flex-wrap: wrap;
                gap: 15px;
            }

            nav a {
                margin: 0;
                font-size: 14px;
            }

            .hero {
                flex-direction: column-reverse;
                align-items: flex-start;
                padding: 60px 6%;
            }

            .hero h1 {
                font-size: 34px;
            }

            .profile-image {
                width: 200px;
                height: 200px;
            }

            .projects-container {
                grid-template-columns: 1fr;
            }

            .project-card {
                width: 100%;
                margin: 0;
            }

            .skills-container {
                grid-template-columns: 1fr;
            }
            .contact-links a i {
                margin-right: 8px;
                font-size: 18px;
            }

            #about,
            #education,
            #skills,
            #projects,
            #contact {
                padding: 50px 6%;
            }

            .contact-links {
                flex-direction: column;
                align-items: flex-start;
            }
        }

    </style>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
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
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
        </div>
    </nav>


    <section class="hero" id="home">

        <div class="hero-content">

            <p>WELCOME TO MY PORTFOLIO</p>

            <h1>Hello, I'm Aleena.</h1>

            <h3>Data Analyst | MIS & Reporting Enthusiast</h3>

            <p>
                I am passionate about data analysis,
                reporting and building useful solutions.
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
            I have knowledge of Excel, Power BI, SQL and Python.
            I enjoy analysing data, preparing meaningful reports
            and developing practical solutions. Currently, I am
            expanding my web development skills through hands-on
            PHP and Laravel projects.
        </p>


    </section>


    <section id="education">

        <h2 class="education-title">Education</h2>

        <div class="education-container">

            <div class="education-item">
                <h3>Bachelor of Computer Applications (BCA)</h3>
                <p>Graduation</p>
            </div>

            <div class="education-item">
                <h3>Data Science with AI</h3>
                <p>Professional Training</p>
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
                <p>Advanced Excel, Pivot Tables, Power Query, VLOOKUP, XLOOKUP, Data Cleaning</p>
            </div>

            <div class="skill-card">
                <h3>Business Intelligence</h3>
                <p>Power BI, Tableau, Data Visualization, Dashboard Development, Matplotlib</p>
            </div>

            <div class="skill-card">
                <h3>Database Management</h3>
                <p>SQL, MySQL, Data Querying, Database Management</p>
            </div>

            <div class="skill-card">
                <h3>Programming & Data Analysis</h3>
                <p>Python, Pandas, NumPy, Data Analysis</p>
            </div>

            <div class="skill-card">
                <h3>AI & Machine Learning</h3>
                <p>Machine Learning, Deep Learning, TensorFlow, Scikit-learn</p>
            </div>

            <div class="skill-card">
                <h3>Web Development & Automation</h3>
                <p>Flask, Django, Selenium, BeautifulSoup</p>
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
                    A conversational AI chatbot designed to
                    understand user messages and respond
                    to queries using Rasa.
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
    

<footer>
    © My Portfolio. All rights reserved.
</footer>


</body>
</html>
