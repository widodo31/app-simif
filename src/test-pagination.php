<?php
declare(strict_types=1);

require_once __DIR__ . '/app/core/pagination.php';
// $pagination = new Pagination (1000, 10, 50);
// echo '<pre>';
// print_r($pagination->getVisiblePages());
// echo '</pre>';

// Test 1 : Mode simple
$simple = new Pagination(50, 10, 2,'simple');
echo '<h3>Test 1 - simple mode</h3>';
echo '<pre>';
print_r($simple->getSimplePages());
echo '</pre>';

// Test 2 : Mode smart
$smart = new Pagination (1000,10,50,'smart',3);
echo '<h3>Test 1 - smart mode</h3>';
echo '<pre>';
print_r($smart->getVisiblePages());
echo '</pre>';

// Test 3 : Data kosong
$empty = new Pagination(0,10,1,'smart');
echo '<h3>Test 1 - Empty data</h3>';
echo '<pre>';
print_r($empty->getVisiblePages());
echo '</pre>';