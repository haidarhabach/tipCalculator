<?php
// Read input
$billAmount = floatval(fgets(STDIN));
$tipPercentage = intval(fgets(STDIN));
$numberOfPeople = intval(fgets(STDIN));

// TODO: Write your code here to calculate the tip amount
$tipAmount =$billAmount*$tipPercentage / 100;
$totalBill = $billAmount + $tipAmount;
$amountPerPerson = $totalBill / $numberOfPeople;
// Output the results
echo "===== BILL SUMMARY =====\n";
echo "Original Amount: $" . $billAmount . "\n";
echo "Tip (" . $tipPercentage . "%): $" . $tipAmount . "\n";
echo "------------------------\n";
echo "Total Amount: $".$totalBill . "\n";
echo "Split " . $numberOfPeople . " ways: $" . $amountPerPerson . " per person\n";
echo "========================";
?>
