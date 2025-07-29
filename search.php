<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Language Exchange</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

    <?php include 'header.php'; ?>

    <!-- Search Form -->
    <div class="container my-4">
        <form class="row g-3" method="GET" action="index.php">
            <div class="col-md-3">
                <label class="form-label">Native Language</label>
                <select class="form-select" name="native_language">
                <option selected disabled>Select...</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Target Language</label>
                <select class="form-select" name="target_language">
                <option selected disabled>Select...</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Available Time</label>
                <input type="text" class="form-control" name="time" placeholder="e.g. Weekends">
            </div>
            <div class="col-md-3 align-self-end">
                <button type="submit" class="btn btn-primary w-100">Search Partner</button>
            </div>
        </form>
    </div>

    <!-- Matching Results Placeholder -->
    <div class="container mb-5">
        <h4 class="mb-3">Matching Partners</h4>
        <ul class="list-group">
            <!-- Results will be populated here dynamically via PHP -->
        </ul>
    </div>

</body>
</html>
