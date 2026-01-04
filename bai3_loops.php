<?php
// Lấy giá trị n từ URL, nếu không có n thì mặc định là 12345 
$n = isset($_GET["n"]) ? (int)$_GET["n"] : 0;

echo "<h2>Kết quả bài 3: Vòng lặp</h2>";

// --- YÊU CẦU A: BẢNG CỬU CHƯƠNG --- [cite: 67]
echo "<h3>a) Bảng cửu chương (1-9)</h3>";
echo "<table border='1' cellpadding='5' style='border-collapse: collapse; text-align: center;'>";
for ($i = 1; $i <= 9; $i++) {
    echo "<tr>";
    for ($j = 1; $j <= 9; $j++) {
        // Hiển thị dạng bảng HTML với for lồng nhau [cite: 67]
        echo "<td>$j x $i = " . ($i * $j) . "</td>";
    }
    echo "</tr>";
}
echo "</table>";

// --- YÊU CẦU B: TỔNG CHỮ SỐ (SỬA LỖI LOGIC) --- 
echo "<h3>b) Tính tổng chữ số của n = $n</h3>";
$temp = abs($n); // Dùng trị tuyệt đối để tránh lỗi với số âm
$sum = 0;

// Sử dụng vòng lặp while để tách từng chữ số 
while ($temp > 0) {
    $sum += $temp % 10;          // Lấy chữ số cuối cùng
    $temp = (int)($temp / 10);   // Ép kiểu int để loại bỏ phần thập phân (quan trọng)
}
echo "Tổng các chữ số là: **$sum**";

// --- YÊU CẦU C: IN SỐ LẺ (DÙNG BREAK/CONTINUE) --- [cite: 69, 70]
echo "<h3>c) In các số lẻ từ 1 đến $n (giới hạn 15)</h3>";
echo "Kết quả: ";
for ($i = 1; $i <= $n; $i++) {
    // Dùng break để dừng sớm khi i vượt quá 15 [cite: 70]
    if ($i > 15) {
        break;
    }
    
    // Dùng continue để bỏ qua nếu là số chẵn [cite: 69]
    if ($i % 2 == 0) {
        continue;
    }
    
    echo "$i ";
}
?>