<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscribe</title>
    
</head>
<body>
    <main>

<?php

$errors = [];
$inputs = [];

$request_method = strtoupper($_SERVER['REQUEST_METHOD']);

if ($request_method === 'GET') {
    // show the form
    require('loginget.php');
} elseif ($request_method === 'POST') {
    // handle the form submission
    require('loginpost.php');
    // show the form if the error exists
    if (count($errors) > 0) {
        require('loginget.php');
    }
}
?>
</main>
</body>
</html>