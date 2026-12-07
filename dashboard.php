<?php

include("db.php");

// daily goal targets for calories protein carbs and fat
$goalCalories = 2200;
$goalProtein = 138;
$goalCarbs = 248;
$goalFat = 73;

// the latest logged day up to today is shown (days in the future are ignored)
$sql = "SELECT * FROM day_logs WHERE log_date <= CURDATE() ORDER BY log_date DESC LIMIT 1";
$result = mysqli_query($conn, $sql);

$hasDay = (mysqli_num_rows($result) > 0);

if ($hasDay) {
    $today = mysqli_fetch_assoc($result);
    $logId = $today["log_id"];
    $eatenCalories = $today["calories"];
    $eatenProtein = $today["protein"];
    $eatenCarbs = $today["carbs"];
    $eatenFat = $today["fat"];
    $dateText = date("l, j F Y", strtotime($today["log_date"]));
} else {
    $logId = 0;
    $eatenCalories = 0;
    $eatenProtein = 0;
    $eatenCarbs = 0;
    $eatenFat = 0;
    $dateText = "No day logged yet";
}

// what is left of each goal (never below zero)
$leftCalories = max(0, $goalCalories - $eatenCalories);
$leftProtein = max(0, $goalProtein - $eatenProtein);
$leftCarbs = max(0, $goalCarbs - $eatenCarbs);
$leftFat = max(0, $goalFat - $eatenFat);

// meals of that day joined with the foods table
$sql = "SELECT m.meal_type, m.servings, f.name, f.portion, f.calories, f.protein, f.carbs, f.fat
        FROM meals m JOIN foods f ON m.food_id = f.food_id
        WHERE m.log_id = $logId
        ORDER BY FIELD(m.meal_type, 'Breakfast', 'Lunch', 'Snack', 'Dinner'), m.meal_id";
$result = mysqli_query($conn, $sql);

$meals = array();
$mealCount = array();   // number of foods in each meal, used for the rowspan

while ($row = mysqli_fetch_assoc($result)) {
    $meals[] = $row;

    if (isset($mealCount[$row["meal_type"]]))
        $mealCount[$row["meal_type"]]++;
    else
        $mealCount[$row["meal_type"]] = 1;
}

mysqli_close($conn);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>MacrOman | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />

    <script>
        // food eaten today and the daily goal for calories protein carbs and fats
        var eaten = [<?php echo $eatenCalories . ", " . $eatenProtein . ", " . $eatenCarbs . ", " . $eatenFat; ?>];
        var goals = [<?php echo $goalCalories . ", " . $goalProtein . ", " . $goalCarbs . ", " . $goalFat; ?>];
        var barIds = ["calBar", "proteinBar", "carbBar", "fatBar"];

        // runs when the page loads (body onload)
        // works out the percent of each goal and sets the width and text of each progress bar
        function showGoalBars() {
            for (var i = 0; i < barIds.length; i++) {
                var percent = Math.round(eaten[i] / goals[i] * 100);
                var bar = document.getElementById(barIds[i]);
                bar.style.width = percent + "%";
                bar.innerHTML = percent + "%";
            }
        }
    </script>
