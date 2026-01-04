<?php
$a = (float)($_GET["a"] ?? 0);
$b = (float)($_GET["b"] ?? 0);
$op = $_GET["op"] ?? "add";
$result = 0;
$error = "";

switch ($op) {
    case "add":
        $result = $a + $b;
        $op_char = "+";
        break;
    case "sub":
        $result = $a - $b;
        $op_char = "-";
        break;
    case "mul":
        $result = $a * $b;
        $op_char = "*";
        break;
    case "div":
        if ($b == 0) {
            $error = "Không chia được cho 0";
        } else {
            $result = $a / $b;
            $op_char = "/";
        }
        break;
    default:
        $error = "Phép toán không hợp lệ";
}

if ($error) {
    echo $error;
} else {
    echo "$a $op_char $b = $result";
}
?>