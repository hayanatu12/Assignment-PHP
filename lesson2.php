<?php 
// lesson2-1
// 変数A,Bを定義
$A = 20;
$B = 30;

// 分岐処理　(変数Aが変数Bよりも小さいとき、変数Bを表示、そうでないとき、変数Aを表示)
if ($A < $B) {
    echo '$B';
}else{
    echo '$A';
}

echo "\n";


// lesson2-2
// ある変数を準備
$num = 11;

// 分岐処理　(変数numを2で割ったときの余りが0つまり偶数のとき、偶数と表示する。そうでないとき、奇数と表示)
if ($num %2 ===0) {
    echo "偶数";
}else{
    echo "奇数";
}

echo "\n";

// lesson2-3
// 1~100までの値に繰り返し処理
for ($i = 0; $i <= 100; $i++){

// 分岐処理　(0から100までの数字を1つずつ提示したとき、以下の条件に従ってアルファベットを表示させる)
if ($i ===100) {
  echo "AA";
  echo "\n";
} else if($i >= 90) {
  echo "A";
  echo "\n";
} else if($i >= 80) {
  echo "B";
  echo "\n";
} else if($i >= 70) {
  echo "C";
  echo "\n";
} else if($i >=60) {
  echo "D";
  echo "\n";
} else{
  echo "E";
  echo "\n";
}

}

echo "\n";


// lesson2-4
// ある整数を定義する
$k = 12;

// 分岐処理　(定義した変数kが0の時、ゼロと表示する、kが0より大きいとき、正の数と表示する)
if ($k === 0) {
  echo "ゼロ";
} else if ($k > 0) {
  echo "正の数";
} else{
  echo "負の数";
}

echo "\n";


// lesson2-5
$age = 75;

// 分岐処理 (変数ageが5より小さい時、無料と表示する)
if ($age <= 5) {
  echo "無料";
}elseif (6 <= $age && $age <= 12) {
  echo "200円";
}else if (13 <= $age && $age <= 70) {
  echo "500円";
}else{
  echo "無料";
}

echo "\n";
?>