<?php

include("db.php");

// goal targets (same values as the Dashboard page)
$goalCalories = 2200;
$goalProtein = 138;
$minCalories = $goalCalories * 0.95;   // a day meets the goal at 95% of the target or more

// function that loops over the days and prints the whole XHTML table
function displayDayLogs($days, $minCalories) {
    print("<table class='table table-striped table-hover table-bordered align-middle caption-top'>");
    print("<caption>Nutritional intake per logged day</caption>");
    print("<thead class='table-dark'><tr>");
    print("<th>Day</th><th>Date</th>");
    print("<th class='text-end'>Calories (kcal)</th><th class='text-end'>Protein (g)</th>");
    print("<th class='text-end'>Carbs (g)</th><th class='text-end'>Fat (g)</th><th>Status</th>");
    print("</tr></thead>");
    print("<tbody>");

    if (count($days) == 0) {
        print("<tr><td colspan='7' class='text-center text-muted py-3'>No days match your search.</td></tr>");
    }

    foreach ($days as $d) {
        print("<tr>");
        print("<td>" . htmlspecialchars($d["day"]) . "</td>");
        print("<td>" . date("j M Y", strtotime($d["log_date"])) . "</td>");
        print("<td class='text-end'>" . number_format($d["calories"]) . "</td>");
        print("<td class='text-end'>" . $d["protein"] . "</td>");
        print("<td class='text-end'>" . $d["carbs"] . "</td>");
        print("<td class='text-end'>" . $d["fat"] . "</td>");

        // status badge: Met when calories reach the target
        if ($d["calories"] >= $minCalories)
            print("<td><span class='badge text-bg-success'>Met</span></td>");
        else
            print("<td><span class='badge text-bg-secondary'>Under</span></td>");

        print("</tr>");
    }

    print("</tbody>");
    print("<tfoot class='table-danger fw-bold'><tr>");
    print("<td colspan='2'>Daily Goal Target</td>");
    print("<td class='text-end'>2,200</td><td class='text-end'>138</td>");
    print("<td class='text-end'>248</td><td class='text-end'>73</td><td></td>");
    print("</tr></tfoot>");
    print("</table>");
}

// values from the search form (empty when the page is first opened)
$searchDay = "";
$searchStatus = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $searchDay = trim($_POST["day"]);
    $searchStatus = $_POST["status"];
}

// build the search query
$safeDay = mysqli_real_escape_string($conn, $searchDay);
$sql = "SELECT * FROM day_logs WHERE day LIKE '%$safeDay%'";

if ($searchStatus == "met")
    $sql .= " AND calories >= $minCalories";
else if ($searchStatus == "under")
    $sql .= " AND calories < $minCalories";


$days = array();
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $days[] = $row;
}

// averages of ALL logged days for the summary cards
$totalCalories = 0;
$totalProtein = 0;
$totalCarbs = 0;
$totalFat = 0;
$dayCount = 0;

$result = mysqli_query($conn, "SELECT * FROM day_logs");

while ($row = mysqli_fetch_assoc($result)) {
    $totalCalories += $row["calories"];
    $totalProtein += $row["protein"];
    $totalCarbs += $row["carbs"];
    $totalFat += $row["fat"];
    $dayCount++;
}

if ($dayCount > 0) {
    $avgCalories = round($totalCalories / $dayCount);
    $avgProtein = round($totalProtein / $dayCount);
    $avgCarbs = round($totalCarbs / $dayCount);
    $avgFat = round($totalFat / $dayCount);
} else {
    $avgCalories = 0;
    $avgProtein = 0;
    $avgCarbs = 0;
    $avgFat = 0;
}

// adherence = average as a percent of the goal, capped at 100
$calorieAdherence = min(100, round($avgCalories / $goalCalories * 100));
$proteinAdherence = min(100, round($avgProtein / $goalProtein * 100));

