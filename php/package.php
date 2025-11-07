<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (isset($_POST['energy'])) {
    header('Content-Type: application/json');

    $userInput = (int) $_POST['energy'];

    // Initial plan array
    $plans = [
        [
            "name" => "Basic Plans",
            "price" => 50,
            "units" => 100,
            "plates" => "5 items",
            "battery" => "not included",
            "invertor" => "Small",
            "image" => "gallery-1.jpg"
        ],
        [
            "name" => "Standard Plans",
            "price" => 100,
            "units" => 150,
            "plates" => "7 items",
            "battery" => "not included",
            "invertor" => "Normal",
            "image" => "gallery-2.jpg"
        ],
        [
            "name" => "Premium Plans",
            "price" => 150,
            "units" => 200,
            "plates" => "10 items",
            "battery" => "not included",
            "invertor" => "Big",
            "image" => "gallery-3.jpg"
        ]
    ];

    // Scaling logic
    $scaledPlans = [
        "basic" => $plans[0],
        "standard" => $plans[1],
        "premium" => $plans[2]
    ];

// Standard Plan: Price and units equal to the user input
$scaledPlans['basic']['price'] = round($userInput * 1); // User input price
$scaledPlans['basic']['units'] = round($userInput * 0.7); // Decrease by 25%

// Basic Plan: Price and units reduced by 40% from user input
$scaledPlans['standard']['price'] = round($userInput * 1.5); // 60% of input or input value
$scaledPlans['standard']['units'] = round($plans[0]['units'] * ($userInput / 100));

// Premium Plan: Price and units increased by 20% from user input
$scaledPlans['premium']['price'] = round($userInput * 2); // 20% more than input
$scaledPlans['premium']['units'] = round($userInput * 1.7);


    // Send the final result back to the front-end
    echo json_encode($scaledPlans);
    exit;
}
