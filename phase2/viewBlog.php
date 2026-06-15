<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
    <!-- Styles -->
    <link rel="reset" href="css/reset.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/blog.css">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Mono:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&family=Pacifico&display=swap" rel="stylesheet">
</head>
<body>
    <header id="sidebar">
        <div id="logo">
            <a href="index.php#homepage"><h2>Tharenkeeth Suthakaran</h2></a>
        </div>
        <nav id="header_nav">
            <ul id="navbar_items">
                <li><a href="index.php#about_me">About Me</a></li>
                <li><a href="index.php#skills">Skills</a></li>
                <li><a href="index.php#education">Education</a></li>
                <li><a href="index.php#experience">Experience</a></li>
                <li><a href="index.php#portfolio">Portfolio</a></li>
                <li><a href="blog.php">Blog</a></li>
                <li><a href="index.php#contact">Contact</a></li>
            </ul>
        </nav>
        <div id="blogbar">
            <h3>Blog</h3>
            <div id="buttons">
                <?php
                session_start();
                if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
                    echo '<a id="enter_button" href="logout.php">Logout</a>';
                    echo '<a id="enter_button" href="addEntry.php">Post to Blog</a>';
                } else {
                    echo '<a id="enter_button" href="login.html">Login</a>';
                }
                ?>
            </div>
            <div id="footer">
                <div id="footer_links">
                    <a href="https://linkedin.com/in/tharenkeeth-suthakaran-9981862a5"><img src="images/linkedin-black.png" alt="LinkedIn"></a>
                    <a href="https://github.com/tsuthakaran"><img src="images/github-black.png" alt="GitHub"></a>
                </div>
                <div id="copyright">
                    <p>Copyright Tharenkeeth Suthakaran 2024 ©</p>
                </div>
            </div>
        </div>
    </header>
    <main id="blog_container">
    <?php
       $servername = "127.0.0.1";
       $username = "root";
       $password = "root";
       $dbname = "ecs417";
       
       // Creates connection
       $conn = new mysqli($servername, $username, $password, $dbname);
       
       // Checks connection
       if ($conn->connect_error) {
           die("Connection failed: " . $conn->connect_error);
       }

       $months = array(
        'all' => 'All Months',
        '01' => 'January',
        '02' => 'February',
        '03' => 'March',
        '04' => 'April',
        '05' => 'May',
        '06' => 'June',
        '07' => 'July',
        '08' => 'August',
        '09' => 'September',
        '10' => 'October',
        '11' => 'November',
        '12' => 'December'
        );

        if (isset($_POST['selected_month'])) {
            $selectedMonth = $_POST['selected_month'];
          } else {
            $selectedMonth = 'all';
          }


        if(isset($_POST['submit'])) {
            $selectedMonth = $_POST['selected_month'];
        }

        echo '<div id="monthSelector">';
        echo '<form method="post" id="monthSelect">';
        echo '<select name="selected_month">';
        foreach ($months as $monthKey => $monthName) {
            $selected = '';
            if ($selectedMonth == $monthKey) {
            $selected = 'selected';
            }
            echo '<option value="' . $monthKey . '" ' . $selected . '>' . $monthName . '</option>';
        }
        echo '</select>';
        echo '<input type="submit" name="submit" value="Submit">';
        echo '</form>';
        echo '</div>';
        
        if($selectedMonth == 'all') {
            $sql = "SELECT * FROM BLOG";
        } else {
            $sql = "SELECT * FROM BLOG WHERE month = '$selectedMonth'";
        }  

        $result = $conn->query($sql);

        $posts = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $posts[] = $row;
            }
        } 

        function bubbleSortDescending(&$arr) {
            $n = count($arr);
            for ($i = 0; $i < $n - 1; $i++) {
                for ($j = 0; $j < $n - $i - 1; $j++) {
                    if ($arr[$j]['ID'] < $arr[$j + 1]['ID']) {
                        $temp = $arr[$j];
                        $arr[$j] = $arr[$j + 1];
                        $arr[$j + 1] = $temp;
                    }
                }
            }
        }

        bubbleSortDescending($posts);
        for ($i = 0; $i <count($posts); $i++) {
            $post = $posts[$i];
            echo '<div class="blog_post">';
            echo '<p class="time">' . $post["dateTime"] . '</p>';
            echo '<h4>' . $post["title"] . '</h4>';
            echo '<p>' . $post["post"] . '</p>';
            echo '</div>';
        }
        $conn->close();
        ?>
        <div>
        </div>
    </main>
</body>