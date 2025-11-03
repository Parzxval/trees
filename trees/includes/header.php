<!DOCTYPE html>
<html lang="en">
<?php
$DEBUG = true;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title><?php echo $title ?></title>
</head>
<body>
    <div class="container">
    <ul class="nav nav-pills">
        <li class="nav-item">
            <a class="nav-link" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" aria-current="page" href="besttreessorted.php">Sorted Species That Capture the Most CO₂</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" aria-current="page" href="besttreesrsorted.php">Reverse Sorted Species That Capture the Most CO₂</a>
        </li>
    </ul>
    <h1><?php echo $title ?></h1>