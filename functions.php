<?php
// ==========================
// functions.php
// Thư viện hàm cho LAB03
// ==========================

/**
 * Trả về số lớn hơn trong 2 số
 */
function max2($a, $b) {
    return ($a > $b) ? $a : $b;
}

/**
 * Trả về số nhỏ hơn trong 2 số
 */
function min2($a, $b) {
    return ($a < $b) ? $a : $b;
}

/**
 * Kiểm tra số nguyên tố
 * @param int $n
 * @return bool
 */
function isPrime(int $n): bool {
    if ($n < 2) {
        return false;
    }
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }
    return true;
}

/**
 * Tính giai thừa
 * @param int $n (n >= 0)
 * @return int|null
 */
function factorial(int $n) {
    if ($n < 0) {
        return null;
    }
    $result = 1;
    for ($i = 1; $i <= $n; $i++) {
        $result *= $i;
    }
    return $result;
}

/**
 * Tính ƯCLN của hai số theo thuật toán Euclid
 * @param int $a
 * @param int $b
 * @return int
 */
function gcd(int $a, int $b): int {
    $a = abs($a);
    $b = abs($b);

    while ($b != 0) {
        $temp = $a % $b;
        $a = $b;
        $b = $temp;
    }
    return $a;
}
?>
