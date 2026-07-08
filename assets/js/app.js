// State Variables
let currentScope = ''; 
let currentTargetId = null; 

// DOM References
const chatBox = document.getElementById("chatBox");
const activeChatName = document.getElementById("activeChatName");
const activeChatStatus = document.getElementById("activeChatStatus");
const activeChatAvatar = document.getElementById("activeChatAvatar");
const messageInput = document.getElementById("messageInput");
const sendBtn = document.getElementById("sendBtn");
const channelsContainer = document.getElementById("channelsContainer");
const dmsContainer = document.getElementById("dmsContainer");

// 1. Load Sidebar Component Data (Channels & Users)
function loadSidebar() {
    fetch('ajax/getUsers.php')
        .then(res => res.json())
        .then(data => {
            if (data.error) return console.error(data.error);

            // Clear Existing containers
            channelsContainer.innerHTML = "";
            dmsContainer.innerHTML = "";

            // Inject Discord Channels
            data.channels.forEach((channel, index) => {
                const item = document.createElement("div");
                item.className = "contact-item";
                item.setAttribute("data-id", channel.id);
                item.setAttribute("data-scope", "channel");
                item.innerHTML = `<i class="fa-solid fa-hashtag"></i> ${channel.name}`;
                item.addEventListener("click", () => switchChat('channel', channel.id, channel.name, item));
                channelsContainer.appendChild(item);

                // Default fallback load on index 0 if no room active
                if (currentScope === '' && index === 0) {
                    switchChat('channel', channel.id, channel.name, item);
                }
            });

            // Inject WhatsApp DMs
            data.dms.forEach(user => {
                const item = document.createElement("div");
                item.className = "contact-item";
                item.setAttribute("data-id", user.id);
                item.setAttribute("data-scope", "dm");
                item.innerHTML = `<i class="fa-solid fa-user"></i> ${user.username}`;
                item.addEventListener("click", () => switchChat('dm', user.id, user.username, item));
                dmsContainer.appendChild(item);
            });
        });
}

// 2. Chat Context Switching Logic
window.switchChat = function(scope, targetId, chatName, element) {
    currentScope = scope;
    currentTargetId = targetId;
    
    // Manage UI active selection indicators
    document.querySelectorAll('.contact-item').forEach(el => el.classList.remove('active'));
    if(element) {
        element.classList.add('active');
    } else {
        // Query the DOM if selected automatically on initialization
        const targetElement = document.querySelector(`.contact-item[data-scope="${scope}"][data-id="${targetId}"]`);
        if (targetElement) targetElement.classList.add('active');
    }

    // Modernize Header UI context
    activeChatName.innerText = chatName;
    if (scope === 'channel') {
        activeChatStatus.innerText = "Workspace Channel";
        activeChatAvatar.innerHTML = '<i class="fa-solid fa-hashtag"></i>';
    } else {
        activeChatStatus.innerText = "Online";
        activeChatAvatar.innerHTML = chatName.charAt(0).toUpperCase();
    }

    fetchMessages();
};

// 3. String-Timestamp Formatting 
function formatTime(timestamp) {
    const date = new Date(timestamp);
    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}

// 4. Message Query Execution (Polling Target)
function fetchMessages() {
    if (!currentScope || !currentTargetId) return;

    fetch(`ajax/loadMessages.php?scope=${currentScope}&target_id=${currentTargetId}`)
        .then(res => res.json())
        .then(data => {
            chatBox.innerHTML = "";
            data.forEach(msg => {
                const msgDiv = document.createElement("div");
                const isMine = msg.sender_id == myUserId;
                msgDiv.className = isMine ? "message sent" : "message received";
                
                const authorTag = (currentScope === 'channel' && !isMine) 
                    ? `<span class="msg-author">${msg.username}</span>` 
                    : "";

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
        .catch(error => console.error("Error loading chat context:", error));
}

// 5. Message Submission Engine
function sendMessage() {
    const text = messageInput.value.trim();
    if (!text || !currentScope || !currentTargetId) return;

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

// 6. Action Initializers
sendBtn.addEventListener("click", sendMessage);
messageInput.addEventListener("keypress", (e) => {
    if (e.key === "Enter") sendMessage();
});

// Bootstrapping the Application
loadSidebar();
setInterval(fetchMessages, 2000);
