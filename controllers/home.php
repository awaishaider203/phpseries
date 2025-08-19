<?php
// Show all errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Logic: students data
$students = [
    ['name' => 'Ali', 'age' => 20],
    ['name' => 'Ayesha', 'age' => 22],
    ['name' => 'Usman', 'age' => 19],
];
// Include the view
require 'views/home.view.php';
