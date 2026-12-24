<?php
function formatPrice($price)
{
    $result = number_format($price, 2);
    return $result;
}

function calculateStockValue($price, $quantity)
{
    $total = $price * $quantity;
    return $total;
}

function getStockStatus($quantity)
{
    if ($quantity > 0) {
        $status = "มีสินค้า";
    } else {
        $status = "สินค้าหมด";
    }
    return $status;
}

function escapeHtml($value)
{
    $result = htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
    return $result;
}