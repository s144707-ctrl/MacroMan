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
$valid = ($logDate != "" && strtotime($logDate) !== false && $mealType != "" &&
          is_numeric($foodId) && is_numeric($servings) && $servings > 0);

if (!$valid) {
    print("<div class='alert alert-danger'>Some fields are empty or not valid. Please go back and try again.</div>");
} else {
    $safeDate = mysqli_real_escape_string($conn, $logDate);
    $safeMeal = mysqli_real_escape_string($conn, $mealType);

    // 1- read the food from the foods table
    $result = mysqli_query($conn, "SELECT * FROM foods WHERE food_id = $foodId");

    if (mysqli_num_rows($result) == 0) {
        print("<div class='alert alert-danger'>That food was not found in the database.</div>");
    } else {
        $food = mysqli_fetch_assoc($result);

        // macros of this meal = food values x portions
        $addCal = round($food["calories"] * $servings);
        $addPro = round($food["protein"] * $servings);
        $addCarb = round($food["carbs"] * $servings);
        $addFat = round($food["fat"] * $servings);

        try {
            // 2- find the day, or create it when this date is new
            $result = mysqli_query($conn, "SELECT log_id FROM day_logs WHERE log_date = '$safeDate'");

            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $logId = $row["log_id"];

                $sql = "UPDATE day_logs SET calories = calories + $addCal, protein = protein + $addPro,
                        carbs = carbs + $addCarb, fat = fat + $addFat WHERE log_id = $logId";
                mysqli_query($conn, $sql);
            } else {
                $dayName = date("l", strtotime($logDate));
                $sql = "INSERT INTO day_logs(day, log_date, calories, protein, carbs, fat)
                        VALUES ('$dayName', '$safeDate', $addCal, $addPro, $addCarb, $addFat)";
                mysqli_query($conn, $sql);
                $logId = mysqli_insert_id($conn);
            }

            // 3- add the meal (the same food in the same meal adds to the portions)
            $sql = "INSERT INTO meals(log_id, meal_type, food_id, servings)
                    VALUES ($logId, '$safeMeal', $foodId, $servings)
                    ON DUPLICATE KEY UPDATE servings = servings + $servings";
            mysqli_query($conn, $sql);

            print("<div class='alert alert-success'>" . (float)$servings . " x " . htmlspecialchars($food["name"]) .
                  " was added to " . htmlspecialchars($mealType) . " on " . date("j M Y", strtotime($logDate)) . ".</div>");
            print("<div class='table-responsive'>");
            print("<table class='table table-bordered align-middle'>");
            print("<tr class='table-dark'><th>Food</th><th>Meal</th><th>Portions</th>");
            print("<th>Calories</th><th>Protein (g)</th><th>Carbs (g)</th><th>Fat (g)</th></tr>");
            print("<tr><td>" . htmlspecialchars($food["name"]) . "</td><td>" . htmlspecialchars($mealType) . "</td>");
            print("<td>" . (float)$servings . "</td><td>$addCal</td><td>$addPro</td><td>$addCarb</td><td>$addFat</td></tr>");
            print("</table>");
            print("</div>");
            print("<p class='text-muted'>The day totals in your history were updated. The Dashboard shows your latest logged day.</p>");
        } catch (mysqli_sql_exception $e) {
            print("<div class='alert alert-danger'>Could not log the meal. Please try again.</div>");
        }
    }
}

mysqli_close($conn);

print("<a href='log-food.php' class='btn btn-danger me-2'>Log another meal</a>");
print("<a href='dashboard.php' class='btn btn-outline-secondary'>Go to Dashboard</a>");

include("footer.php");

?>
