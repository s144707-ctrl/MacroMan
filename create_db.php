<?php

// 1- connect without a database and create it
$conn = mysqli_connect("localhost", "root", "", "");

if (!$conn)
    die("connection failed");

$sql = "CREATE DATABASE IF NOT EXISTS macroman_db";
$result = mysqli_query($conn, $sql);
print("Database macroman_db is ready <br/>");
mysqli_close($conn);

// 2- connect to the new database
$conn = mysqli_connect("localhost", "root", "", "macroman_db");

// 3- create the three tables (one for each JavaScript object)
$sql = "CREATE TABLE IF NOT EXISTS foods(
            food_id int auto_increment primary key,
            name varchar(60) not null unique,
            category varchar(30) not null,
            `portion` varchar(30) not null,
            calories int not null check (calories >= 0),
            protein int not null check (protein >= 0),
            carbs int not null check (carbs >= 0),
            fat int not null check (fat >= 0) )";
$result = mysqli_query($conn, $sql);
print("Table foods is ready <br/>");

$sql = "CREATE TABLE IF NOT EXISTS day_logs(
            log_id int auto_increment primary key,
            day varchar(10) not null,
            log_date date not null unique,
            calories int not null check (calories >= 0),
            protein int not null check (protein >= 0),
            carbs int not null check (carbs >= 0),
            fat int not null check (fat >= 0) )";
$result = mysqli_query($conn, $sql);
print("Table day_logs is ready <br/>");

$sql = "CREATE TABLE IF NOT EXISTS dishes(
            dish_id int auto_increment primary key,
            name varchar(60) not null unique,
            protein int not null check (protein >= 0) )";
$result = mysqli_query($conn, $sql);
print("Table dishes is ready <br/>");

// 4- insert the records (insert ignore skips rows that already exist)
$sql = "INSERT IGNORE INTO foods(name, category, `portion`, calories, protein, carbs, fat) VALUES
        ('Omani Shuwa', 'Traditional Omani', '1 plate (250g)', 580, 42, 35, 28),
        ('Chicken Majboos', 'Traditional Omani', '1 plate', 650, 38, 75, 20),
        ('Harees', 'Traditional Omani', '1 bowl', 400, 25, 45, 12),
        ('Mashuai (Grilled Kingfish with Rice)', 'Traditional Omani', '1 plate', 620, 45, 70, 16),
        ('Omani Bread (Rakhal) with Honey', 'Traditional Omani', '1 piece', 250, 6, 45, 5),
        ('Chicken Mishkak', 'Gulf Specialties', '3 skewers', 300, 35, 6, 14),
        ('Balaleet', 'Gulf Specialties', '1 plate', 420, 12, 60, 14),
        ('Luqaimat', 'Dates & Sweets', '5 pieces', 280, 4, 38, 13),
        ('Omani Halwa', 'Dates & Sweets', '1 small cup (50g)', 200, 2, 30, 8),
        ('Khalas Dates', 'Dates & Sweets', '5 dates', 120, 1, 32, 0),
        ('Karak Tea', 'Beverages', '1 cup', 120, 3, 18, 4),
        ('Laban', 'Beverages', '1 cup', 90, 6, 10, 3),
        ('Omani Kahwa', 'Beverages', '1 small cup', 5, 0, 1, 0)";
$result = mysqli_query($conn, $sql);
print("Records added to foods <br/>");

$sql = "INSERT IGNORE INTO day_logs(day, log_date, calories, protein, carbs, fat) VALUES
        ('Monday', '2026-10-19', 2150, 130, 240, 68),
        ('Tuesday', '2026-10-20', 2200, 135, 245, 70),
        ('Wednesday', '2026-10-21', 1980, 115, 210, 60),
        ('Thursday', '2026-10-22', 2300, 140, 260, 72),
        ('Friday', '2026-10-23', 2050, 120, 220, 65),
        ('Saturday', '2026-10-24', 2160, 131, 235, 66),
        ('Sunday', '2026-10-25', 1630, 79, 225, 44)";
$result = mysqli_query($conn, $sql);
print("Records added to day_logs <br/>");

$sql = "INSERT IGNORE INTO dishes(name, protein) VALUES
        ('Omani Shuwa', 42),
        ('Chicken Majboos', 38),
        ('Harees', 25),
        ('Laban', 6),
        ('Karak Tea', 3),
        ('Khalas Dates', 1),
        ('Omani Bread with Honey', 6)";
$result = mysqli_query($conn, $sql);
print("Records added to dishes <br/>");

// meals table links a day (day_logs) to the foods eaten (foods) with foreign keys
// the table is dropped first so the new servings column is added
mysqli_query($conn, "DROP TABLE IF EXISTS meals");

$sql = "CREATE TABLE IF NOT EXISTS meals(
            meal_id int auto_increment primary key,
            log_id int not null,
            meal_type varchar(10) not null,
            food_id int not null,
            servings decimal(3,1) not null default 1 check (servings > 0),
            unique (log_id, meal_type, food_id),
            foreign key (log_id) references day_logs(log_id) on delete cascade,
            foreign key (food_id) references foods(food_id) on delete cascade )";
$result = mysqli_query($conn, $sql);
print("Table meals is ready <br/>");

$sql = "INSERT IGNORE INTO meals(log_id, meal_type, food_id) VALUES
        ((SELECT log_id FROM day_logs WHERE log_date = '2026-10-25'), 'Breakfast', (SELECT food_id FROM foods WHERE name = 'Omani Bread (Rakhal) with Honey')),
        ((SELECT log_id FROM day_logs WHERE log_date = '2026-10-25'), 'Breakfast', (SELECT food_id FROM foods WHERE name = 'Karak Tea')),
        ((SELECT log_id FROM day_logs WHERE log_date = '2026-10-25'), 'Lunch', (SELECT food_id FROM foods WHERE name = 'Chicken Majboos')),
        ((SELECT log_id FROM day_logs WHERE log_date = '2026-10-25'), 'Lunch', (SELECT food_id FROM foods WHERE name = 'Laban')),
        ((SELECT log_id FROM day_logs WHERE log_date = '2026-10-25'), 'Snack', (SELECT food_id FROM foods WHERE name = 'Khalas Dates')),
        ((SELECT log_id FROM day_logs WHERE log_date = '2026-10-25'), 'Dinner', (SELECT food_id FROM foods WHERE name = 'Harees'))";
$result = mysqli_query($conn, $sql);
print("Records added to meals <br/>");

mysqli_close($conn);


?>
