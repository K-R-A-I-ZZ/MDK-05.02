<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>задача1</h2>
    <p>num = [69, 14, 228, 0, 10]</p>
    <?php 
        $num = [69, 14, 228, 0, 10];
        $res = array_slice($num, 0, array_search(0, $num) + 1);  //array_slice Выбирает срез массива и возвращает последовательность элементов массива array, определённую параметрами offset и length//
        print_r($res); //array_search() будет искать идентичные элементы в массиве haystack, если третьему параметру strict установили значение true.//
    ?>
    <h2>задача2</h2>
    <p>num = [69, 14, 228, 42, 10]</p>
    <?php 
        $num = [69, 14, 228, 42, 10];
        function multiply($carry, $item) { //carry это переменная хранящая в себе промежуточный результат вычислений//
           return $carry * $item; //Параметр содержит результирующее значение предыдущей итерации; при первой итерации содержит значение параметра initial.//
        } //При передаче аргумента initial функция использует значение аргумента в начале процесса, 1 - initial в данном случае//
        $res = array_reduce($num, 'multiply', 1); //Функция array_reduce() итеративно применяет callback-функцию к элементам массива array, чем сводит массив к единственному значению.//
        echo $res; 
    ?>
    <h2>задача3</h2>
    <p>$num = [69, 14, 22, 42, 10]</p>
    <?php 
        $num = [69, 14, 22, 42, 10];
        // поиск ключей мин. и макс. значений.//
        $minKey = array_search(min($num), $num);
        $maxKey = array_search(max($num), $num);
        $num = array_replace($num, [$minKey => $num[$maxKey], $maxKey => $num[$minKey]]); //Функция array_replace() создаёт новый массив, в которой записывает элементы для каждого ключа каждого входного массива.//
        print_r($num);
    ?>
    <h2>задача4</h2>
    <p>$num4 = [69, 0, 22, 42, 0, 0]</p>
    <?php 
        $num4 = [69, 0, 22, 42, 0, 0];
        $zero = array_keys($num4, 0, true); //Функция array_keys() возвращает числовые и строковые ключи массива array.//
        print_r($zero);
    ?>
    <h2>задача5</h2>
    <p>$num = [69, 0, 22, 42, 0, 0]</p>
    <?php 
        $num = [69, 0, 22, 42, 0, 0];
        //c помощью array_diff удоляем из массива всё что совпадает с массивом [0] //
        $num = array_values(array_diff($num, [0]));  
        print_r($num);
    ?>
    <h2>задача6</h2>
    <p>$num6 = [0 => 69, 2 => 22, 3 => 42]</p>
    <?php 
        $num6 = [0 => 69, 2 => 22, 3 => 42];
        $res = array_values($num6); //Функция array_values() возвращает значения массива array и индексирует массив с результатами целочисленными ключами.//
        print_r($res);
    ?>
    <h2>задача7</h2>
    <p>$num = [69, 14, 22, 42, 10]</p>
    <?php 
        $num = [69, 14, 22, 42, 10];
        function odd($num) {
            return $num % 2 !== 0;
        }
        $oddNums = array_filter($num, 'odd'); //Функция перебирает массив array и передаёт каждое значение в callback-функцию. Текущее значение массива array копируется в массив (array) с результатами, если callback-функция возвращает true.//
        $res = (count($oddNums) / count($num)) * 100; //count($oddNums) -- считает кол-во отобранных чисел, count($num) -- считает кол во символов в массиве//
        echo $res . '%';
    ?>
    <h2>задача8</h2>
    <p></p>
    <?php 
        $nums = [10.5, 2.0, 3.5, 4.1, 8.0, 1.4, 9.2, 5.0];
        //ниже - шаблон с ключами//
        $primeKey = array_fill_keys([2, 3, 5, 7, 11, 13, 17, 19], 0); //Создаёт и заполняет массив значением параметра value, используя значения массива keys в качестве ключей. valley - 0 keys - шаблон в []//
        echo array_sum(array_intersect_key($nums, $primeKey)); //Функция array_intersect_key() возвращает из массива array элементы с общими для каждого массива ключами.//
    ?>
</body>
</html>