<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>想你365</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        
        .container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        
        .clock-circle {
            width: 200px;
            height: 200px;
            border: 3px solid #333;
            border-radius: 50%;
            margin: 20px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .time-display {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        
        .date-display {
            font-size: 20px;
            margin: 15px 0;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        
        .param-form {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 20px 0;
        }
        
        .param-input {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 80px;
            text-align: center;
        }
        
        .btn {
            padding: 8px 16px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .btn:hover {
            background: #0056b3;
        }
        
        .instructions {
            font-size: 12px;
            color: #666;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>挂着的时钟还在转</h1>
        <h2>秒针和分针在偷懒<h2>
        
        <div class="clock-circle">
            <div class="time-display" id="timeDisplay">
                <!-- 秒数显示在这里 -->
            </div>
        </div>
        
        <div class="date-display" id="dateDisplay">
            <!-- 日期显示在这里 -->
        </div>
        
        <div class="param-form">
            <input type="number" id="dayInput" class="param-input" min="0" max="5" placeholder="天数 0-365">
            <input type="number" id="timeInput" class="param-input" min="0" max="21" placeholder="秒数 0-60">
            <button onclick="updateClock()" class="btn">更新</button>
        </div>
        
        <div class="instructions">
            <p>输入天数和秒数，点击更新查看效果</p>
        </div>
    </div>

    <script>
        // 获取URL参数
        function getUrlParams() {
            const urlParams = new URLSearchParams(window.location.search);
            return {
                day: parseInt(urlParams.get('day')) || 0,
                time: parseInt(urlParams.get('time')) || 0
            };
        }
        
        // 更新显示
        function updateDisplay() {
            const params = getUrlParams();
            const day = params.day;
            const seconds = params.time;
            
            // 更新秒数显示
            document.getElementById('timeDisplay').textContent = 
                seconds + ' 秒';
            
            // 更新日期显示（基于当前年份的第N天）
            const baseDate = new Date(new Date().getFullYear(), 0, 1);
            baseDate.setDate(baseDate.getDate() + day);
            
            const dateString = baseDate.toLocaleDateString('zh-CN', {
                year: 'numeric',
                month: 'long', 
                day: 'numeric'
            });
            
            document.getElementById('dateDisplay').innerHTML = 
                `第 ${day} 天<br>${dateString}`;
            

            if (day === 365 && seconds === 65) {
                window.location.href = 'special.php?day=365&time=65';
            }
        }
        
        // 更新时钟参数
        function updateClock() {
            const day = parseInt(document.getElementById('dayInput').value) || 0;
            const time = parseInt(document.getElementById('timeInput').value) || 0;
            
            // 验证参数范围
            const validDay = Math.max(0, Math.min(365, day));
            const validTime = Math.max(0, Math.min(66, time));
            
            // 更新URL
            window.location.href = `?day=${validDay}&time=${validTime}`;
        }
        
                document.addEventListener('DOMContentLoaded', function() {
            const params = getUrlParams();
            
            // 设置输入框的当前值
            document.getElementById('dayInput').value = params.day;
            document.getElementById('timeInput').value = params.time;
            
            updateDisplay();
            

            const inputs = document.querySelectorAll('.param-input');
            inputs.forEach(input => {

                input.addEventListener('keydown', function(e) {
                    e.preventDefault();
                });
                

                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                });
                

                input.addEventListener('contextmenu', function(e) {
                    e.preventDefault();
                });
            });
        });
    </script>
</body>
</html>