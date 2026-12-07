<?php

include("db.php");

// this page only handles the Log Food form
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: log-food.php");
    exit;
}

$logDate = $_POST["log_date"];
$mealType = ucfirst($_POST["meal_type"]);
$foodId = $_POST["food_id"];
$servings = $_POST["servings"];

$pageTitle = "Log Food";
include("header.php");

// check the values again on the server
$valid = ($logDate != "" && $mealType != "" && is_numeric($foodId) && is_numeric($servings) && $servings > 0);

if (!$valid) {
    print("<div class='alert alert-danger'>Some fields are empty or not valid. Please go back and try again.</div>");
} else {
    // read the food from the foods table
    $result = mysqli_query($conn, "SELECT * FROM foods WHERE food_id = $foodId");

    if (mysqli_num_rows($result) == 0) {
        print("<div class='alert alert-danger'>That food was not found in the database.</div>");
    } else {
        $food = mysqli_fetch_assoc($result);

        // macros of this meal = food values x portions
        $calories = round($food["calories"] * $servings);
        $protein = round($food["protein"] * $servings);
        $carbs = round($food["carbs"] * $servings);
        $fat = round($food["fat"] * $servings);

        print("<div class='alert alert-success'>" . htmlspecialchars($mealType) . " received for " . htmlspecialchars($logDate) . ".</div>");
        print("<div class='table-responsive'>");
        print("<table class='table table-bordered align-middle'>");
        print("<tr class='table-dark'><th>Date</th><th>Meal</th><th>Food</th><th>Portions</th>");
        print("<th>Calories</th><th>Protein (g)</th><th>Carbs (g)</th><th>Fat (g)</th></tr>");
        print("<tr><td>" . htmlspecialchars($logDate) . "</td><td>" . htmlspecialchars($mealType) . "</td>");
        print("<td>" . htmlspecialchars($food["name"]) . "</td><td>" . (float)$servings . "</td>");
        print("<td>$calories</td><td>$protein</td><td>$carbs</td><td>$fat</td></tr>");
        print("</table>");
        print("</div>");
    }
}

mysqli_close($conn);

print("<a href='log-food.php' class='btn btn-danger me-2'>Log another meal</a>");
print("<a href='dashboard.html' class='btn btn-outline-secondary'>Go to Dashboard</a>");

include("footer.php");

?>
