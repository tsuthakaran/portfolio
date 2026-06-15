<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
    <!-- Styles -->
    <link rel="reset" href="css/reset.css">
    <link rel="stylesheet" href="css/index.css">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Mono:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&family=Pacifico&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div id="navbar">
            <div id="header_name">
                <a href="#homepage"><h2>Tharenkeeth Suthakaran</h2></a>
            </div>
            <nav id="header_nav">
                <ul id="navbar_items">
                    <li><a href="#about_me">About Me</a></li>
                    <li><a href="#skills">Skills</a></li>
                    <li><a href="#education">Education</a></li>
                    <li><a href="#experience">Experience</a></li>
                    <li><a href="#portfolio">Portfolio</a></li>
                    <li><a href="viewBlog.php">Blog</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <article>
            <section id="home">
                <figure id="homepage">
                    <div id="main_photo">
                        <img src="images/keeth.jpeg" alt="Tharenkeeth Suthakaran">
                    </div>
                    <figcaption>
                        <h1>Tharenkeeth Suthakaran</h1>
                        <div class="socials">
                            <a href="https://linkedin.com/in/tharenkeeth-suthakaran-9981862a5"><img src="images/linkedin-yellow.png" alt="LinkedIn"></a>
                            <a href="https://github.com/tsuthakaran"><img src="images/github-yellow.png" alt="GitHub"></a>
                        </div>
                        <a id="enter_button" href="#pages">Enter Portfolio</a>
                        <a id="enter_button" href="viewBlog.php">Visit Blog</a>
                    </figcaption>
                </figure>
            </section>
        </article>
        <article id="pages">
            <section id="about_me" class="page">
                <h3>About Me</h3>
                <div class="section_container">
                    <div id="about_me_photo">
                        <img src="images/keeth2.jpg" alt="Tharenkeeth Suthakaran">
                    </div>
                    <div id="about_me_text">
                        <p>I am currently a first year student of Computer Science at Queen Mary University London. I'm passionate about technology and currently focused on learning software development and web design and am also interested in Machine Learning Arfitical Intelligence. My ultimate goal is to pursue a career in the software industry, where I can apply my skills to contribute to innovative projects.</p>
                    </div>
                </div>
            </section>
            <section id="skills" class="page">
                <h3>Skills</h3>
                <div class="section_container">
                    <div>
                        <figure class="language_icon">
                            <img src="images/html.png" alt="HTML">
                            <img src="images/css.png" alt="CSS">
                            <figcaption>HTML/CSS</figcaption>
                        </figure>
                        <p class="language_description">
                            This webpage has been my introduction into the world of web development.  It's been a refreshing change of pace to explore a new form of creativity which is so different from traditional programming languages.  While this site is built with HTML and CSS, I'm eager to integrate JavaScript and PHP in the very near future.  This portfolio will be a living document, reflecting my journey in computer science as I expand my skillset in these languages.
                        </p>
                    </div>
                    <div>
                        <figure class="language_icon">
                            <img src="images/java.png" alt="Java">
                            <figcaption>Java</figcaption>
                        </figure>
                        <p class="language_description">
                            I established the fundamentals of programming with Java through Procedural and Object Oriented Programming. My first project was a text-based football simulation game, which I had found so engaging that I was able to venture beyond the conventional syllabus and incooporate more complex aspects of Java's capanilities whilst figuring out its strengths and weaknesses. With it being my first project without the use of any walkthrough materials, I was able to explore of the plethora of resources and was initiated to many programming communities online which I am excited to be a part of. I am currently working on a Horse Racing simulator using Java which, along with the football simluator can be viewed on by GitHub.
                        </p>
                    </div>
                    <div>
                        <figure class="language_icon">
                            <img src="images/git.png" alt="Git">
                            <figcaption>Git</figcaption>
                        </figure>
                        <p class="language_description">
                            Mastering Git is fundamental in programming as it offers insight into how a program is constructed, facilitating ease of use for both individual developers and team collaboration. I've adopted Git as a standard practice for all my projects, continually exploring its functionalities to harness its full potential. Learning Git is essential to programming as it provides additional detail on how the program has been constructed which makes it easier to use either by yourself or by members of a team in the future. I have gotten into the habit of using Git for all my main projects and am still learning about the possibilities that Git provides while using it. 
                        </p>
                    </div>
                </div>
            </section>
            <section id="education" class="page">
                <h3>Education</h3>
                <div class="section_container">
                    <div class="university">
                        <div class="course">
                            <h4>Queen Mary University of London</h5>
                            <h5>Computer Science</h5>
                        </div>
                        <div class="studied">
                            <p>September 2023 - present</p>
                        </div>
                    </div>
                    <div class="university">
                        <div class="course">
                            <h4>University College London</h5>
                            <h5>Medicine</h5>
                        </div>
                        <div class="studied">
                            <p>September 2020 - September 2022</p>
                        </div>
                    </div>
                </div>
            </section>
            <section id="experience" class="page">
                <h3>Experience</h3>
                <div class="section_container">
                    <ul>
                        <li class="experience_description">Working in a chicken shop might seem like the furthest thing from programming but having spent some time programming now it is very interesting to see how many similiarties the two worlds share. There is an underratedly high use of creativity, whether that be for creating a menu or coding a program, but both require many subsets to be described in great detailed then brought together so that it can easily be read and used. Using different platforms to update menus online is rather similar to using different programming languages, whilst most will share many key similiarities, there will be findamental differences between them which requires them to be used in very different ways in order to efficiently produce an outcome. Just like a program, a menu needs to be built from the ground up, with it never being quite complete, just ready for a new update further down the line, not dissimilar to a program itself. </li>
                        <li class="experience_description">Computer Science can be found in any sector of the world, and the efficiency and reliability of programs is essential for many, many different sectors. During my time in medical school, it was fascinating to see the extremely complex systems in place to store key information regarding patients and their treatment, as well as how it must not only be shared among different healthcare professionals with ease, but also must be secure in order to ensure that confidentiality rules were met. The different systems needed to be used by a range of different people, of all backgrounds and ages, meaning that it was essential for them to be accessible to all, and seeing the intricate ways of how this was accomplished, along with the amount of help it was able to provide staff and patients, showed me how a successful product needs to be designed, which is integral to the practice of Computer Science. </li>
                    </ul>
                </div>
            </section>
            <section id="portfolio" class="page">
                <h3>Portfolio</h3>
                <figure class="project">
                    <img src="images/fantasyfootball.png">
                    <figcaption>This program allows the user to play as the manager of their very own team and go up against the biggest teams in football in a Super League simulation game. There are full lists of players from all the top clubs in Europe and the simulation allows for a host of different storylines within the game, which I myself have spent a long time playing. This project started off as a coursework assignment but I ended up enjoying the basics of it so much that I continued to develop it to become a very enjoyable game. It is my first Java project and I was able to put into practice many of the core principles of Procedural Programing. <a id="enter_button" href="https://github.com/tsuthakaran/FANTASYFOOTBALL">View Project</a></figcaption>
                </figure>
            </section>
            <section id="contact" class="page">
                <h3>Contact Me</h3>
                <div class="section_container">
                        <div class="contact_details">
                            <h4>Email</h4><p>tharenkeethsuthakaran@gmail.com<p>
                        </div>
                        <div class="contact_details"> 
                            <h4>Phone</h4><p>(44) 7904 517543<p>
                        </div>
                </div>
            </section>
        </article>
    </main>
    <footer>
        <div id="footer_container">
            <div>
                <p>Copyright Tharenkeeth Suthakaran 2024 ©</p>
            </div>
            <aside id="footer_external_links">
                <a href="https://linkedin.com/in/tharenkeeth-suthakaran-9981862a5"><img src="images/linkedin-black.png" alt="LinkedIn"></a>
                <a href="https://github.com/tsuthakaran"><img src="images/github-black.png" alt="GitHub"></a>
            </aside>
            <div id="footer_links">
                    <div>
                        <a href="#about_me">About Me</a>
                    </div>
                    <div>
                            <a href="#contact">Contact</a>
                    </div>
                    <div>
                        <a href="#blog">Blog</a>
                    </div>
            </div>
        </div>
    </footer>
</body>