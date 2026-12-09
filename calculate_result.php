<?php
// Calculator form handler
// receives the measurements posted from calculate.html, calculates BMR and macros,
// and shows the results in an XHTML table

$pageTitle = "Calculator Results";
include("header.php");

// read a text value from the form safely (empty text when the field is missing)
function getValue($fieldName) {
    if (isset($_POST[$fieldName]))
        return htmlspecialchars(trim($_POST[$fieldName]));
    return "";
}

// readable names for the activity and goal dropdowns
$activityNames = array(
    "1.2"   => "Sedentary (little or no exercise)",
    "1.375" => "Lightly active (1-3 days/week)",
    "1.55"  => "Moderately active (3-5 days/week)",
    "1.725" => "Very active (6-7 days/week)",
    "1.9"   => "Extra active (athlete / physical job)"
);

$goalNames = array(
    "lose"     => "Lose Weight",
    "maintain" => "Maintain Weight",
    "gain"     => "Gain Muscle"
);

// the page only works when the form was submitted with POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    print("<div class='alert alert-warning'>No data received. Please fill in the <a href='calculate.html' class='alert-link'>Calculator form</a> first.</div>");
    include("footer.php");
    exit();
}

$gender = getValue("gender");
$age = (float) getValue("age");
$weight = (float) getValue("weight");
$height = (float) getValue("height");
$activity = getValue("activity");
$activityFactor = (float) $activity;
$goal = getValue("goal");

$activityText = isset($activityNames[$activity]) ? $activityNames[$activity] : $activity;
$goalText = isset($goalNames[$goal]) ? $goalNames[$goal] : $goal;

// BMR using the Mifflin St Jeor equation
if ($gender == "male") {
    $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) + 5;
} else {
    $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) - 161;
}

// TDEE = BMR x activity factor
$tdee = $bmr * $activityFactor;
$targetCalories = $tdee;
$noteText = "";

if ($goal == "lose" && $age >= 60) {
    $targetCalories = $tdee - 300;
    $noteText = "Applied a gentle 300 kcal deficit recommended for adults aged 60 and above.";
} else if ($goal == "lose" && $age < 60) {
    $targetCalories = $tdee - 500;
    $noteText = "Applied a standard 500 kcal daily deficit for steady weight loss.";
} else if ($goal == "gain" && ($activityFactor == 1.725 || $activityFactor == 1.9)) {
    $targetCalories = $tdee + 400;
    $noteText = "Applied a +400 kcal surplus to support intense training and muscle gain.";
} else if ($goal == "gain") {
    $targetCalories = $tdee + 250;
    $noteText = "Applied a +250 kcal lean surplus for gradual muscle gain.";
} else {
    $targetCalories = $tdee;
    $noteText = "Calories set to match your daily maintenance energy expenditure.";
}

// safety rule: daily target is never allowed below 1,200 kcal
if ($targetCalories < 1200) {
    $targetCalories = 1200;
    $noteText .= " Adjusted up to the 1,200 kcal minimum safe daily intake.";
}

// macro split percentages
$proteinPct = 0.25;
$carbsPct = 0.45;
$fatPct = 0.30;

if ($goal == "gain" || $age >= 60) {
    $proteinPct = 0.30;
    $carbsPct = 0.45;
    $fatPct = 0.25;
} else if ($goal == "lose" && $activityFactor >= 1.55) {
    $proteinPct = 0.30;
    $carbsPct = 0.40;
    $fatPct = 0.30;
}

// grams = (target calories x percentage) / kcal per gram
$proteinGrams = round(($targetCalories * $proteinPct) / 4);
$carbsGrams = round(($targetCalories * $carbsPct) / 4);
$fatGrams = round(($targetCalories * $fatPct) / 9);
?>

<h1 class="display-5 fw-bold">Your Daily Nutrition Targets</h1>
<p class="lead mb-4">Here are the measurements you submitted and your calculated daily calories and macros.</p>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body p-4">
                <h2 class="h4 text-danger mb-3">Your Details</h2>
                <table class="table table-striped table-bordered align-middle mb-0">
                    <tbody>
                        <tr><th scope="row">Gender</th><td><?php echo ucfirst($gender); ?></td></tr>
                        <tr><th scope="row">Age</th><td><?php echo $age; ?> years</td></tr>
                        <tr><th scope="row">Weight</th><td><?php echo $weight; ?> kg</td></tr>
                        <tr><th scope="row">Height</th><td><?php echo $height; ?> cm</td></tr>
                        <tr><th scope="row">Activity Level</th><td><?php echo $activityText; ?></td></tr>
                        <tr><th scope="row">Fitness Goal</th><td><?php echo $goalText; ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body p-4">
                <h2 class="h4 text-danger mb-3">Calculated Targets</h2>
                <table class="table table-striped table-bordered align-middle mb-3">
                    <thead class="table-dark">
                        <tr><th>Metric</th><th class="text-end">Value</th></tr>
                    </thead>
                    <tbody>
                        <tr><th scope="row">Resting BMR</th><td class="text-end"><?php echo number_format(round($bmr)); ?> kcal</td></tr>
                        <tr class="table-danger"><th scope="row">Daily Calorie Target</th><td class="text-end fw-bold"><?php echo number_format(round($targetCalories)); ?> kcal</td></tr>
                        <tr><th scope="row">Protein (<?php echo ($proteinPct * 100); ?>%)</th><td class="text-end"><?php echo $proteinGrams; ?> g</td></tr>
                        <tr><th scope="row">Carbohydrates (<?php echo ($carbsPct * 100); ?>%)</th><td class="text-end"><?php echo $carbsGrams; ?> g</td></tr>
                        <tr><th scope="row">Fats (<?php echo ($fatPct * 100); ?>%)</th><td class="text-end"><?php echo $fatGrams; ?> g</td></tr>
                    </tbody>
                </table>
                <div class="alert alert-secondary small mb-0"><?php echo $noteText; ?></div>
            </div>
        </div>
    </div>
</div>

<a href="goals.html" class="btn btn-danger me-2">Save these numbers in Goals &amp; Profile</a>
<a href="calculate.html" class="btn btn-outline-secondary">Recalculate</a>

<?php include("footer.php"); ?>