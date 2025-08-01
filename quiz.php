<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width", initial-scale="1.0">
        <title>Language Exchange</title>

        <!-- style sheets -->
        <link href="style/quiz-style.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </head>

    <body id="body">
        <?php include 'includes/header.php'; ?>
        <main id="page">
            <div class="quiz-menu">
                <!-- English Quiz -->
                <div class="quiz">
                    <h2 id="quiz-name">English Quiz</h2>
                    <img id="thumbnail" src="https://media.istockphoto.com/id/683574842/photo/exam.jpg?s=612x612&w=0&k=20&c=FPqiMU0CrZt32cCsNyUZs7YghiBuzvOLoBfdKbx5Bik=">
                    <div class="quiz-nav">
                        <button class="start-button">Start Quiz</button>
                        <h3 id="grade">Grade:</h3>
                    </div>
                </div>

                <!-- French Quiz -->
                <div class="quiz">
                    <h2 id="quiz-name">French Quiz</h2>
                    <div class="quiz-nav">
                        <button class="start-button">Start Quiz</button>
                        <h3 id="grade">Grade:</h3>
                    </div>
                </div>

                <!-- Spanish Quiz -->
                <div class="quiz">
                    <h2 id="quiz-name">Spanish Quiz</h2>
                    <div class="quiz-nav">
                        <button class="start-button">Start Quiz</button>
                        <h3 id="grade">Grade:</h3>
                    </div>
                </div>
            </div>
        </main>
        
    </body>
</html>