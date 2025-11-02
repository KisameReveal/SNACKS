<?php
header("Content-Type: application/json; charset=UTF-8");

$data = json_decode(file_get_contents("php://input"), true);

$snack = $data["snack"] ?? "";
$price = $data["price"] ?? 0;
$cash = $data["cash"] ?? "";
$qty = $data["qty"] ?? "";

if (empty($snack) || empty($cash) || empty($qty)) {
    echo json_encode([
        "success" => false,
        "message" => "Please fill out all fields."
    ]);
    exit;
}

$total = $price * $qty;

if ($cash < $total) {
    echo json_encode([
        "success" => false,
        "message" => "Not enough cash. You need ₱" . $total . " total."
    ]);
    exit;
}

$change = $cash - $total;

echo json_encode([
    "success" => true,
    "message" => "Transaction successful for $snack!",
    "change" => $change
]);
?>
