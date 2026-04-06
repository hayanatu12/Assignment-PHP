<?php

// lesson1-1
// 順次処理
$a = "Hello World";
echo $a;
echo "\n";


// lesson1-2
// 順次処理
$Name = "HAYAKAWA NATSUMI";

// 文字列の中に変数を埋め込む処理
echo "Welcome {$Name}";
echo "\n";


// lesson1-3
// 変数の定義　連想配列
$apple = [
    'price' => 200,
    'count' => 3
];

$orange = [
    'price' => 100,
    'count' => 4
];

// 計算処理
$total = $apple['price']*$apple['count'] + $orange['price']*$orange['count'];

echo $total;
echo "\n";


// lesson1-4
// インデックスの配列
$color = ['red','blue','green'];

// 添字1番＝配列の中の2番目を取り出す
echo $color[1];
echo "\n";


// lesson1-5
// 多次元連想配列
$users = [
    'user1' => ['name' => '佐藤', 'age' => '36', 'job' => '営業'],
    'user2' => ['name' => '田中', 'age' => '23', 'job' => '事務'],
    'user3' => ['name' => '吉田', 'age' => '54', 'job' => '社長'],
];


// 添字1番目のkeyはage,valueは23を取り出したい
echo $users['user2']['age'];
echo "\n";



?>