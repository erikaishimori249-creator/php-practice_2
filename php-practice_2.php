<?php
// Q1 tic-tac問題
for ($i = 1; $i <= 100; $i++) {
    if ($i % 4 === 0 && $i % 5 === 0) {
        echo 'tic-tac';
    }elseif ($i % 4 === 0) {
        echo 'tic';
    }elseif ($i % 5 === 0) {
        echo 'tac';
    }else {
        echo $i;
    }
 echo "\n";
}

// Q2 多次元連想配列
 //Q2-1
  echo $personalInfos[1]['name'] . 'の電話番号は' . $personalInfos[1]['tel'] . 'です。';
 //Q2-2
  foreach ($personalInfos as $index => $info){
      $number = $index + 1;
      echo "{$number}番目の{$info['name']}のメールアドレスは{$info['mail']}で、電話番号は{$info['tel']}です。\n";
  }
 //Q2-3
  foreach ($personalInfos as $index => $info) {
    $personalInfos[$index]['age'] = $ageList[$index];
  }

// Q3 オブジェクト-1
$student = new Student(120, '山田');
echo '学籍番号' . $student->studentId . '番の生徒は' . $student->studentName . 'です。';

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

    public function attend($subject)
    {
        echo "{$this->studentName}は{$subject}の授業に参加しました。学籍番号：{$this->studentId}";
    }
}

$yamada = new Student(120, '山田');
$yamada->attend('PHP');

// Q5 定義済みクラス
$date = new DateTime('-1 month');
echo $date->format('Y-m-d');

// Q5-2
$today = new DateTime('today');
$targetDate = new DateTime('1992-04-25');
$interval = $today->diff($targetDate);
echo $interval->format('あの日から%a日経過しました。');

?>