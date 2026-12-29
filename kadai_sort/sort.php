<?php
// PHPによる暗黙のデータ型変換を禁止して、引数や戻り値のデータ型を厳格にチェック
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="第２引数に応じて数字の配列を昇順または降順にソートする">
    <title>kadai_sort</title>
</head>
<body>
    <p>
        <?php
        // ソートする配列を宣言
        $nums = [15, 4, 18, 23, 10 ];

        function sort_2way($array, bool $order) {
            if ($order === TRUE) {
                echo '昇順にソートします。<br>';
                sort($array, SORT_NUMERIC);
                } else {
                echo '降順にソートします。<br>';
                rsort($array, SORT_NUMERIC);
            }

            foreach($array as $num) {
                echo "{$num}<br>";
            }
        }

        sort_2way($nums, TRUE); // 昇順でソート
        sort_2way($nums, FALSE); // 降順でソート
        ?>
    </p>
    
</body>
</html>