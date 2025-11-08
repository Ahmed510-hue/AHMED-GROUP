<!-- Back to Top Button -->
<button id="backToTop" class="back-to-top" title="Back to Top">
  <i class="bi bi-arrow-up-circle-fill"></i>
</button>

<!-- Live Chat Widget -->
<div id="chatWidget" class="chat-widget">
  <div class="chat-header" id="chatHeader">
    <div class="d-flex align-items-center">
      <i class="bi bi-chat-dots-fill me-2"></i>
      <span id="chatTitle">Chat with Us</span>
    </div>
    <div class="d-flex align-items-center gap-2">
      <button class="chat-refresh" id="chatRefresh" title="Refresh Chat">
        <i class="bi bi-arrow-clockwise"></i>
      </button>
      <button class="chat-close" id="chatClose" title="Close Chat">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>
  </div>
  
  <!-- Name Input Screen -->
  <div class="chat-welcome" id="chatWelcome">
    <div class="welcome-content">
      <div class="welcome-icon">
        <i class="bi bi-chat-heart-fill"></i>
      </div>
      <h4>Welcome to Ben Fashion Shop!</h4>
      <p>Please enter your name to start chatting with us</p>
      <div class="name-input-group">
        <input type="text" id="userName" class="name-input" placeholder="Enter your name" maxlength="50">
        <button class="start-chat-btn" id="startChatBtn" disabled>
          <i class="bi bi-arrow-right-circle-fill me-2"></i>Start Chat
        </button>
      </div>
    </div>
  </div>
  
  <!-- Chat Body -->
  <div class="chat-body" id="chatBody" style="display: none;">
    <!-- Messages will be added here -->
  </div>
  
  <!-- Chat Footer -->
  <div class="chat-footer" id="chatFooter" style="display: none;">
    <input type="text" id="chatInput" class="chat-input" placeholder="Type your message...">
    <button class="chat-send" id="chatSend">
      <i class="bi bi-send-fill"></i>
    </button>
  </div>
</div>

<!-- Chat Toggle Button -->
<button id="chatToggle" class="chat-toggle">
  <i class="bi bi-chat-dots-fill"></i>
  <span class="chat-badge">1</span>
</button>

