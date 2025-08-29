<?php 
//  file name: app/Playground/Day1.php

declare(strict_types=1);

function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); // XSS対策
}
echo "<h1>Day 1: Arrays / Strings / Dates </h1>";

$tests = [];    
// 1. Tổng và trung bình cộng của một mảng số nguyên
$nums = [2, 5, 8, 10];
$sum = array_sum($nums);
$avg = count($nums) ? $sum /  count($nums) : 0; // 平均値を計算
$tests[] = [
    'name' => 'Sum & Avg',
    'expected' => 'sum=25; avg=6.25',
    'got' => "sum={$sum}; avg={$avg}",
];
// echo $tests[0]['name'] . ": " . h($tests[0]['got']) . "<br>";

// 2. Lọc số chẵn 
$even = array_values(array_filter($nums, fn($n) => $n % 2 === 0)); // array_valuesでインデックスを振り直す
$tests[] = [
    'name' => 'Filter Even',
    'expected' => '[2,8,10]',
    'got' => json_encode($even)
];
// echo $tests[1]['name'] . ": " . h($tests[1]['got']) . "<br>";

// 3. Map : nhân đôi mỗi phần tử
$double = array_map(fn($n) => $n*2, $nums);
$tests[] = [
    'name' => 'Map x2',
    'expected' => '[4,10,16,20]',
    'got' => json_encode($double)
];
// echo $tests[2]['name'] . ": " . h($tests[2]['got']) . "<br>";

// 4. Unique + sort mảng số nguyên
$mix = [3, 3, 1, 2, 2, 5];
$uniq = array_values(array_unique($mix));
sort($uniq);
$tests[] = [
    'name' => 'Unique + Sort',
    'expected' => '[1,2,3,5]',
    'got' => json_encode($uniq)
];
// echo $tests[3]['name'] . ": " . h($tests[3]['got']) . "<br>";

// 5. Assoc array : lấy top city theo population 
$cities = [
    ['name' => 'Ebina', 'pop' => 136000],
    ['name' => 'Atsugi', 'pop' => 224000],
    ['name' => 'Yokohama', 'pop' => 3750000],
];
usort ($cities,fn($a,$b) => $b['pop'] <=> $a['pop']); // 降順ソート
$tests[] = [
    'name' => 'Top City',
    'expected' => 'Yokohama',
    'got' => $cities[0]['name']
];
// echo $tests[4]['name'] . ": " . h($tests[4]['got']) . "<br>";

// 6. String: normalize & tìm kiếm 
$str = "  Hello, PHP world!   ";
$normolized =trim($str);
$hasPHP = str_contains($normolized, 'PHP') ? 'yes' : 'no';
$tests[] = [
    'name' => 'Trim + contains',
    'expected' => '"Hello, PHP world!" & yes',
    'got' => json_encode($normolized). " & {$hasPHP}"
];
// echo $tests[5]['name'] . ": " . h($tests[5]['got']) . "<br>";

// 7. Replace nhiều khoảng trắng bằng 1 khoảng trắng
$messy = "  Viet    Sport   net  ";
$clean = preg_replace('/\s+/', ' ', $messy); // 複数の空白を1つに置換
$clean = trim($clean); // 先頭と末尾の空白を削除
$tests[] = [
    'name' => 'Whitespace normalize',
    'expected' => 'Viet Sport net',
    'got' => $clean
];
// echo $tests[6]['name'] . ": " . h($tests[6]['got']) . "<br>";

// 8. DateTime : now + định dạng JP
$now = new DateTime('now', new DateTimeZone('Asia/Tokyo')); // 現在日時を東京タイムゾーンで取得
$tests[] = [
    'name' => 'Now JST format',
    'expected'=>'YYYY-mm-dd HH:ii',
    'got' => $now->format('Y/m/d H:i')
];
// echo $tests[7]['name'] . ": " . h($tests[7]['got']) . "<br>";

// 9. Date: tính số ngày giữa 2 ngày ( ngày giữa 2025-01-01 và 2025-08-28)
$d1 = new DateTime('2025-01-01');
$d2 = new DateTime('2025-08-28');
$diff = $d1->diff($d2);
$tests[] = [
    'name' => 'Date diff',
    'expected' => '239 days',
    'got' => "{$diff->days} days"
];
// echo $tests[8]['name'] . ": " . h($tests[8]['got']) . "<br>";

// 10. Simple sanitizer demo ( thay vì echo thẳng ra trình duyệt)
$userInput = '<script>alert(1)</script> Hello';
$escaped = h($userInput); // htmlspecialcharsでエスケープ
$tests[] = [
    'name' => 'Escape HTML',
    'expected' => '&lt;script&gt;alert(1)&lt;/script&gt; Hello',
    'got' => $escaped
];
// echo $tests[9]['name'] . ": " . h($tests[9]['got']) . "<br>";

// Render kết quả 
echo '<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>Test</th>
        <th>Expected</th>
        <th>Got</th>
    </tr>';
foreach ($tests as $i=>$t) {
    $ok = $t['expected'] === $t['got'] ? '✅' : '⚠️';
    echo '<tr>
        <td>' . h($t['name']) . '</td>
        <td>' . h($t['expected']) . '</td>
        <td>' . h($t['got']) . " {$ok}</td>
    </tr>";
}
echo '</table>';
echo '<p>Tips: Nếu có ⚠️, hãy chỉnh code cho tới khi ✅.</p>';