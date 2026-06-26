<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Chat Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #e50914;
            --primary-dark: #b20710;
            --primary-light: #ff4757;
            --background: #0f0f0f;
            --card-bg: #141414;
            --text-color: #ffffff;
            --border-color: rgba(255, 255, 255, 0.1);
            --shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            --transition: all 0.3s ease;
            --button-bg: rgba(255, 255, 255, 0.15);
            --button-border: rgba(255, 255, 255, 0.3);
            --button-text: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--background);
            color: var(--text-color);
            line-height: 1.6;
        }

        .chat-container {
            max-width: 800px;
            margin: 60px auto;
            background: var(--card-bg);
            border-radius: 20px;
            box-shadow: var(--shadow);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .chat-header {
            padding: 32px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
        }

        .chat-header::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-light));
        }

        .chat-header h2 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        .chat-header h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-light));
            border-radius: 2px;
        }

        .chat-messages {
            height: 550px;
            overflow-y: auto;
            padding: 25px;
            background: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            position: relative;
        }

        .chat-messages::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--border-color), transparent);
        }

        .chat-message {
            max-width: 80%;
            margin: 15px 0;
            padding: 15px 20px;
            border-radius: 25px;
            position: relative;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message-sent {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 5px;
            box-shadow: 0 4px 12px rgba(229, 9, 20, 0.2);
        }

        .message-received {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-color);
            margin-right: auto;
            border-bottom-left-radius: 5px;
            backdrop-filter: blur(5px);
        }

        .message-content {
            word-wrap: break-word;
            font-weight: 500;
            line-height: 1.4;
        }

        .message-time {
            font-size: 0.75em;
            color: rgba(255, 255, 255, 0.7);
            margin-top: 8px;
            display: block;
            text-align: right;
            padding-top: 5px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .chat-input {
            padding: 25px;
            background: var(--card-bg);
            display: flex;
            gap: 15px;
            align-items: center;
            border-top: 1px solid var(--border-color);
        }

        .chat-input input {
            flex: 1;
            padding: 15px 20px;
            border: 2px solid var(--border-color);
            border-radius: 30px;
            font-size: 1.1rem;
            outline: none;
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-color);
            transition: var(--transition);
        }

        .chat-input input:focus {
            border-color: var(--primary-color);
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 0 3px rgba(229, 9, 20, 0.1);
        }

        .chat-input button {
            padding: 15px 30px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(229, 9, 20, 0.2);
        }

        .chat-input button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(229, 9, 20, 0.3);
        }

        /* Scrollbar Styling */
        .chat-messages::-webkit-scrollbar {
            width: 10px;
        }

        .chat-messages::-webkit-scrollbar-track {
            background: var(--card-bg);
            border-radius: 5px;
        }

        .chat-messages::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border-radius: 5px;
            transition: var(--transition);
        }

        .chat-messages::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
        }

        /* Loading Animation */
        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            background: var(--card-bg);
        }

        .loading::after {
            content: '';
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255, 255, 255, 0.1);
            border-top: 4px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            box-shadow: 0 0 0 1px rgba(229, 9, 20, 0.2);
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Typing Indicator */
        .typing-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            margin: 15px 0;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(1) { animation-delay: 0.3s; }
        .typing-dot:nth-child(2) { animation-delay: 0.6s; }
        .typing-dot:nth-child(3) { animation-delay: 0.9s; }

        @keyframes typing {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .chat-container {
                margin: 30px 15px;
            }

            .chat-header h2 {
                font-size: 1.8rem;
            }

            .chat-messages {
                height: 450px;
            }

            .chat-input button {
                padding: 12px 20px;
            }
        }

        /* Hover Effects */
        .chat-message:hover {
            transform: scale(1.02);
            transition: var(--transition);
        }

        .message-time {
            transition: var(--transition);
        }

        .message-time:hover {
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <button class="btn btn-light" style="position: absolute; top: 20px; left: 20px; background: var(--button-bg); backdrop-filter: blur(10px); border: 2px solid var(--button-border); padding: 10px 20px; border-radius: 12px; transition: all 0.3s ease; box-shadow: 0 2px 10px rgba(255, 255, 255, 0.1); color: var(--button-text);" onclick="window.location.href='adminPanel.php'">
        <i class="fas fa-arrow-left me-2"></i>Back to Admin Panel
    </button>
    <div class="chat-container">
        <div class="chat-header">
            <h2 class="mb-0">Admin Chat Panel</h2>
        </div>
        <div class="chat-messages" id="chatMessages">
            <!-- Messages will be displayed here -->
        </div>
        <div class="chat-input">
            <input type="text" id="messageInput" placeholder="Type your message...">
            <button onclick="sendMessage()">Send</button>
        </div>
    </div>

    <script>
        function sendMessage() {
            const message = document.getElementById('messageInput').value;
            if (message.trim()) {
                // TODO: Implement chat functionality
                alert('Chat functionality will be implemented soon!');
            }
        }
    </script>
</body>
</html>
