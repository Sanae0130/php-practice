<?php
// Q1 tic-tac問題
echo '1から100までのカウントを開始します' . "\n";

for ($i = 1; $i <= 100; $i++) {
  if($i % 4 === 0 && $i % 5 === 0) {
    echo 'tic-tac' . "\n";  
  } elseif ($i % 4 === 0){
    echo 'tic' . "\n";
  } elseif ($i % 5 === 0) {
    echo 'tac' . "\n";
  } else {
    echo $i . "\n";
  }
}

// Q2 多次元連想配列

$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];

// 問題1
echo $personalInfos[1]['name'] . 'の電話番号は'. $personalInfos[1]['tel'] . 'です。' . "\n";

// 問題2

$number = 1;

foreach ($personalInfos as $information) {
  echo $number . '番目の' . $information['name'] . 'のメールアドレスは' . $information['mail'] . 'で、電話番号は' . $information['tel'] . 'です。' . "\n";
  $number++;
}

// 問題3

$ageList = [25, 30, 18];

foreach ($personalInfos as $key => $Value) {
    $personalInfos[$key]['age'] = $ageList[$key];
}

var_dump($personalInfos);

// Q3 オブジェクト-1

class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend()
    {
        echo '授業に出席しました。';
    }
}

$student = new Student(120, '山田');
echo '学籍番号' . $student->studentId . '番の生徒は' . $student->studentName . 'です。'. "\n";

// Q4 オブジェクト-2

class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($program)
    {
        echo $this->studentName . 'は' . $program . 'の授業に参加しました。学籍番号：' . $this->studentId . "\n";
    }
}

$yamada = new Student(120, '山田');
$yamada->attend('PHP');

// Q5 定義済みクラス
// 問題1

$date = new DateTime();
$date->modify('-1 month');
echo $date->format('Y-m-d' . "\n");

// 問題2

$time1 = new DateTime('1992-04-25');
$time2 = new DateTime();

$diff = $time1->diff($time2);
echo $diff->format('あの日から%a日経過しました。');

?>
