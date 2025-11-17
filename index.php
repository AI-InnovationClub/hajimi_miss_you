<?php
echo "<h1>我想你365天外加65秒，感觉越痛反而越珍惜在一起的每秒</h1>";
error_reporting(0);
$file = $_GET['file'] ?? null;

if(isset($file)){

    $allowed_pattern = '/^php:\/\/filter\/(?:[a-zA-Z0-9_=\-\+\.\/]+)?resource=flag\.php$/i';
    
    if (preg_match($allowed_pattern, $file) && stripos($file, 'resource=flag.php') !== false) {

        if (strpos($file, '../') === false && strpos($file, '..\\') === false) {
            include($file);
        } else {
            echo "Too much pain, I can't show you the flag - path traversal detected.";
            exit();
        }
    } else {

        if(stristr($file, "php://input") || stristr($file, "data://") || stristr($file, "phar://") || stristr($file, "zip://")){
            echo "换个协议试一下呢";
        } else {
            echo "抱歉，你只能访问特定的文件，比如flag.php呢";
        }
        exit();
    }
} else {
    echo "<h3>检测到文件flag.php,file=flag{N52TGNRVFZYGQ4A=}</h3>";
    echo "<!-- 我遗憾没能握住想要握住的那一切 -->";
}
?>