<style>
  /* Back to Top Button */
  .back-to-top {
    position: fixed;
    bottom: 100px;
    right: 30px;
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 50%;
    font-size: 1.5rem;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s;
    z-index: 999;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
  }

  .back-to-top.show {
    opacity: 1;
    visibility: visible;
  }

  .back-to-top:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
  }

  /* Live Chat Widget */
  .chat-widget {
    position: fixed;
    bottom: 170px;
    right: 30px;
    width: 350px;
    height: 500px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 40px rgba(0, 0, 0, 0.16);
    display: none;
    flex-direction: column;
    z-index: 1000;
    overflow: hidden;
  }

  .chat-widget.show {
    display: flex;
    animation: slideUp 0.3s ease-out;
  }

  @keyframes slideUp {
    from {
      transform: translateY(20px);
      opacity: 0;
    }
    to {
      transform: translateY(0);
      opacity: 1;
    }
  }

  .chat-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 600;
  }

  .chat-close, .chat-refresh {
    background: none;
    border: none;
    color: white;
    font-size: 1.2rem;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s;
  }

  .chat-close:hover, .chat-refresh:hover {
    background: rgba(255, 255, 255, 0.2);
  }

  .chat-refresh:active {
    transform: rotate(180deg);
  }

  /* Chat Welcome Screen */
  .chat-welcome {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
  }

  .welcome-content {
    text-align: center;
    max-width: 280px;
  }

  .welcome-icon {
    font-size: 4rem;
    color: #667eea;
    margin-bottom: 20px;
    animation: pulse 2s infinite;
  }

  @keyframes pulse {
    0%, 100% {
      transform: scale(1);
    }
    50% {
      transform: scale(1.1);
    }
  }

  .welcome-content h4 {
    color: #333;
    margin-bottom: 10px;
    font-weight: 600;
  }

  .welcome-content p {
    color: #666;
    margin-bottom: 25px;
    font-size: 0.9rem;
  }

  .name-input-group {
    display: flex;
    flex-direction: column;
    gap: 15px;
  }

  .name-input {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 0.95rem;
    outline: none;
    transition: border-color 0.3s;
  }

  .name-input:focus {
    border-color: #667eea;
  }

  .start-chat-btn {
    width: 100%;
    padding: 12px 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .start-chat-btn:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
  }

  .start-chat-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
  }

  .chat-body {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
    background: #f8f9fa;
  }

  .chat-message {
    margin-bottom: 15px;
    display: flex;
  }

  .bot-message .message-content {
    background: white;
    padding: 10px 15px;
    border-radius: 15px 15px 15px 5px;
    max-width: 80%;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  }

  .user-message {
    justify-content: flex-end;
  }

  .user-message .message-content {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 10px 15px;
    border-radius: 15px 15px 5px 15px;
    max-width: 80%;
  }

  .message-content p {
    margin: 0;
    font-size: 0.9rem;
  }

  .chat-footer {
    padding: 15px;
    background: white;
    border-top: 1px solid #e0e0e0;
    display: flex;
    gap: 10px;
  }

  .chat-input {
    flex: 1;
    border: 1px solid #e0e0e0;
    border-radius: 25px;
    padding: 10px 15px;
    font-size: 0.9rem;
    outline: none;
  }

  .chat-input:focus {
    border-color: #667eea;
  }

  .chat-send {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s;
  }

  .chat-send:hover {
    transform: scale(1.1);
  }

  .chat-toggle {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 50%;
    font-size: 1.5rem;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    z-index: 999;
    transition: all 0.3s;
  }

  .chat-toggle:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
  }

  .chat-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: bold;
  }

  @media (max-width: 768px) {
    .chat-widget {
      width: calc(100% - 40px);
      right: 20px;
      bottom: 100px;
    }

    .back-to-top {
      bottom: 80px;
      right: 20px;
    }

    .chat-toggle {
      right: 20px;
    }
  }
</style>

