<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>MacrOman | <?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- same navbar as the Part 3 pages, shared by all PHP pages with include -->
    <nav class="navbar navbar-expand-xl navbar-dark bg-dark">
        <div class="container-fluid px-lg-4">
            <a class="navbar-brand d-flex align-items-center" href="index.html">
                <img src="images/Logo.png" alt="MacrOman logo" width="40" class="me-2" />
                MacrOman
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-xl-center">
                    <li class="nav-item"><a class="nav-link text-nowrap" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="dashboard.html">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="log-food.php">Log Food</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="food-database.php">Food Database</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="progress.php">Progress</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="goals.html">Goals &amp; Profile</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="calculate.html">Calculator</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="questionnaire.html">Feedback</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="funpage.html">Fun</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="about.html">About Us</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="contact.html">Contact</a></li>
                    <li class="nav-item"><a class="btn btn-danger btn-sm ms-xl-2" href="register.html">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
