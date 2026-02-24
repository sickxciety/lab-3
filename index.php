<?php
// index.php
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Скачивание файлов</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        ul { list-style-type: none; padding: 0; }
        li { margin: 10px 0; }
        a { text-decoration: none; color: #007bff; font-size: 18px; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h1>Список файлов для скачивания</h1>
    <ul>
        <li><a href="download.php?file=document.pdf">Скачать документ (PDF)</a></li>
        <li><a href="download.php?file=archive.zip">Скачать архив (ZIP)</a></li>
        <li><a href="download.php?file=image.jpg">Скачать изображение (JPG)</a></li>
    </ul>
</body>
</html>