</head>
<body class="d-flex flex-column min-vh-100" onload="showGoalBars()">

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
                    <li class="nav-item"><a class="nav-link text-nowrap active" aria-current="page" href="dashboard.php">Dashboard</a></li>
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
        <h1 class="display-5 fw-bold">Today&rsquo;s Dashboard</h1>
        <p class="lead"><?php echo $dateText; ?> &mdash; here is how today compares with your daily goals.</p>

        <!-- four summary cards: values come from the latest row of the day_logs table -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card text-white bg-danger text-center h-100">
                    <div class="card-body">
                        <p class="h3 fw-bold mb-0"><?php echo number_format($eatenCalories); ?></p>
                        <p class="mb-0">of <?php echo number_format($goalCalories); ?> kcal</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card text-white bg-dark text-center h-100">
                    <div class="card-body">
                        <p class="h3 fw-bold mb-0"><?php echo $eatenProtein; ?> g</p>
                        <p class="mb-0">of <?php echo $goalProtein; ?> g protein</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card text-white bg-danger text-center h-100">
                    <div class="card-body">
                        <p class="h3 fw-bold mb-0"><?php echo $eatenCarbs; ?> g</p>
                        <p class="mb-0">of <?php echo $goalCarbs; ?> g carbs</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card text-white bg-dark text-center h-100">
                    <div class="card-body">
                        <p class="h3 fw-bold mb-0"><?php echo $eatenFat; ?> g</p>
                        <p class="mb-0">of <?php echo $goalFat; ?> g fat</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- progress bars, the widths are set by showGoalBars -->
        <h2 class="text-danger">Goal progress</h2>
        <p>Each bar shows the share of today&rsquo;s target you have already eaten.</p>
        <div class="row g-3 mb-5">
            <div class="col-md-6">
                <p class="mb-1 fw-bold">Calories</p>
                <div class="progress"><div id="calBar" class="progress-bar bg-danger"></div></div>
            </div>
            <div class="col-md-6">
                <p class="mb-1 fw-bold">Protein</p>
                <div class="progress"><div id="proteinBar" class="progress-bar bg-dark"></div></div>
            </div>
            <div class="col-md-6">
                <p class="mb-1 fw-bold">Carbohydrates</p>
                <div class="progress"><div id="carbBar" class="progress-bar bg-danger"></div></div>
            </div>
            <div class="col-md-6">
                <p class="mb-1 fw-bold">Fats</p>
                <div class="progress"><div id="fatBar" class="progress-bar bg-dark"></div></div>
            </div>
        </div>

        <!-- meals table -->
        <h2 class="text-danger">Meals eaten today</h2>
        <p>Your logged meals, grouped by mealtime (read from the meals and foods tables).</p>
        <div class="table-responsive mb-5">
            <table class="table table-striped table-hover table-bordered align-middle">
                <caption>Values per portion eaten</caption>
                <thead class="table-dark">
                    <tr>
                        <th>Meal</th>
                        <th>Food</th>
                        <th>Portion</th>
                        <th class="text-end">kcal</th>
                        <th class="text-end">Protein (g)</th>
                        <th class="text-end">Carbs (g)</th>
                        <th class="text-end">Fat (g)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (count($meals) == 0) {
                        print("<tr><td colspan='7' class='text-center text-muted py-3'>No meals are linked to this day.</td></tr>");
                    }

                    // the meal name is printed once for each group of foods
                    $lastMeal = "";

                    foreach ($meals as $m) {
                        print("<tr>");

                        if ($m["meal_type"] != $lastMeal) {
                            print("<td class='fw-bold' rowspan='" . $mealCount[$m["meal_type"]] . "'>" . $m["meal_type"] . "</td>");
                            $lastMeal = $m["meal_type"];
                        }

                        print("<td>" . htmlspecialchars($m["name"]) . "</td>");

                        // show the number of portions when it is not 1
                        if ($m["servings"] == 1)
                            print("<td>" . htmlspecialchars($m["portion"]) . "</td>");
                        else
                            print("<td>" . (float)$m["servings"] . " x " . htmlspecialchars($m["portion"]) . "</td>");

                        print("<td class='text-end'>" . number_format(round($m["calories"] * $m["servings"])) . "</td>");
                        print("<td class='text-end'>" . round($m["protein"] * $m["servings"]) . "</td>");
                        print("<td class='text-end'>" . round($m["carbs"] * $m["servings"]) . "</td>");
                        print("<td class='text-end'>" . round($m["fat"] * $m["servings"]) . "</td>");
                        print("</tr>");
                    }
                    ?>
                </tbody>
                <tfoot class="fw-bold">
                    <tr class="table-danger">
                        <td colspan="3">Total eaten</td>
                        <td class="text-end"><?php echo number_format($eatenCalories); ?></td>
                        <td class="text-end"><?php echo $eatenProtein; ?></td>
                        <td class="text-end"><?php echo $eatenCarbs; ?></td>
                        <td class="text-end"><?php echo $eatenFat; ?></td>
                    </tr>
                    <tr>
                        <td colspan="3">Daily goal</td>
                        <td class="text-end"><?php echo number_format($goalCalories); ?></td>
                        <td class="text-end"><?php echo $goalProtein; ?></td>
                        <td class="text-end"><?php echo $goalCarbs; ?></td>
                        <td class="text-end"><?php echo $goalFat; ?></td>
                    </tr>
                    <tr class="table-secondary">
                        <td colspan="3">Remaining</td>
                        <td class="text-end"><?php echo number_format($leftCalories); ?></td>
                        <td class="text-end"><?php echo $leftProtein; ?></td>
                        <td class="text-end"><?php echo $leftCarbs; ?></td>
                        <td class="text-end"><?php echo $leftFat; ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <h2 class="text-danger">What next?</h2>
        <ul class="list-group mb-4">
            <li class="list-group-item">Add your next meal on the <a href="log-food.php">Log Food</a> page</li>
            <li class="list-group-item">Look up a dish in the <a href="food-database.php">Food Database</a></li>
            <li class="list-group-item">See your whole week on the <a href="progress.php">Progress</a> page</li>
        </ul>

        <div class="alert alert-danger">
            You still have <strong><?php echo $leftProtein; ?> g of protein</strong> left today. Want to change your targets?
            Visit <a href="goals.html" class="alert-link">Goals &amp; Profile</a>.
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3">
        &copy; 2026 MacrOman &mdash; Team Prospects | COMP3700, Sultan Qaboos University
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
