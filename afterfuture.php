<?php
// 设置要下载的文件名
echo "<h1>你知道这意味着什么的</h1>";
$filename = 'well.jpg';

// 检查文件是否存在
if (file_exists($filename)) {
    
    // 设置HTTP头部信息，告知浏览器下载文件
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream'); // 通用二进制流类型，触发下载
    header('Content-Disposition: attachment; filename="' . basename($filename) . '"'); // 指定下载时的文件名
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($filename)); // 指定文件大小
    
    // 清空输出缓冲区，确保文件数据正确输出
    ob_clean();
    flush();
    
    // 读取文件并输出到浏览器
    readfile($filename);
    exit; // 终止脚本，避免后续输出污染文件内容
    
} else {
    // 文件不存在时的处理
    header("HTTP/1.0 404 Not Found");
    echo "抱歉，文件不存在，无法下载。";
    exit;
}
?>