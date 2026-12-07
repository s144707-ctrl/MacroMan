<?php

include("db.php");

// this page only handles the Add Food form
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: food-database.php");
    exit;
}

$name = trim($_POST["name"]);
$category = $_POST["category"];
$portion = trim($_POST["portion"]);
$calories = $_POST["calories"];
$protein = $_POST["protein"];
$carbs = $_POST["carbs"];
$fat = $_POST["fat"];

$pageTitle = "Add Food";
include("header.php");

// check the values again on the server
$valid = ($name != "" && $category != "" && $portion != "" &&
          is_numeric($calories) && is_numeric($protein) && is_numeric($carbs) && is_numeric($fat));

if (!$valid) {
    print("<div class='alert alert-danger'>Some fields are empty or not numbers. Please go back and try again.</div>");
} else {
    $safeName = mysqli_real_escape_string($conn, $name);
    $safeCategory = mysqli_real_escape_string($conn, $category);
    $safePortion = mysqli_real_escape_string($conn, $portion);

    $sql = "INSERT INTO foods(name, category, `portion`, calories, protein, carbs, fat)
            VALUES ('$safeName', '$safeCategory', '$safePortion', $calories, $protein, $carbs, $fat)";

    try {
        mysqli_query($conn, $sql);

        print("<div class='alert alert-success'>" . htmlspecialchars($name) . " was added to the Food Database.</div>");
        print("<div class='table-responsive'>");
        print("<table class='table table-bordered align-middle'>");
        print("<tr class='table-dark'><th>Name</th><th>Category</th><th>Portion</th>");
        print("<th>Calories</th><th>Protein (g)</th><th>Carbs (g)</th><th>Fat (g)</th></tr>");
        print("<tr><td>" . htmlspecialchars($name) . "</td>");
        print("<td>" . htmlspecialchars($category) . "</td>");
        print("<td>" . htmlspecialchars($portion) . "</td>");
        print("<td>$calories</td><td>$protein</td><td>$carbs</td><td>$fat</td></tr>");
        print("</table>");
        print("</div>");
    } catch (mysqli_sql_exception $e) {
        // the name column is unique so a repeated food gives an error
        print("<div class='alert alert-danger'>Could not add the food. Is " . htmlspecialchars($name) . " already in the database?</div>");
    }
}

mysqli_close($conn);

print("<a href='food-database.php' class='btn btn-danger'>Back to Food Database</a>");

include("footer.php");

?>
