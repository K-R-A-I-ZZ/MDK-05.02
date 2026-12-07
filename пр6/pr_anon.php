<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <H2>Задача1</H2>
    <p>[12, 69, 2, 1, 5]</p>
    <?php 
        $nums = [12, 69, 2, 1, 5];
        $res = array_filter($nums, function ($n) {      //Функция перебирает массив array и передаёт каждое значение в callback-функцию//
            return $n % 2 === 0;                        //Текущее значение массива array копируется в массив (array) с результатами, если callback-функция возвращает true.//
        });
        if ($res === []) {echo 'нет чётных чисел';}     //если переменная res = пусте то выводится 'нет чётных чисел'//
        else {
            print_r($res);
        }
    ?>
    <h2>Задача2</h2>
    <p>[6, 9, 4, 2]</p>
    <?php 
        $nums = [6, 9, 4, 2];
        $cub = array_map(function($n)                   //Функция array_map() возвращает массив (array), который содержит результаты обработки callback-функцией значений массива//
         {return $n ** 3;}, $nums);                     //возводим каждый элемент массива ($n) в куб (** 3)//
        print_r($cub)
    ?>
    <h2>задача3</h2>
    <p>[3, 2, 69,]</p>
    <?php 
        $nums = [3, 2, 69,];
        $count = count($nums);                         //Функция подсчитывает количество элементов в массиве//
        $sum = array_reduce($nums, function ($carry, $item) {return $carry + $item;}, 0);   //Функция array_reduce() итеративно применяет callback-функцию к элементам массива array, чем сводит массив к единственному значению.//
        $product = array_reduce($nums, function ($carry, $item) {return $carry * $item;}, 1); //Параметр содержит результирующее значение предыдущей итерации Параметр содержит значение текущей итерации.// 
        $mat = $sum / $count;           //initial последнее значение в reduce это то с чегоначинается подсчёт на первом шаге//
        $geo = $product ** (1 / $count);
        echo 'среднее арифметическое ', $mat, '<br>';
        echo 'среднее геометрическое ', $geo;
    ?>
    <h2>задача4</h2>
    <p>students = [
            ['name' => 'Вася', 'brith' => '2005', 'height' => '175'],
            ['name' => 'Игорь', 'birth' => '2005', 'height' => '169'],
            ['name' => 'Коля', 'birth' => '2005', 'height' => '200']
        ]</p>
    <?php 
        $students = [
            ['name' => 'Вася', 'brith' => '2005', 'height' => '175'],
            ['name' => 'Игорь', 'birth' => '2005', 'height' => '169'],
            ['name' => 'Коля', 'birth' => '2005', 'height' => '200']
        ];
        $height = array_filter($students, function($students) //Функция перебирает массив array и передаёт каждое значение в callback-функцию.//
         {return $students['height'] > 170;}); 
        $names = array_map(function ($students) //Функция array_map() возвращает массив (array), который содержит результаты обработки callback-функцией//
         {return $students['name'];}, $height);
        echo 'Кол-во студентов: ', count($height), "<br>";
        echo 'имена:'; print_r($names);  
    ?>
    <h2>задача5</h2>
    <p></p>
    <?php 
        $nums = [69, 42, -2, 0, -45];
        $zero = count(array_filter($nums, function($i)
         {return $i === 0;}));
        $max0 = count(array_filter($nums, function($i)
         {return $i > 0;}));
        $min0 = count(array_filter($nums, function($i)
         {return $i < 0;}));  
        echo "Кол-во отрицательных: ", $min0, "<br>";
        echo "Кол-во положительных: ", $max0, "<br>";
        echo "Кол-во нулей: ", $zero;
    ?>
    <h2>задача6</h2>
    <p>nums = [69, 52, 42, 10, 5, -2, 0, -45]</p>
    <?php 
        $nums = [69, 52, 42, 10, 5, -2, 0, -45];
        $k = 5;
        $ravk = count(array_filter($nums, function($i) use ($k)
         {return $i === $k;}));
        $maxk = count(array_filter($nums, function($i) use ($k)
         {return $i > $k;}));
        $mink = count(array_filter($nums, function($i) use ($k)
         {return $i < $k;}));  
        echo "меньше К: ", $mink, "<br>";
        echo "больше К: ", $maxk, "<br>";
        echo "равен К: ", $ravk;
    ?>
    <h2>Задача7</h2>
    <p></p>
    <?php 
        $nums = [69, 52, 42, 10, 5, -2, 0, -45];
        $m = 5;
        $l = 1;
        $n = 7;
        $filter = array_filter($nums, function ($item) use ($m, $l, $n)
        {return ($item % $m === 0) && ($item >= $l) && ($item <= $n);});
        $count = count($filter);
        echo "Кол-во элементов: $count";
    ?>
</body>
</html>