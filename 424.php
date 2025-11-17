<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>加密聊天记录</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Consolas, monospace;
        }
        
        body {
            background: #0c0c0c;
            color: #00ff00;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(28, 58, 92, 0.1) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(28, 92, 58, 0.1) 0%, transparent 20%);
        }
        
        .container {
            max-width: 800px;
            width: 100%;
            background: rgba(10, 15, 20, 0.9);
            border: 1px solid #00ff00;
            border-radius: 5px;
            box-shadow: 0 0 20px rgba(0, 255, 0, 0.2);
            overflow: hidden;
        }
        
        header {
            background: linear-gradient(90deg, #001100, #003300);
            padding: 15px 20px;
            border-bottom: 1px solid #00ff00;
            text-align: center;
        }
        
        h1 {
            font-size: 1.8rem;
            margin-bottom: 5px;
            text-shadow: 0 0 10px #00ff00;
        }
        
        .subtitle {
            color: #88ff88;
            font-size: 0.9rem;
        }
        
        .chat-container {
            height: 500px;
            overflow-y: auto;
            padding: 15px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .message {
            max-width: 80%;
            padding: 10px 15px;
            border-radius: 10px;
            position: relative;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .message.self {
            align-self: flex-end;
            background: rgba(0, 80, 0, 0.5);
            border: 1px solid #00cc00;
        }
        
        .message.other {
            align-self: flex-start;
            background: rgba(20, 20, 40, 0.5);
            border: 1px solid #4444ff;
        }
        
        .message-header {
            font-size: 0.8rem;
            margin-bottom: 5px;
            opacity: 0.7;
        }
        
        .message-content {
            line-height: 1.4;
        }
        
        .hidden-link {
            color: #444444;
            text-decoration: none;
            font-size: 0.8rem;
            margin-top: 10px;
            display: inline-block;
            transition: color 0.3s;
        }
        
        .hidden-link:hover {
            color: #00ff00;
        }
        
        .login-form {
            background: rgba(0, 20, 0, 0.7);
            padding: 20px;
            border-top: 1px solid #00ff00;
            display: none;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 8px 10px;
            background: rgba(0, 0, 0, 0.7);
            border: 1px solid #00ff00;
            color: #00ff00;
            border-radius: 3px;
        }
        
        button {
            background: #003300;
            color: #00ff00;
            border: 1px solid #00ff00;
            padding: 8px 15px;
            cursor: pointer;
            border-radius: 3px;
            transition: all 0.3s;
        }
        
        button:hover {
            background: #00ff00;
            color: #003300;
        }
        
        .admin-panel {
            display: none;
            padding: 20px;
            background: rgba(0, 10, 20, 0.9);
            border-top: 1px solid #ff4444;
        }
        
        .admin-message {
            background: rgba(80, 0, 0, 0.5);
            border: 1px solid #ff4444;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .hint {
            font-size: 0.8rem;
            color: #888888;
            margin-top: 10px;
            font-style: italic;
        }
        
        .typing {
            display: inline-block;
            width: 10px;
            height: 15px;
            background: #00ff00;
            animation: blink 1s infinite;
            margin-left: 5px;
        }
        
        @keyframes blink {
            0%, 100% { opacity: 0; }
            50% { opacity: 1; }
        }
        
        .file-link {
            color: #ffaa00;
            text-decoration: underline;
            cursor: pointer;
        }
        
        .secret-message {
            display: none;
            background: rgba(80, 80, 0, 0.3);
            border: 1px solid #ffff00;
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>加密聊天记录</h1>
            <p class="subtitle">想你365-424 · 黑客耄耋的加密爱情</p>
        </header>
        
        <div class="chat-container" id="chatContainer">
            <!-- 聊天记录将通过JavaScript动态生成 -->
        </div>
        
        <div class="login-form" id="loginForm">
            <h3>管理员登录</h3>
            <div class="form-group">
                <label for="username">用户名:</label>
                <input type="text" id="username" placeholder="输入用户名">
            </div>
            <div class="form-group">
                <label for="password">密码:</label>
                <input type="password" id="password" placeholder="输入密码">
            </div>
            <button onclick="login()">登录</button>
            <p class="hint">提示: 你还记得耄耋的日记里写的什么嘛？</p>
        </div>
        
        <div class="admin-panel" id="adminPanel">
            <div class="admin-message">
                <h3>你能找到这里，证明我的账号早就被入侵了，这就是因果</h3>
                <p>最后还是要拜托你，帮我把入侵的那个人逮到，我想我藏在65.php的那个东西能帮到你</p>
            </div>
            <div>
                <p>系统日志:</p>
                <ul>
                    <li>2023-04-24 20:15:32 - 异常登录尝试 from IP: 192.168.1.105</li>
                    <li>2023-04-24 20:16:45 - 数据导出操作 detected</li>
                    <li>2023-04-24 20:17:12 - 文件 <a href="65.php">65.php</a> 被访问</li>
                    <li>2023-04-24 20:18:03 - 用户会话异常终止</li>
                </ul>
            </div>
            <p class="hint">提示: 访问 65.php 获取更多线索</p>
        </div>
    </div>

    <script>
        // 模拟聊天记录
        const chatMessages = [
            { sender: "猫爹", time: "2022-04-24 19:30:15", content: "你的语句有3处错误，要学吗？", type: "self" },
            { sender: "她", time: "2022-04-24 19:31:22", content: "(害羞的表情包)", type: "other" },
            { sender: "猫爹", time: "2022-04-24 19:35:40", content: "看来你不是真的黑客，只是个好奇的小猫", type: "self" },
            { sender: "她", time: "2022-04-24 19:36:50", content: "被发现了...我只是个美术生", type: "other" },
            { sender: "她", time: "2022-04-24 19:37:15", content: "前男友是程序员，我想用这种方式引起他注意", type: "other" },
            { sender: "猫爹", time: "2022-04-24 19:38:30", content: "那你找对人了，我可以教你真正的黑客技术", type: "self" },
            { sender: "猫爹", time: "2022-04-24 19:40:05", content: "不过有个条件——学成后第一个要黑的是我的系统", type: "self" },
            { sender: "她", time: "2022-04-24 19:41:20", content: "为什么？", type: "other" },
            { sender: "猫爹", time: "2022-04-24 19:42:10", content: "因为最好的安全专家，都曾经是顶尖的黑客", type: "self" },
            { sender: "系统", time: "2025-11-21 12:12:20", content: "检测到异常登录尝试，<a href='#' class='hidden-link' onclick='showLogin()'>查看详情</a>", type: "system" }
        ];
        
        // 初始化聊天记录
        const chatContainer = document.getElementById('chatContainer');
        
        function displayMessages() {
            chatContainer.innerHTML = '';
            
            chatMessages.forEach((msg, index) => {
                setTimeout(() => {
                    const messageDiv = document.createElement('div');
                    messageDiv.className = `message ${msg.type}`;
                    
                    messageDiv.innerHTML = `
                        <div class="message-header">${msg.sender} · ${msg.time}</div>
                        <div class="message-content">${msg.content}</div>
                    `;
                    
                    chatContainer.appendChild(messageDiv);
                    chatContainer.scrollTop = chatContainer.scrollHeight;
                }, index * 800);
            });
            
            // 最后显示系统提示
            setTimeout(() => {
                const hintDiv = document.createElement('div');
                hintDiv.className = 'message system';
                hintDiv.innerHTML = `
                    <div class="message-header">系统 · 2025-11-21 12:12:24</div>
                    <div class="message-content">
                        检测到攻击痕迹，<span class="file-link" onclick="showSecretMessage()">查看详细报告</span>
                    </div>
                `;
                chatContainer.appendChild(hintDiv);
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }, chatMessages.length * 800 + 500);
        }
        
        // 显示登录表单
        function showLogin() {
            document.getElementById('loginForm').style.display = 'block';
        }
        
        // 显示秘密信息
        function showSecretMessage() {
            const secretDiv = document.createElement('div');
            secretDiv.className = 'secret-message';
            secretDiv.innerHTML = `
                <h4>安全审计报告</h4>
                <p>检测到SQL注入攻击，攻击者使用了以下payload:</p>
                <p><code>admin' OR '1'='1' --</code></p>
                <p>攻击者IP: 192.168.1.105</p>
                <p>攻击时间: 2025-11-21 16:15:32</p>
                <p>受影响文件: 65.php (包含关键证据)</p>
            `;
            chatContainer.appendChild(secretDiv);
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }
        
        // 模拟登录（存在SQL注入漏洞）
        function login() {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            // 模拟SQL注入漏洞 - 使用经典万能密码
            if (username.includes("' OR '1'='1") || password.includes("' OR '1'='1")) {
                document.getElementById('loginForm').style.display = 'none';
                document.getElementById('adminPanel').style.display = 'block';
            } else if (username === "admin" && password === "424365") {
                document.getElementById('loginForm').style.display = 'none';
                document.getElementById('adminPanel').style.display = 'block';
            } else {
                alert("登录失败！用户名或密码错误。");
            }
        }
        
        // 页面加载完成后显示聊天记录
        window.onload = function() {
            displayMessages();
            
        };
    </script>
</body>
</html>