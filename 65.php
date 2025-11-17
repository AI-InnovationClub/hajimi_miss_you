<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>65.php - 入侵者证据</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier New', monospace;
        }
        
        body {
            background: #0a0a0a;
            color: #00ff00;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(0, 80, 0, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(0, 40, 80, 0.1) 0%, transparent 40%);
        }
        
        .container {
            max-width: 900px;
            width: 100%;
            background: rgba(10, 15, 10, 0.95);
            border: 1px solid #00ff00;
            border-radius: 5px;
            padding: 30px;
            box-shadow: 0 0 30px rgba(0, 255, 0, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #00ff00;
            position: relative;
        }
        
        .header h1 {
            font-size: 2.5rem;
            color: #00ff00;
            text-shadow: 0 0 10px #00ff00;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #88ff88;
            font-size: 1.1rem;
        }
        
        .timestamp {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 0.9rem;
            color: #888888;
        }
        
        .evidence-section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 1.3rem;
            color: #ffff00;
            margin-bottom: 15px;
            padding-left: 10px;
            border-left: 3px solid #ffff00;
        }
        
        .evidence-item {
            background: rgba(0, 20, 0, 0.3);
            padding: 15px;
            margin-bottom: 15px;
            border-left: 3px solid #00ff00;
            border-radius: 0 5px 5px 0;
        }
        
        .evidence-item.critical {
            border-left-color: #ff4444;
            background: rgba(40, 0, 0, 0.3);
        }
        
        .evidence-title {
            font-weight: bold;
            color: #00ffff;
            margin-bottom: 5px;
        }
        
        .evidence-content {
            margin-left: 10px;
        }
        
        .code-block {
            background: #001100;
            padding: 10px;
            border-radius: 3px;
            margin: 10px 0;
            overflow-x: auto;
            border: 1px solid #003300;
        }
        
        .flag-section {
            text-align: center;
            padding: 20px;
            background: rgba(0, 40, 0, 0.5);
            border: 2px dashed #00ff00;
            border-radius: 5px;
            margin: 30px 0;
        }
        
        .flag {
            font-family: monospace;
            font-size: 1.8rem;
            color: #ffff00;
            text-shadow: 0 0 5px #ffff00;
            margin: 15px 0;
            letter-spacing: 2px;
        }
        
        .network-log {
            background: #000;
            padding: 10px;
            border-radius: 3px;
            margin: 10px 0;
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #333;
        }
        
        .log-entry {
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        
        .log-time {
            color: #888;
        }
        
        .log-ip {
            color: #00ffff;
        }
        
        .log-action {
            color: #ff4444;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #00ff00;
            color: #888;
            font-size: 0.9rem;
        }
        
        .hint {
            color: #ffaa00;
            font-style: italic;
            margin: 10px 0;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #00ff00;
            text-decoration: none;
            padding: 5px 10px;
            border: 1px solid #00ff00;
            border-radius: 3px;
            transition: all 0.3s;
        }
        
        .back-link:hover {
            background: #00ff00;
            color: #000;
        }
        
        .blink {
            animation: blink 1s infinite;
        }
        
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .terminal {
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: repeating-linear-gradient(
                0deg,
                rgba(0, 255, 0, 0.03),
                rgba(0, 255, 0, 0.03) 1px,
                transparent 1px,
                transparent 2px
            );
            pointer-events: none;
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="terminal"></div>
    <div class="container">
        <div class="header">
            <div class="timestamp">最后更新: 2025-11-21 16:15:33</div>
            <h1>65.php - 入侵者证据文件</h1>
            <p>猫爹的安全审计报告 · 想你365-424事件</p>
        </div>
        
        <div class="evidence-section">
            <h2 class="section-title">🕵️ 入侵事件摘要</h2>
            <div class="evidence-item">
                <div class="evidence-title">事件编号:</div>
                <div class="evidence-content">INCIDENT-20251121-424</div>
            </div>
            <div class="evidence-item">
                <div class="evidence-title">入侵时间:</div>
                <div class="evidence-content">2025-11-21 16:15:32</div>
            </div>
            <div class="evidence-item">
                <div class="evidence-title">攻击类型:</div>
                <div class="evidence-content">SQL注入 + 未授权访问</div>
            </div>
        </div>
        
        <div class="evidence-section">
            <h2 class="section-title">🔍 攻击者信息</h2>
            <div class="evidence-item">
                <div class="evidence-title">攻击者IP:</div>
                <div class="evidence-content">192.168.1.105 (经核实为VPN出口节点)</div>
            </div>
            <div class="evidence-item">
                <div class="evidence-title">真实身份:</div>
                <div class="evidence-content">李某 - 前程序员男友</div>
            </div>
            <div class="evidence-item">
                <div class="evidence-title">攻击动机:</div>
                <div class="evidence-content">报复性入侵 + 商业数据窃取</div>
            </div>
        </div>
        
        <div class="evidence-section">
            <h2 class="section-title">💻 攻击技术细节</h2>
            <div class="evidence-item critical">
                <div class="evidence-title">使用的SQL注入Payload:</div>
                <div class="code-block">admin' OR '1'='1' --</div>
            </div>
            <div class="evidence-item">
                <div class="evidence-title">漏洞位置:</div>
                <div class="evidence-content">/admin/login.php 第42行</div>
                <div class="code-block">
                    // 存在漏洞的代码:<br>
                    $query = "SELECT * FROM users WHERE username='" . $_POST['username'] . "' AND password='" . md5($_POST['password']) . "'";
                </div>
            </div>
            <div class="evidence-item">
                <div class="evidence-title">访问的文件:</div>
                <div class="evidence-content">
                    <ul>
                        <li>/admin/dashboard.php</li>
                        <li>/admin/user_list.php</li>
                        <li>/admin/backup.zip</li>
                        <li>/secret/chat_logs.db</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="evidence-section">
            <h2 class="section-title">📊 网络活动日志</h2>
            <div class="network-log">
                <div class="log-entry"><span class="log-time">20:15:32</span> <span class="log-ip">192.168.1.105</span> <span class="log-action">SQL注入尝试</span></div>
                <div class="log-entry"><span class="log-time">20:15:45</span> <span class="log-ip">192.168.1.105</span> <span class="log-action">登录成功 - 管理员账户</span></div>
                <div class="log-entry"><span class="log-time">20:16:12</span> <span class="log-ip">192.168.1.105</span> <span class="log-action">下载文件: /admin/backup.zip</span></div>
                <div class="log-entry"><span class="log-time">20:16:30</span> <span class="log-ip">192.168.1.105</span> <span class="log-action">访问数据库: chat_logs.db</span></div>
                <div class="log-entry"><span class="log-time">20:16:45</span> <span class="log-ip">192.168.1.105</span> <span class="log-action">执行查询: SELECT * FROM messages</span></div>
                <div class="log-entry"><span class="log-time">20:17:00</span> <span class="log-ip">192.168.1.105</span> <span class="log-action">尝试访问: /secret/65.php</span></div>
                <div class="log-entry"><span class="log-time">20:17:12</span> <span class="log-ip">192.168.1.105</span> <span class="log-action">触发警报系统</span></div>
                <div class="log-entry"><span class="log-time">20:17:20</span> <span class="log-ip">192.168.1.105</span> <span class="log-action">连接断开</span></div>
            </div>
        </div>
        
        <div class="evidence-section">
            <h2 class="section-title">🛡️ 安全建议</h2>
            <div class="evidence-item">
                <div class="evidence-content">
                    <ol>
                        <li>立即修复SQL注入漏洞，使用参数化查询</li>
                        <li>加强身份验证机制，添加二次验证</li>
                        <li>监控IP地址 192.168.1.105 的后续活动</li>
                        <li>对敏感文件进行加密存储</li>
                        <li>建立完善的安全审计日志系统</li>
                    </ol>
                </div>
            </div>
        </div>
        
        <div class="flag-section">
            <h3>🎯 调查完成</h3>
            <p>入侵者身份已确认，证据收集完毕</p>
            <div class="flag">后续:end.php</div>
            <a class="back-link" href="end.php">点此前往</a>
            <p class="hint">你成功找到了入侵者的证据</p>
        </div>
        
        <div class="footer">
            <p>猫爹安全实验室 · 想你365-424事件调查报告</p>
            <p>文件ID: 65.php · 保密级别: 最高</p>
            <a href="javascript:history.back()" class="back-link">返回聊天记录</a>
        </div>
    </div>

    <script>
        // 模拟终端闪烁效果
        document.addEventListener('DOMContentLoaded', function() {
            const terminal = document.querySelector('.terminal');
            setInterval(() => {
                terminal.style.opacity = Math.random() > 0.5 ? '0.3' : '0.5';
            }, 100);
            
            // 模拟打字机效果显示flag
            setTimeout(() => {
                const flagElement = document.querySelector('.flag');
                const originalFlag = flagElement.textContent;
                flagElement.textContent = '';
                
                let i = 0;
                const typeWriter = setInterval(() => {
                    if (i < originalFlag.length) {
                        flagElement.textContent += originalFlag.charAt(i);
                        i++;
                    } else {
                        clearInterval(typeWriter);
                    }
                }, 100);
            }, 2000);
        });
    </script>
</body>
</html>