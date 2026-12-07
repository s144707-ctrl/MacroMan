<?php

include("db.php");

// this page only handles the Delete buttons of the Food Database table
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: food-database.php");
    exit;
}

$foodId = $_POST["food_id"];

$pageTitle = "Delete Food";
include("header.php");

if (!is_numeric($foodId)) {
    print("<div class='alert alert-danger'>Invalid food id.</div>");
} else {
    // read the name first so the message can show it
    $result = mysqli_query($conn, "SELECT name FROM foods WHERE food_id = $foodId");

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $name = $row["name"];

        $sql = "DELETE FROM foods WHERE food_id = $foodId";
        mysqli_query($conn, $sql);

        print("<div class='alert alert-success'>" . htmlspecialchars($name) . " was deleted from the Food Database.</div>");
        print("<p class='text-muted'>SQL: $sql</p>");
    } else {
        print("<div class='alert alert-warning'>That food was not found. It may already be deleted.</div>");
    }
}

mysqli_close($conn);

print("<a href='food-database.php' class='btn btn-danger'>Back to Food Database</a>");

include("footer.php");

?>
