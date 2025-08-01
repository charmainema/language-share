<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width", initial-scale="1.0">
        <title>Language Exchange</title>

        <!-- style sheets -->
        <link href="style/english-quiz-1.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </head>

    <body>
        <!-- nav bar -->
        <?php include 'includes/header.php'; ?>

        <main id="page">
            <div class="question-box">
                <h3 id="question-number">Question 1: Select the correct option.</h3>
                <h4>The object in this picture is a(n):</h4>
                <img class="thumbnail" src="https://t4.ftcdn.net/jpg/00/59/96/75/360_F_59967553_9g2bvhTZf18zCmEVWcKigEoevGzFqXzq.jpg">
                <div class="checkbox-question">
                    <input type="checkbox">Grape</input>
                    <input type="checkbox">Pencil</input>
                    <input type="checkbox">Apple</input>
                    <input type="checkbox">Watermelon</input>
                </div>
                <a href="english-quiz.php" class="btn btn-primary next-button">Next</a>
            </div>
        </main>
    </body>
</html>