let currentScope = 'channel'; 
let currentTargetId = 1; 

const chatBox = document.getElementById("chatBox");
const activeChatName = document.getElementById("activeChatName");
const messageInput = document.getElementById("messageInput");
const sendBtn = document.getElementById("sendBtn");


// Called by clicking a sidebar item
window.switchChat = function(scope, targetId, chatName) {
    currentScope = scope;
    currentTargetId = targetId;
    activeChatName.innerText = chatName;
    fetchMessages();
};

function fetchMessages() {
    fetch(`ajax/loadMessages.php?scope=${currentScope}&target_id=${currentTargetId}`)
        .then(res => res.json())
        .then(data => {
            chatBox.innerHTML = "";
            data.forEach(msg => {
                const msgDiv = document.createElement("div");
                const isMine = msg.sender_id == myUserId;
                msgDiv.className = isMine ? "message sent" : "message received";
                
                // Show username for Discord channels, skip for direct WhatsApp messages
                const authorTag = currentScope === 'channel' && !isMine 
                    ? `<span class="msg-author">${msg.username}</span>` 
                    : "";

                msgDiv.innerHTML = `${authorTag}${msg.message}`;
                chatBox.appendChild(msgDiv);
            });
            chatBox.scrollTop = chatBox.scrollHeight;
        });
}

function sendMessage() {
    const text = messageInput.value.trim();
    if (!text) return;

    const formData = new FormData();
    formData.append("scope", currentScope);
    formData.append("target_id", currentTargetId);
    formData.append("message", text);

    fetch("ajax/sendMessage.php", { method: "POST", body: formData })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                messageInput.value = "";
                fetchMessages();
            }
        });
}

sendBtn.addEventListener("click", sendMessage);
messageInput.addEventListener("keypress", (e) => {
    if (e.key === "Enter") sendMessage();
});

// Initialize Polling Engine
setInterval(fetchMessages, 2000);
// Set initial view
switchChat('channel', 1, '#general');
