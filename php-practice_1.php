<?php
// Q1 変数と文字列
// $name = '「福島」';
// echo "私の名前は $name です。\n";
$name = '「福島」';
echo '私の名前は' . $name . 'です。'. "\n";

// Q2 四則演算
$x =  5;
$y =  4;

$num = ($x * $y);
var_dump($sum);
var_dump($num / 2);

// Q3 日付操作
echo date('現在の時刻は、Y年m月d日 H時i分s秒です。' . "\n");

// Q4 条件分岐-1 if文

$device = 'windows';

if ($device === 'windows') {
  echo '使用OSは、windowsです。';
}
if ($device === 'mac') {
  echo '使用OSは、macです。';
} 
if ($device !== 'windows' && $device !== 'mac') {
  echo 'どちらでもありません。';
}

// $device = 'windows';

// if($device === 'windows') {
//   echo '使用OSは、windowsです。';
// } elseif ($device === 'mac') {
//   echo '使用OSは、macです。';
// } else {
//   echo 'どちらでもありません。';
// // }

// Q5 条件分岐-2 三項演算子

$age = 36;
$message = ($age > 18 ) ? '成人です。！' : '未成年です。！';

echo $message;

// Q6 配列

$kanto = ['東京都', '茨城県', '栃木県', '千葉県', '埼玉県', '群馬県', '神奈川県'];

echo $kanto[2] . 'と' . $kanto[3] . 'は関東地方の都道府県です。' . "\n";

// Q7 連想配列-1

$kanto = [
  '東京都' => '新宿区',
  '神奈川県' => '横浜市',
  '千葉県' => '千葉市',
  '埼玉県' => 'さいたま市',
  '栃木県' => '宇都宮市',
  '群馬県' => '前橋市',
  '茨城県' => '水戸市',
];

foreach ($kanto as $prefecture => $city) {
  echo $city . "\n";
}

// Q8 連想配列-2

$keys = array_keys($kanto);

for ($i = 0; $i < count($keys); $i++) {
  if($i === 3) {
    echo $keys[$i] . 'の県庁所在地は、' . $kanto[$keys[$i]] . 'です。' . "\n";
  }
}

// Q9 連想配列-3

$kanto = [
  '東京都' => '新宿区',
  '神奈川県' => '横浜市',
  '千葉県' => '千葉市',
  '埼玉県' => 'さいたま市',
  '栃木県' => '宇都宮市',
  '群馬県' => '前橋市',
  '茨城県' => '水戸市',
  '北海道' => '札幌',
  '宮城県' => '仙台',
];

$kantoList = ['東京都','神奈川県','千葉県','埼玉県','栃木県','群馬県','茨城県'];

foreach ($kanto as $prefecture => $city) {
    if (in_array($prefecture, $kantoList)) {
        echo $prefecture . 'の県庁所在地は、' . $city . "です。\n";
    } else {
        echo $prefecture . "は関東地方ではありません。\n";
    }
}

// Q10 関数-1

function hello($name) {
    echo $name . 'こんにちは。' . "\n";
}
    
hello('日向さん、');
hello('島崎さん、');

// Q11 関数-2

function calcTaxInPrice($price) {
    return $price * 1.1;
}

$price = 1000;
$taxInPrice = calcTaxInPrice($price);
echo $price . '円の商品の税込価格は' . $taxInPrice . '円です。' . "\n";

// Q12 関数とif文

function distinguishNum($number) {
    if($number % 2 === 0) {
        return $number . 'は偶数です。';
    }else{
        return $number . 'は奇数です。';
    }
}

echo distinguishNum(11) . "\n";
echo distinguishNum(24) . "\n";

// Q13 関数とswitch文

function evaluateGrade($grade) {
  switch ($grade) {
    case 'A':

    case 'B':
       return '合格です';

    case 'C':
    return '合格ですが追加課題があります';

    case 'D':
    return '不合格です。';

    default:
    return '判定不確定です。講師に問い合わせてください。';
  }
}

echo evaluateGrade('A') . "\n";
echo evaluateGrade('F') . "\n";

?>