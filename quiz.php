<!--
  This HTML structure is adapted from the Bootstrap 5.3 Album example:
  https://getbootstrap.com/docs/5.3/examples/album/
-->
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

        <main class="py-5 bg-body-tertiary">
            <div class="container">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                    <!-- English Quiz Card -->
                    <div class="col">
                        <div class="card shadow-sm h-100">
                        <img src="https://media.istockphoto.com/id/683574842/photo/exam.jpg?s=612x612&w=0&k=20&c=FPqiMU0CrZt32cCsNyUZs7YghiBuzvOLoBfdKbx5Bik=" class="card-img-top" alt="English Quiz">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">English Quiz</h5>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                            <a href="english-quiz-1.php" class="btn btn-primary">Start Quiz</a>
                            <span class="badge bg-secondary">Grade: </span>
                            </div>
                        </div>
                        </div>
                    </div>

                    <!-- French Quiz Card -->
                    <div class="col">
                        <div class="card shadow-sm h-100">
                        <img src="https://storage.letudiant.fr/mediatheque/letudiant/6/3/2538763-adobestock-176536940-766x438.jpeg" class="card-img-top" alt="French Quiz">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">French Quiz</h5>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                            <button class="btn btn-primary">Start Quiz</button>
                            <span class="badge bg-secondary">Grade: </span>
                            </div>
                        </div>
                        </div>
                    </div>

                    <!-- Spanish Quiz Card -->
                    <div class="col">
                        <div class="card shadow-sm h-100">
                        <img src="https://external-preview.redd.it/i-took-a-quiz-out-of-curiosity-of-how-many-spanish-words-i-v0-JQtRCA7xezUjgiyjSQKP8_PwweNXEKgeJ1EbbNK3Pr0.jpg?width=640&crop=smart&auto=webp&s=c59eac3bc0c0d7ea5101f08770123c33884b97b6" class="card-img-top" alt="Spanish Quiz">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Spanish Quiz</h5>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                            <button class="btn btn-primary">Start Quiz</button>
                            <span class="badge bg-secondary">Grade: </span>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>



