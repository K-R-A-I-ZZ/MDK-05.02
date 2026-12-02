<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <h1>анонимная функция</h1> 
   <h2>анонимная функция в коллбэках</h2>
   <?php 
        $nums = [23, 7, 889, 4, 55];
        $res = array_map(function($item){
            return $item ** 2;
        }, $nums);
        print_r($res);
   ?>
   <p>отфильтруйте массив, что бы в него попали числа меньше 30 используя анонимную функцию</p>
   <?php 
    $filter = array_filter($nums, function($item) {
        return $item < 30;
    });
    print_r($filter)
   ?>
</body>
</html>