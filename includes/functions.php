<?php

function validateProductData($data)
{
    $errors = [];

    if (empty($data['name'])) {
        $errors[] = "Name is required";
    }

    if (empty($data['price']) || !is_numeric($data['price'])) {
        $errors[] = "Valid price is required";
    }

    if (!is_numeric($data['stock'])) {
        $errors[] = "Stock must be numeric";
    }

    return $errors;
}

function formatPrice($price)
{
    return number_format($price, 2) . " dh";
}

function getCategoryColor($category)
{
    return match (strtolower($category)) {
        'electronics' => 'blue',
        'clothes' => 'green',
        'food' => 'orange',
        default => 'black',
    };
}
