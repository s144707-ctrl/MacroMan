<?php

include("db.php");

// this page only handles the Add Day form
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: progress.php");
    exit;
}

$logDate = $_POST["log_date"];
$calories = $_POST["calories"];
$protein = $_POST["protein"];
$carbs = $_POST["carbs"];
$fat = $_POST["fat"];

$pageTitle = "Add Day";
include("header.php");

// check the values again on the server
$valid = (strtotime($logDate) !== false && $logDate != "" &&
          is_numeric($calories) && is_numeric($protein) && is_numeric($carbs) && is_numeric($fat));

if (!$valid) {
    print("<div class='alert alert-danger'>Some fields are empty or not valid. Please go back and try again.</div>");
} else {
    // the weekday name is worked out from the date
    $day = date("l", strtotime($logDate));
    $safeDate = mysqli_real_escape_string($conn, $logDate);

    $sql = "INSERT INTO day_logs(day, log_date, calories, protein, carbs, fat)
            VALUES ('$day', '$safeDate', $calories, $protein, $carbs, $fat)";

    try {
        mysqli_query($conn, $sql);

        print("<div class='alert alert-success'>$day, " . date("j M Y", strtotime($logDate)) . " was added to your history.</div>");
        print("<div class='table-responsive'>");
        print("<table class='table table-bordered align-middle'>");
        print("<tr class='table-dark'><th>Day</th><th>Date</th><th>Calories</th><th>Protein (g)</th><th>Carbs (g)</th><th>Fat (g)</th></tr>");
        print("<tr><td>$day</td><td>" . date("j M Y", strtotime($logDate)) . "</td>");
        print("<td>$calories</td><td>$protein</td><td>$carbs</td><td>$fat</td></tr>");
        print("</table>");
        print("</div>");
    } catch (mysqli_sql_exception $e) {
        // the log_date column is unique so a repeated date gives an error
        print("<div class='alert alert-danger'>Could not add the day. Is that date already in your history?</div>");
    }
}

mysqli_close($conn);

print("<a href='progress.php' class='btn btn-danger'>Back to Progress</a>");

include("footer.php");

?>
