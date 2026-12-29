<?php
// PHPによる暗黙のデータ型変換を禁止して、引数や戻り値のデータ型を厳格にチェック
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="foreach文で連想配列の要素を表示する">
    <title>kadai_011</title>
</head>
<body>
    <p>
        <?php
        $onion = ['名前' => '玉ねぎ', '値段' => 200, '産地' => '北海道'];
        foreach($onion as $key => $value) {
            echo "{$key}：{$value}<br>";
        }
        ?>
    </p>
    
</body>
</html>