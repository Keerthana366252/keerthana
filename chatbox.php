<script>
const chatBox = document.getElementById('chatBox');
const userInput = document.getElementById('userInput');
const sendBtn = document.getElementById('sendBtn');

function addMessage(message, sender) {
    const msgDiv = document.createElement('div');
    msgDiv.classList.add('message', sender === 'user' ? 'user-msg' : 'ai-msg');
    msgDiv.innerText = message;
    chatBox.appendChild(msgDiv);
    chatBox.scrollTop = chatBox.scrollHeight;
}

async function sendMessage() {
    const userText = userInput.value.trim();
    if (!userText) return;

    addMessage(userText, 'user');
    userInput.value = '';

    try {
        const res = await fetch('chatbox_api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: userText })
        });

        const data = await res.json();
        if (data.error) {
            addMessage("Error: " + data.error, 'ai');
        } else {
            addMessage(data.reply, 'ai');
        }
    } catch (err) {
        addMessage("Network error. Try again.", 'ai');
    }
}

sendBtn.addEventListener('click', sendMessage);
userInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') sendMessage();
});
</script>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Open Free AI Chat</title>
  <style>
    .chat-btn {
      padding: 12px 24px;
      background: #007bff;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 18px;
      cursor: pointer;
    }
    .chat-btn:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>

  <button class="chat-btn" onclick="openAIChat()">
    💬 Open AI Chat
  </button>

  <script>
    function openAIChat() {
      // Example: free online AI chat without login
      window.open("https://www.gadegetkit.com/ai-tools/chatbot", "_blank");
    }
  </script>
  
</body>
</html>