<?php

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=solomono_test2;charset=utf8',
        'root',
        'rootroot',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->query('SELECT * FROM categories');
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (\Throwable $th) {
    var_dump($th);
}

$children = [];

foreach ($categories as $category) {
    $parent = (int)$category['parent_id'];
    $id = (int)$category['categories_id'];

    $children[$parent][] = $id;
}


function setByPath(array $array, array $path, $key, $value)
{
    if (!$path) {
        $array[$key] = $value;
        return $array;
    }

    $current = &$array;

    foreach ($path as $p) {
        if (!isset($current[$p])) {
            $current[$p] = [];
        }
        $current = &$current[$p];
    }

    $current[$key] = $value;

    return $array;
}

$result = [];
$stack = [];

//Створюємо стек найстарших категорій
foreach ($children[0] ?? [] as $root) {
    $stack[] = [$root, []];
}

$i = 1;
//Проходимо по найстаршим категоріям
//Використовуємо безкінечний цикл, тому що будемо додавати підкатегорії
while ($stack) {
    //беремо нижню категорію і видаляємо її з масиву, як тільки всі категорії закінчаться вийдемо з циклу
    [$id, $path] = array_pop($stack);
    
    if (!empty($children[$id])) {

        $result = setByPath($result, $path, $id, []);
        //отримуємо підкатегорії і додаємо їх до початкового массиву
        foreach ($children[$id] as $child) {
            $newPath = $path;
            $newPath[] = $id;
            $stack[] = [$child, $newPath];
        }

    } else {

        $result = setByPath($result, $path, $id, $id);

    }
    $i++;
}

var_dump($result);


