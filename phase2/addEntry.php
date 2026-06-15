<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
    <!-- Styles -->
    <link rel="reset" href="css/reset.css">
    <!-- <link rel="stylesheet" href="css/index.css"> -->
    <link rel="stylesheet" href="css/post.css">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Mono:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&family=Pacifico&display=swap" rel="stylesheet">
    <!-- Scripts -->
    <script src="addEntry.js" defer></script>
</head>
<body>
    <main>
        <div id="login_container">
            <div id="title">
                <h1 id="welcome">Welcome User</h1>
                <h1>New Blog Post</h1>
            </div>
            <div>
                <form id="blogForm" method="post" action="addPost.php">  
                    <div id="blog_entry">
                        <input type="text" id="blog_title" name="blog_title" placeholder="Title" required>
                        <textarea id="blog_content" name="blog_content" placeholder="Enter your text here" required></textarea>
                    </div>
                    <div id="button_row">
                        <div class="button">
                            <button type="button" id="previewButton">Preview</button>
                        </div>
                        <div class="button">
                            <button type="submit" id="postButton">Post</button>
                        </div>
                        <div class="button">
                            <button id="clearButton">Clear</button>
                        </div>
                    </div>
                    <div class="button">
                        <a type="button" id="enter_button" href="viewBlog.php">Go to Blog</a>
                    </div>
                </form>
            </div>
            <div id="preview_content"></div>
            <div id="preview_button"></div>
        </div>
    </main>
</body>