<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width", initial-scale="1.0">
        <title>Language Exchange</title>

        <!-- style sheets -->
        <link href="style/quiz.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </head>

    <body id="body">
        <!-- nav bar -->
        <?php include 'includes/header.php'; ?>

        <main id="page">
            <div class="quiz-menu">
                <!-- English Quiz -->
                <div class="quiz">
                    <h2 id="quiz-name">English Quiz</h2>
                    <img id="thumbnail" src="https://media.istockphoto.com/id/683574842/photo/exam.jpg?s=612x612&w=0&k=20&c=FPqiMU0CrZt32cCsNyUZs7YghiBuzvOLoBfdKbx5Bik=">
                    <div class="quiz-nav">
                        <button class="start-button">
                            <a class="quiz-button" href="english-quiz.php">Start Quiz</a>
                        </button>
                        <h3 id="grade">Grade:</h3>
                    </div>
                </div>

                <!-- French Quiz -->
                <div class="quiz">
                    <h2 id="quiz-name">French Quiz</h2>
                    <img id="thumbnail" src="https://storage.letudiant.fr/mediatheque/letudiant/6/3/2538763-adobestock-176536940-766x438.jpeg">
                    <div class="quiz-nav">
                        <button class="start-button">Start Quiz</button>
                        <h3 id="grade">Grade:</h3>
                    </div>
                </div>

                <!-- Spanish Quiz -->
                <div class="quiz">
                    <h2 id="quiz-name">Spanish Quiz</h2>
                    <img id="thumbnail" src="https://external-preview.redd.it/i-took-a-quiz-out-of-curiosity-of-how-many-spanish-words-i-v0-JQtRCA7xezUjgiyjSQKP8_PwweNXEKgeJ1EbbNK3Pr0.jpg?width=640&crop=smart&auto=webp&s=c59eac3bc0c0d7ea5101f08770123c33884b97b6">
                    <div class="quiz-nav">
                        <button class="start-button">Start Quiz</button>
                        <h3 id="grade">Grade:</h3>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>