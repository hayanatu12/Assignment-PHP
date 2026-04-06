<?php 
// lesson4-1 10で割り切れるか、10で割ったときの余りが0になるか判定する

foreach (range(1,100) as $i) {
  if ($i%10 === 0) {
  echo $i;
  echo "\n";
  }
}


// lesson4-2
// rangeで定義した変数は、そのままechoすると、配列を文字列として扱い、処理を実行しようとしたことになりエラーになる
echo array_sum(range(2,100,2));
echo "\n";

// lesson4-3
// 15の倍数である自然数は3の倍数でも5の倍数でもあるから、先に15の倍数である自然数から処理されるように書く
foreach (range(1,100) as $f) {
  if ($f%15 === 0 ) {
    echo "FizzBuzz";
    echo "\n";
  }elseif($f%5 === 0) {
    echo "Buzz";
    echo "\n";
  }elseif($f%3 === 0){
    echo "Fizz";
    echo "\n";
  }else{
    echo $f;
    echo "\n";
  }
}


// lesson4-4 自作関数を作る 問　5つの数字の中から最も大きい数字を出力するプログラムを作成してください

function get_max ($num_arr) {

    //最大値をmaxと定義し、配列の中の値のうち、1番目の値を初期値として定義する
    $max = $num_arr[0];

    //繰り返し処理→　配列内の数を一つずつ見る
    foreach($num_arr as $value) {
        //maxよりも大きい値ならば、maxに再代入する
        if($max < $value) {
            $max = $value;
        }
    }
    return $max;
}

// 検証
echo get_max([3,9,7,15,5]);
echo "\n";


// lesson4-5 
// 引用　「最初の文字と最後の文字が等しい」「最初から2文字目と最後から2文字目が等しい」・・・一般化「最初からN/2文字目と最後からN/2文字目が等しい」を全て満たせばそれは回文です
//最初に独自に関数を作って、後から回文をあてはめる方法にする


// $string = "たけやぶやけた";
// $parts = explode(",",$string);
// print_r($parts);

function Palindrome ($str){
  //まず、引数の文字列を一文字ずつの配列になるように処理
  $Array = mb_str_split($str);
  //その配列の中の値が何個になるか、確認
  $Array_count = count($Array);

  //先に$thisPalindrome = true;を定義しておく
  $thisPalindrome = true;



  //最初の文字と最後の文字、配列インデックスのうち、右からx番目の文字と左からx番目の文字をペアで比較する→ループの回数は、配列の中の値の数の半分でいい
  
  for($x = 0; $x < $Array_count /2; $x++) {

    // 例えば、「しんぶんし」　だったら、0番目と4番目を比較したい
    if($Array[$x] !== $Array[$Array_count - $x -1] ) {
        $thisPalindrome = false;
        //$x = 0 つまり最初と最後の文字が等しくなかったら、その時点で回文ではないからbreakして抜ける
        break;
    }
  }

  if ($thisPalindrome === false) {
      echo "回文ではありません";
  }else{
      echo "回文です";
  }

}

//検証
Palindrome("たけやぶやけた");
echo "\n";
Palindrome("1234321");
echo "\n";
Palindrome("しんぶんし");
echo "\n";
Palindrome("あいうえあ");
echo "\n";

?>