mysqli_close($conn);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>MacrOman | Progress</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Responsive Bootstrap navbar: full menu on large screens, hamburger on small screens -->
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
                    <li class="nav-item"><a class="nav-link text-nowrap active" aria-current="page" href="progress.php">Progress</a></li>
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
        <h1 class="display-5 fw-bold">Weekly Progress</h1>
        <p class="lead">
            Track your weekly averages and stay consistent with your nutritional targets.
        </p>

        <!-- Summary cards: averages are calculated in PHP from the day_logs table -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card text-white bg-danger text-center h-100">
                    <div class="card-body">
                        <p class="h3 fw-bold mb-0"><?php echo number_format($avgCalories); ?></p>
                        <p class="mb-0">Avg kcal / day</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card text-white bg-dark text-center h-100">
                    <div class="card-body">
                        <p class="h3 fw-bold mb-0"><?php echo $avgProtein; ?> g</p>
                        <p class="mb-0">Avg Protein / day</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card text-white bg-success text-center h-100">
                    <div class="card-body">
                        <p class="h3 fw-bold mb-0"><?php echo $avgCarbs; ?> g</p>
                        <p class="mb-0">Avg Carbs / day</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card text-white bg-secondary text-center h-100">
                    <div class="card-body">
                        <p class="h3 fw-bold mb-0"><?php echo $avgFat; ?> g</p>
                        <p class="mb-0">Avg Fat / day</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search (filter) form -->
        <form id="daySearchForm" method="post" action="progress.php" class="row g-2 align-items-end mb-3">
            <div class="col-sm-5 col-lg-4">
                <label for="daySearch" class="form-label">Search day</label>
                <input type="text" class="form-control" id="daySearch" name="day" value="<?php echo htmlspecialchars($searchDay); ?>" placeholder="e.g. Monday" />
            </div>
            <div class="col-sm-4 col-lg-3">
                <label for="statusFilter" class="form-label">Calorie goal</label>
                <select class="form-select" id="statusFilter" name="status">
                    <option value="">All days</option>
                    <option value="met"<?php if ($searchStatus == "met") echo " selected"; ?>>Met goal</option>
                    <option value="under"<?php if ($searchStatus == "under") echo " selected"; ?>>Under goal</option>
                </select>
            </div>
            <div class="col-sm-3 col-lg-5 d-flex gap-2">
                <button type="submit" class="btn btn-danger">Search</button>
                <a href="progress.php" class="btn btn-outline-secondary">Show all</a>
            </div>
        </form>

        <!-- table filled by the PHP function displayDayLogs() from the day_logs table -->
        <h2 class="h3">Macro History</h2>
        <div class="table-responsive mb-4">
            <?php displayDayLogs($days, $minCalories); ?>
        </div>

        <div class="row g-4 mb-4">
            <!-- Add Day form: sends the data to add_day.php which inserts it into MySQL -->
            <div class="col-lg-7">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-danger text-white fw-semibold">Add a Day</div>
                    <div class="card-body">
                        <form id="addDayForm" method="post" action="add_day.php" class="needs-validation" novalidate>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="logDate" class="form-label">Date</label>
                                    <input type="date" class="form-control" id="logDate" name="log_date" required />
                                    <div class="invalid-feedback">Please choose a date.</div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="logCalories" class="form-label">Calories</label>
                                    <input type="number" class="form-control" id="logCalories" name="calories" min="0" max="10000" required />
                                    <div class="invalid-feedback">0 &ndash; 10000</div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="logProtein" class="form-label">Protein (g)</label>
                                    <input type="number" class="form-control" id="logProtein" name="protein" min="0" max="500" required />
                                    <div class="invalid-feedback">0 &ndash; 500</div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="logCarbs" class="form-label">Carbs (g)</label>
                                    <input type="number" class="form-control" id="logCarbs" name="carbs" min="0" max="1000" required />
                                    <div class="invalid-feedback">0 &ndash; 1000</div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="logFat" class="form-label">Fat (g)</label>
                                    <input type="number" class="form-control" id="logFat" name="fat" min="0" max="500" required />
                                    <div class="invalid-feedback">0 &ndash; 500</div>
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <button type="submit" class="btn btn-danger">Add Day</button>
                                <button type="reset" class="btn btn-outline-secondary">Clear</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Goal adherence: <progress> values are calculated in PHP -->
            <div class="col-lg-5">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-dark text-white fw-semibold">Weekly Goal Adherence</div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <label for="calorieAdherence">Calorie target</label>
                            <span class="fw-bold"><?php echo $calorieAdherence; ?>%</span>
                        </div>
                        <progress id="calorieAdherence" class="w-100 mb-3" max="100" value="<?php echo $calorieAdherence; ?>"></progress>

                        <div class="d-flex justify-content-between">
                            <label for="proteinAdherence">Protein target</label>
                            <span class="fw-bold"><?php echo $proteinAdherence; ?>%</span>
                        </div>
                        <progress id="proteinAdherence" class="w-100 mb-3" max="100" value="<?php echo $proteinAdherence; ?>"></progress>

                        <p class="small text-muted mb-0">Based on the average of all logged days.</p>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-muted">
            Want to adjust your weekly targets? Head over to <a href="goals.html" class="link-danger">Goals &amp; Profile</a>.
        </p>
    </main>

    <footer class="bg-dark text-white text-center py-3">
        &copy; 2026 MacrOman &mdash; Team Prospects | COMP3700, Sultan Qaboos University
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Bootstrap validation: stop the form from being sent if a field is invalid
        var dayForm = document.getElementById("addDayForm");

        dayForm.addEventListener("submit", function (event) {
            if (!dayForm.checkValidity()) {
                event.preventDefault();
            }
            dayForm.classList.add("was-validated");
        });
    </script>
</body>
</html>
