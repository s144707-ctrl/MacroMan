<?php
// Goals & Profile form handler
// 1- shows the data posted from goals.html in an XHTML table
// 2- uses a SELECT query on the day_logs table to compare the new targets
//    with what the user really ate in the logged days

$pageTitle = "Your Goals";
include("header.php");
include("db.php");

// read a text value from the form safely (empty text when the field is missing)
function getValue($fieldName) {
    if (isset($_POST[$fieldName]))
        return htmlspecialchars(trim($_POST[$fieldName]));
    return "";
}

// readable names for the drop-down codes
$activityNames = array(
    "sedentary" => "Little or no exercise",
    "light"     => "Light: 1-3 days a week",
    "moderate"  => "Moderate: 3-5 days a week",
    "active"    => "Very active: 6-7 days a week"
);
$goalNames = array(
    "lose"     => "Lose weight",
    "maintain" => "Maintain weight",
    "gain"     => "Gain muscle"
);

// the page only works when the form was submitted with POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    print("<div class='alert alert-warning'>No data received. Please fill in the <a href='goals.html' class='alert-link'>Goals form</a> first.</div>");
    include("footer.php");
    exit();
}

$userId = getValue("user_id");
$age = getValue("age");
$height = getValue("height_cm");
$weight = getValue("weight_kg");
$activity = getValue("activity_level");
$goal = getValue("goal_type");
$calories = (int) getValue("daily_calories");
$proteinPct = (int) getValue("protein_percent");
$carbsPct = (int) getValue("carbs_percent");
$fatPct = (int) getValue("fat_percent");
$notes = getValue("diet_notes");

$activityText = isset($activityNames[$activity]) ? $activityNames[$activity] : $activity;
$goalText = isset($goalNames[$goal]) ? $goalNames[$goal] : $goal;

// uploaded photo: only the file name is shown
$photo = "No photo uploaded";
if (isset($_FILES["profile_photo"]) && $_FILES["profile_photo"]["name"] != "")
    $photo = htmlspecialchars($_FILES["profile_photo"]["name"]);

// convert the % of calories into grams per day
// protein and carbs = 4 kcal per gram, fat = 9 kcal per gram
$proteinGrams = round($calories * $proteinPct / 100 / 4);
$carbsGrams = round($calories * $carbsPct / 100 / 4);
$fatGrams = round($calories * $fatPct / 100 / 9);

// BMI = weight (kg) / height (m) squared
$bmi = "";
if ($height > 0)
    $bmi = round($weight / (($height / 100) * ($height / 100)), 1);
?>

<h1 class="display-5 fw-bold">Your Goals Were Saved</h1>
<p class="lead mb-4">Here is a summary of the profile and daily targets you submitted.</p>

<div class="row g-4 mb-4">

    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body p-4">
                <h2 class="h4 text-danger mb-3">Your Profile</h2>
                <table class="table table-striped table-bordered align-middle mb-0">
                    <tbody>
                        <tr><th scope="row">User ID</th><td><?php echo $userId; ?></td></tr>
                        <tr><th scope="row">Profile photo</th><td><?php echo $photo; ?></td></tr>
                        <tr><th scope="row">Age</th><td><?php echo $age; ?> years</td></tr>
                        <tr><th scope="row">Height</th><td><?php echo $height; ?> cm</td></tr>
                        <tr><th scope="row">Weight</th><td><?php echo $weight; ?> kg</td></tr>
                        <tr><th scope="row">BMI</th><td><?php echo $bmi; ?></td></tr>
                        <tr><th scope="row">Activity level</th><td><?php echo $activityText; ?></td></tr>
                        <tr><th scope="row">Food notes</th><td><?php echo ($notes == "") ? "None" : nl2br($notes); ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body p-4">
                <h2 class="h4 text-danger mb-3">Daily Targets</h2>
                <p class="mb-3"><strong>Main goal:</strong> <?php echo $goalText; ?></p>
                <table class="table table-striped table-bordered align-middle mb-0">
                    <thead class="table-dark">
                        <tr><th>Nutrient</th><th class="text-end">Share</th><th class="text-end">Per day</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Calories</td><td class="text-end">100%</td><td class="text-end"><?php echo number_format($calories); ?> kcal</td></tr>
                        <tr><td>Protein</td><td class="text-end"><?php echo $proteinPct; ?>%</td><td class="text-end"><?php echo $proteinGrams; ?> g</td></tr>
                        <tr><td>Carbohydrates</td><td class="text-end"><?php echo $carbsPct; ?>%</td><td class="text-end"><?php echo $carbsGrams; ?> g</td></tr>
                        <tr><td>Fat</td><td class="text-end"><?php echo $fatPct; ?>%</td><td class="text-end"><?php echo $fatGrams; ?> g</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
// ---------- compare the new targets with the logged days (database) ----------
$sql = "SELECT day, log_date, calories, protein, carbs, fat FROM day_logs ORDER BY log_date";
$result = mysqli_query($conn, $sql);
?>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <h2 class="h4 text-danger mb-3">Your Logged Days vs. Your New Target</h2>
        <table class="table table-striped table-hover table-bordered align-middle caption-top mb-0">
            <caption>Data from the day_logs table</caption>
            <thead class="table-dark">
                <tr>
                    <th>Day</th><th>Date</th>
                    <th class="text-end">Calories</th><th class="text-end">Protein (g)</th>
                    <th class="text-end">Difference from target</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
<?php
if (!$result || mysqli_num_rows($result) == 0) {
    print("<tr><td colspan='6' class='text-center text-muted py-3'>No logged days found.</td></tr>");
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        $difference = $row["calories"] - $calories;
        print("<tr>");
        print("<td>" . htmlspecialchars($row["day"]) . "</td>");
        print("<td>" . date("j M Y", strtotime($row["log_date"])) . "</td>");
        print("<td class='text-end'>" . number_format($row["calories"]) . "</td>");
        print("<td class='text-end'>" . $row["protein"] . "</td>");
        print("<td class='text-end'>" . ($difference > 0 ? "+" : "") . number_format($difference) . " kcal</td>");

        // within 5% of the target counts as "On target"
        if (abs($difference) <= $calories * 0.05)
            print("<td><span class='badge text-bg-success'>On target</span></td>");
        else if ($difference > 0)
            print("<td><span class='badge text-bg-danger'>Over</span></td>");
        else
            print("<td><span class='badge text-bg-secondary'>Under</span></td>");

        print("</tr>");
    }
}
mysqli_close($conn);
?>
            </tbody>
        </table>
    </div>
</div>

<a href="progress.php" class="btn btn-danger me-2">View Progress</a>
<a href="goals.html" class="btn btn-outline-secondary">Edit goals</a>

<?php include("footer.php"); ?>