<script>
  // Back to Top Button
  const backToTopBtn = document.getElementById('backToTop');
  
  window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
      backToTopBtn.classList.add('show');
    } else {
      backToTopBtn.classList.remove('show');
    }
  });

  backToTopBtn.addEventListener('click', () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });

  // Live Chat Widget
  const chatToggle = document.getElementById('chatToggle');
  const chatWidget = document.getElementById('chatWidget');
  const chatClose = document.getElementById('chatClose');
  const chatRefresh = document.getElementById('chatRefresh');
  const chatSend = document.getElementById('chatSend');
  const chatInput = document.getElementById('chatInput');
  const chatBody = document.getElementById('chatBody');
  const chatFooter = document.getElementById('chatFooter');
  const chatWelcome = document.getElementById('chatWelcome');
  const chatTitle = document.getElementById('chatTitle');
  const userName = document.getElementById('userName');
  const startChatBtn = document.getElementById('startChatBtn');
  const chatBadge = document.querySelector('.chat-badge');

  let userFullName = '';
  let chatStarted = false;

  // Toggle chat widget
  chatToggle.addEventListener('click', () => {
    chatWidget.classList.toggle('show');
    if (chatWidget.classList.contains('show')) {
      chatBadge.style.display = 'none';
      if (!chatStarted) {
        userName.focus();
      } else {
        chatInput.focus();
      }
    }
  });

  // Close chat
  chatClose.addEventListener('click', () => {
    chatWidget.classList.remove('show');
  });

  // Enable/disable start button based on name input
  userName.addEventListener('input', () => {
    startChatBtn.disabled = userName.value.trim().length === 0;
  });

  // Start chat when button is clicked
  startChatBtn.addEventListener('click', startChat);
  
  // Start chat when Enter is pressed in name input
  userName.addEventListener('keypress', (e) => {
    if (e.key === 'Enter' && userName.value.trim().length > 0) {
      startChat();
    }
  });

  function startChat() {
    const name = userName.value.trim();
    if (name) {
      userFullName = name;
      chatStarted = true;
      
      // Hide welcome screen, show chat
      chatWelcome.style.display = 'none';
      chatBody.style.display = 'block';
      chatFooter.style.display = 'flex';
      
      // Update chat title
      chatTitle.textContent = `Chat - ${userFullName}`;
      
      // Add welcome message
      addMessage(`Hello ${userFullName}! Welcome to Ben Fashion Shop. How can we help you today?`, false);
      
      // Focus on chat input
      chatInput.focus();
    }
  }

  // Refresh chat
  chatRefresh.addEventListener('click', () => {
    if (confirm('Are you sure you want to refresh the chat? All messages will be cleared.')) {
      refreshChat();
    }
  });

  function refreshChat() {
    // Clear chat
    chatBody.innerHTML = '';
    chatStarted = false;
    userFullName = '';
    userName.value = '';
    startChatBtn.disabled = true;
    
    // Show welcome screen
    chatWelcome.style.display = 'flex';
    chatBody.style.display = 'none';
    chatFooter.style.display = 'none';
    
    // Reset title
    chatTitle.textContent = 'Chat with Us';
    
    // Reset badge
    chatBadge.style.display = 'flex';
    
    // Focus on name input
    if (chatWidget.classList.contains('show')) {
      userName.focus();
    }
  }

  function addMessage(message, isUser = false) {
    const messageDiv = document.createElement('div');
    messageDiv.className = `chat-message ${isUser ? 'user-message' : 'bot-message'}`;
    messageDiv.innerHTML = `
      <div class="message-content">
        <p>${message}</p>
      </div>
    `;
    chatBody.appendChild(messageDiv);
    chatBody.scrollTop = chatBody.scrollHeight;
  }

  function getBotResponse(userMessage) {
    const message = userMessage.toLowerCase();
    
    if (message.includes('hello') || message.includes('hi')) {
      return 'Hello! How can I assist you today?';
    } else if (message.includes('price') || message.includes('cost')) {
      return 'Our products range from UGX 20,000 to UGX 500,000. You can browse our shop to see specific prices.';
    } else if (message.includes('custom') || message.includes('tailor')) {
      return 'We offer custom tailoring services! You can request a custom order from our Custom Order page.';
    } else if (message.includes('location') || message.includes('where')) {
      return 'We are located at Grand Corner Plaza, Kampala, Uganda. Open Mon-Sat, 9:00 AM - 6:00 PM.';
    } else if (message.includes('contact') || message.includes('phone')) {
      return 'You can reach us at +256 7xx xxx xxx or email us at info@benfashionshop.test';
    } else if (message.includes('delivery') || message.includes('shipping')) {
      return 'We offer FREE delivery within Kampala. For other areas, delivery charges may apply.';
    } else if (message.includes('payment')) {
      return 'We accept cash, mobile money, and bank transfers. Payment is made upon delivery.';
    } else if (message.includes('thank')) {
      return 'You\'re welcome! Feel free to ask if you need anything else.';
    } else {
      return 'Thank you for your message! For specific inquiries, please call us at +256 7xx xxx xxx or visit our shop at Grand Corner Plaza.';
    }
  }

  function sendMessage() {
    const message = chatInput.value.trim();
    if (message) {
      addMessage(message, true);
      chatInput.value = '';
      
      setTimeout(() => {
        const botResponse = getBotResponse(message);
        addMessage(botResponse, false);
      }, 500);
    }
  }

  chatSend.addEventListener('click', sendMessage);
  
  chatInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
      sendMessage();
    }
  });
</script>
