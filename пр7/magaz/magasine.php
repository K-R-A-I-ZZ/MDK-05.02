<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>задача1</h2>
    <?php 
        $products = [
            ['name' => 'шампунь жумайсынба',
             'category' => 'Уход за волосами',
             'price' => '1500',
             'brand' => 'жумайсынба',
             'imageURL' => 'img/жумайсынба.png',
             'stock' => true,
             'offer' => '15%'],
             ['name' => 'масло для волос 100мл',
             'category' => 'Уход за волосами',
             'price' => '1159',
             'brand' => 'Londa',
             'imageURL' => 'img/maslo.png',
             'stock' => false,
             'offer' => ''],
             ['name' => 'Маска для волос',
             'category' => 'Уход за волосами',
             'price' => '1890',
             'brand' => 'Kapous',
             'imageURL' => 'img/maska.png',
             'stock' => true,
             'offer' => ''],
             ['name' => 'Гель лак (красный)',
             'category' => 'Маникюр и педикюр',
             'price' => '600',
             'brand' => 'Kodi',
             'imageURL' => 'img/kodi.png',
             'stock' => true,
             'offer' => 'Акция 1+1 = 3'],
             ['name' => 'База для лака',
             'category' => 'Маникюр и педикюр',
             'price' => '590',
             'brand' => 'Kodi',
             'imageURL' => 'img/baza_kodi.png',
             'stock' => true,
             'offer' => ''],
             ['name' => 'Пилка для ногтей',
             'category' => 'Маникюр и педикюр',
             'price' => '85',
             'brand' => 'Stalkes',
             'imageURL' => 'img/пилка.png',
             'stock' => true,
             'offer' => 'Скидка 10%'],
             ['name' => 'Сыворотка увлажняющая',
             'category' => 'Уход за кожей',
             'price' => '2300',
             'brand' => 'Aravia',
             'imageURL' => 'img/aravia.png',
             'stock' => true,
             'offer' => ''],
             ['name' => 'Маска с коллагеном',
             'category' => 'Уход за кожей',
             'price' => '1150',
             'brand' => 'Librederm',
             'imageURL' => 'img/librederm.png',
             'stock' => false,
             'offer' => 'Скидка 20%'],
             ['name' => 'Фен профессианальный',
             'category' => 'Оборудование',
             'price' => '6800',
             'brand' => 'Dyson',
             'imageURL' => 'img/дайсон.png',
             'stock' => true,
             'offer' => 'Подарок при покупке'],
             ['name' => 'Лампа для сушки ногтей',
             'category' => 'Оборудование',
             'price' => '2450',
             'brand' => 'SUNUV',
             'imageURL' => 'img/lamp.png',
             'stock' => true,
             'offer' => '']
        ]
    ?>
    <h2>задача2</h2>
    <?php 
        $lines = array_map(function ($item)
        {return $item['name'] . ' - ' . $item['category'] . ' - ' . $item['price'] . ' - ' . $item['brand'] . "<br>\n";}, $products);
        echo implode("<br>\n", $lines);
    ?>
    <h2>задача3</h2>
    <?php 
       $rows = array_map(function ($item) {$cells = [
        $item['name'],
        $item['category'],
        $item['brand'],
        $item['price'] . 'p'
       ];
       return '<tr><td>' . implode('</td><td>', $cells) . '</td></tr>';}, $products);
       echo "<table border='1'>";
       echo "<tr><th>Наименование</th><th>Категория</th><th>Бренд</th><th>Цена</th></tr>";
       echo implode("\n", $rows);
       echo "</table>"
    ?>
    <h2>задача4</h2>
    <p>categories:  <br>
            Уход за волосами,<br>
            Маникюр и педикюр,<br>
            Уход за кожей,<br>
            Оборудование,<br>
            премиальная косметика.
        </p>
    <form>
        <input name="category">   
    </form>
    <?php 
        $categories = [
            'Уход за волосами',
            'Маникюр и педикюр',
            'Уход за кожей',
            'Оборудование',
            'премиальная косметика'
        ];
        if(isset($_GET['category']) && $_GET['category'] != '') {
            $search = $_GET['category'];
            if (!in_array($search, $categories)) {
                echo "ничего не найдено";
            } else {
                $filter = array_filter($products, function ($item) use ($search) {return $item['category'] === $search;});
                if (count($filter) === 0) {
                    echo "в категории нет товаров";
                } else {
                    $lines = array_map(function ($item) {return $item['name'] . '-' . $item['brand'] . '-' . $item['price'];}, $filter);
                    echo implode("<br>", $lines);
                }
            }
        }
    ?>
    <h2>задача5</h2>
    <form>
        <input name="product_name">
    </form>
    <?php 
        if(isset($_GET['product_name']) && $_GET['product_name'] !== '') {
             $search = $_GET['product_name'];
             //$matched = array_filter($product, function ($item) use ($search) {return $item['name'] === $search;});
        }
    ?>
    </body>
</body>
</html>