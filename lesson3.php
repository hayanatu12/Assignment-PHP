<?php 
// lesson3-1
// 繰り返し処理 (変数kが10になるまで変数を表示し続ける)
for ($i = 1; $i <= 10; $i++) {
  echo $i;
  echo "\n";
}

// lesson3-2
// rangeで定義する
$numbers = range(1,50);
// array_sumで配列の合計を出す
echo array_sum($numbers);
echo "\n";

  // 別の方法
  $start = 1;
  $end = 50;
  $total = 0;

  for($num=$start; $num<=$end; $num++) {
    $total +=$num;
  }

  echo $total;
  echo "\n";

// lesson3-3
// rangeを配列として$oを定義する rangeを使ったループ処理の簡素化
// foreachはforeach([1,2,3,4,5] as $value)と、()の中で定義できる

foreach (range(10,1) as $Numbers) {
  echo $Numbers;
  echo "\n";
}
?>