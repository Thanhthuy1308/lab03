<?php
require_once "functions.php";

$action = $_GET["action"] ?? "home";

echo "<h2>LAB03 - Mini Utility</h2>";

echo "
<p>
<a href='?action=max&a=10&b=22'>Max</a> |
<a href='?action=min&a=10&b=22'>Min</a> |
<a href='?action=prime&n=17'>Prime</a> |
<a href='?action=fact&n=6'>Factorial</a> |
<a href='?action=gcd&a=12&b=18'>GCD</a>
</p>
<hr>
";

switch ($action) {
    case "max":
        $a = $_GET["a"] ?? null;
        $b = $_GET["b"] ?? null;
        if ($a === null || $b === null) {
            echo "Thiếu tham số a hoặc b";
        } else {
            echo "Max($a, $b) = " . max2($a, $b);
        }
        break;

    case "min":
        $a = $_GET["a"] ?? null;
        $b = $_GET["b"] ?? null;
        if ($a === null || $b === null) {
            echo "Thiếu tham số a hoặc b";
        } else {
            echo "Min($a, $b) = " . min2($a, $b);
        }
        break;

    case "prime":
        $n = $_GET["n"] ?? null;
        if ($n === null) {
            echo "Thiếu tham số n";
        } else {
            echo "$n " . (isPrime((int)$n) ? "là số nguyên tố" : "không phải số nguyên tố");
        }
        break;

    case "fact":
        $n = $_GET["n"] ?? null;
        if ($n === null) {
            echo "Thiếu tham số n";
        } else {
            $result = factorial((int)$n);
            if ($result === null) {
                echo "Không tính được giai thừa với n < 0";
            } else {
                echo "$n! = $result";
            }
        }
        break;

    case "gcd":
        $a = $_GET["a"] ?? null;
        $b = $_GET["b"] ?? null;
        if ($a === null || $b === null) {
            echo "Thiếu tham số a hoặc b";
        } else {
            echo "ƯCLN($a, $b) = " . gcd((int)$a, (int)$b);
        }
        break;

    default:
        echo "Chọn chức năng ở menu phía trên để test.";
}
?>
