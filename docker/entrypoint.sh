#!/bin/bash

# 若存在GZCTF_FLAG变量时
if [ -n "$GZCTF_FLAG" ]; then
    # 将GZCTF_FLAG变量的值写入flag.php的aicx变量中
    echo "<?php" > /var/www/html/flag.php
    echo "\$aicx = \"$GZCTF_FLAG\";" >> /var/www/html/flag.php
    echo "//我遗憾这故事又得结束在那下一页" >> /var/www/html/flag.php
    echo "//可惜在看到你的那一瞬间，我的心脏停止了一秒" >> /var/www/html/flag.php
    echo "//bWlzc3ko5q2k5Li65LqM5YiG5LmL5LiAKQ==" >> /var/www/html/flag.php
    echo "?>" >> /var/www/html/flag.php
    echo "使用GZCTF_FLAG变量作为flag"
else
    # 默认flag
    echo "使用默认flag"
fi

# 启动Apache服务
apache2ctl -D FOREGROUND