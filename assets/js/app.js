let currentScope = 'channel'; 
let currentTargetId = 1; 

const chatBox = document.getElementById("chatBox");
const activeChatName = document.getElementById("activeChatName");
const activeChatStatus = document.getElementById("activeChatStatus");
const activeChatAvatar = document.getElementById("activeChatAvatar");
const messageInput = document.getElementById("messageInput");
const sendBtn = document.getElementById("sendBtn");

// 1. UI Switching Logic
window.switchChat = function(scope, targetId, chatName, element) {
    currentScope = scope;
    currentTargetId = targetId;
    
    // Update Sidebar Active State
    document.querySelectorAll('.contact-item').forEach(el => el.classList.remove('active'));
    if(element) element.classList.add('active');

    // Update Header UI
    activeChatName.innerText = chatName;
    if (scope === 'channel') {
        activeChatStatus.innerText = "Workspace Channel";
        activeChatAvatar.innerHTML = '<i class="fa-solid fa-hashtag"></i>';
    } else {
        activeChatStatus.innerText = "Online";
        activeChatAvatar.innerHTML = chatName.charAt(0).toUpperCase(); // First letter avatar
    }

    fetchMessages();
};

// 2. Formatting Utility
function formatTime(timestamp) {
    const date = new Date(timestamp);
    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}

// 3. Fetch and Render Loop
function fetchMessages() {
    fetch(`ajax/loadMessages.php?scope=${currentScope}&target_id=${currentTargetId}`)
        .then(res => res.json())
        .then(data => {
            chatBox.innerHTML = "";
            data.forEach(msg => {
                const msgDiv = document.createElement("div");
                const isMine = msg.sender_id == myUserId;
                msgDiv.className = isMine ? "message sent" : "message received";
                
                // Discord Style Author Tag
                const authorTag = (currentScope === 'channel' && !isMine) 
                    ? `<span class="msg-author">${msg.username}</span>` 
                    : "";

                // Timestamps and Read Receipts (Fake read receipt for MVP)
                const timeStr = msg.timestamp ? formatTime(msg.timestamp) : formatTime(new Date());
                const tickIcon = isMine ? `<i class="fa-solid fa-check-double msg-status"></i>` : "";

                msgDiv.innerHTML = `
                    ${authorTag}
                    <div class="msg-content">${msg.message}</div>
                    <div class="msg-meta">
                        <span class="msg-time">${timeStr}</span>
                        ${tickIcon}
                    </div>
                `;
                chatBox.appendChild(msgDiv);
            });
            chatBox.scrollTop = chatBox.scrollHeight;
        })
        .catch(error => console.error("Error fetching messages:", error));
}

// 4. Send Message Logic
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

// 5. Event Listeners & Initialization
sendBtn.addEventListener("click", sendMessage);
messageInput.addEventListener("keypress", (e) => {
    if (e.key === "Enter") sendMessage();
});

setInterval(fetchMessages, 2000);
fetchMessages(); // Initial load
