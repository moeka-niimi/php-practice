<?php
$students = [
    ["name" => "田中太郎", "score" => 85],
    ["name" => "佐藤花子", "score" => 92],
    ["name" => "鈴木一郎", "score" => 78],
    ["name" => "高橋美咲", "score" => 65],
    ["name" => "伊藤健太", "score" => 58],
];

function evaluateScore(int $score): array
{
    if ($score >= 90) {
        return ["grade" => "A", "status" => "優秀"];
    } elseif ($score >= 80) {
        return ["grade" => "B", "status" => "良好"];
    } elseif ($score >= 70) {
        return ["grade" => "C", "status" => "普通"];
    } elseif ($score >= 60) {
        return ["grade" => "D", "status" => "要努力"];
    } else {
        return ["grade" => "F", "status" => "不合格"];
    }
}

$passCount = 0;  
$failCount = 0;  
$totalScore = 0; 

echo "<h2>成績判定システム</h2>";
echo "<h3>【個別成績】</h3>";

foreach ($students as $student) {
    $name = $student["name"];
    $score = $student["score"];

    $evaluation = evaluateScore($score);
    $grade = $evaluation["grade"];
    $status = $evaluation["status"];

    echo $name . ": " . $score . "点 - 評価" . $grade . "（" . $status . "）<br>";
 if ($score >= 60) {
        $passCount++;
    } else {
        $failCount++;
    }

    $totalScore += $score;
}   
$studentCount = count($students);
$averageScore = $totalScore / $studentCount;

echo "<br>--- 統計情報 ---<br>";
echo "合格者数: " . $passCount . "人<br>";
echo "不合格者数: " . $failCount . "人<br>";
echo "平均点: " . number_format($averageScore, 1) . "点<br>";
?>
 </div>
</body>
</html>