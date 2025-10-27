<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css"/>
</head>
<body>
<?php
//$fd=fopen("test.txt","r");
//while(!feof($fd)){
//    $str=htmlentities(fgetc($fd));
//    echo $str;
//}
////fclose($fd);
//Поблочное считывание
//$str=htmlentities(file_get_contents("test.txt"));
//echo $str;
//Поблочное считывание
//$fd=fopen("test.txt","r") or die("Не удалось открыть файл")
//while (!feof($fd)){
//    $str=htmlentities(fread($fd, 600));
//}

//Запись
//$fd=fopen("hello.txt","w") or dir("Не удалось создать файл");
//$str="Привет мирный";
////fwrite($fd,$str);
//fputs($fd,$str);
//fclose($fd);

//Работа с указателем файла
//$fd=fopen("hello.txt","w+") or die("Unable to open file!");
//$str="Салам";
//fwrite($fd,$str);
//fseek($fd,0);
//fwrite($fd,"Хрю");
//fseek($fd,0,SEEK_END);
//fwrite($fd,$str);
//fclose($fd);

//Управление файлами и каталогами
//Перемещение файла
//if(!rename("hello.txt", "subdir/hello.txt"))
//    echo "Oшибка перемещения файла";
//else echo "Файл перемещен";

//Копирования файла
//if (copy("test.txt", "test_new.txt"))
//    echo "Копия файла создана";
//else echo "Ошибка ахутн"

//Delet file
//if(unlink("test_new.txt")) echo "Файл удален";
//else echo "Ахтун ошибка"

//Создание каталога
//if(mkdir("newdir")) echo "Каталог создан";
//else echo "ахтун ошибка";
//
//
//if(rmdir("newdir")) echo "Каталог удален";
//else echo "ахтун ошибка"


//$path=getcwd();
//if (is_dir($path)) {
//    if ($dh = opendir($path)) {
//        while (($file = readdir($dh)) !== false) {
//            if ($file != "."|| $file != "..") continue;
//            if(is_dir($file)) echo "каталог: $file<br>";
//            else echo "файл $file<br>";
//        }
//        closedir($dh);
//    }
//}
//echo $path;

//БЛокировка файла
$fd=fopen("hello.txt","r+") or dir("Не удалось открыть файл");
$str= "Привет мир";
if(flock($fd,LOCK_EX)){
    fseek($fd,0,SEEK_END);
    fwrite($fd,$str) or die("Ахтун");
    flock($fd,LOCK_UN);
}
fclose($fd);
?>

</body>
</html>
