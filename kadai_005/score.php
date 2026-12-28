<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="テストの平均点を計算する">
    <title>kadai_005</title>
</head>
<body>
    <p>
        <?php
        $score1 = 80;
        $score2 = 60;
        $score3 = 55;
        $score4 = 40;
        $score5 = 100;
        $score6 = 25;
        $score7 = 80;
        $score8 = 95;
        $score9 = 30;
        $score10 = 60;

        $count = 10;
        $total = 0;
        $score = 0;

        for ($i = 1; $i <= $count; $i++) {
            $score = ${'score' . $i};
            $total += $score;
            echo 'score' . $i . '= ' . $score . '<br>';
        }

        $average = $total / $count;

        echo '平均点：' . $average;
        echo '<br>';
        ?>
    </p>
</body>
</html>