// DOM Elements
const siaIcon = document.getElementById('sia-icon');
const chatModal = document.getElementById('chat-modal');
const closeChat = document.getElementById('close-chat');
const sendMessage = document.getElementById('send-message');
const userMessage = document.getElementById('user-message');
const chatMessages = document.getElementById('chat-messages');

// Event Listeners
siaIcon.addEventListener('click', () => {
  chatModal.classList.remove('hidden');
});

closeChat.addEventListener('click', () => {
  chatModal.classList.add('hidden');
});

sendMessage.addEventListener('click', sendUserMessage);
userMessage.addEventListener('keypress', (e) => {
  if (e.key === 'Enter') {
    sendUserMessage();
  }
});

// Functions
function sendUserMessage() {
  const message = userMessage.value.trim();
  if (message === '') return;

  addMessage('user', message);
  userMessage.value = '';

  // Send message to backend
  fetch('chat.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({ message: message }),
  })
  .then(response => response.json())
  .then(data => {
    addMessage('sia', data.reply);
  })
  .catch(error => {
    console.error('Error:', error);
    addMessage('sia', 'Sorry, I\'m having trouble connecting. Please try again later.');
  });
}

function addMessage(sender, text) {
  const messageDiv = document.createElement('div');
  messageDiv.className = `message ${sender}`;
  messageDiv.textContent = text;
  chatMessages.appendChild(messageDiv);
  chatMessages.scrollTop = chatMessages.scrollHeight;
}

// Initialize chat with greeting
addMessage('sia', 'Hello! I\'m Sia, your Finora Bank AI assistant. How can I help you today?');

// Check Balance Button Functionality
const balanceModal = document.getElementById('balance-modal');
const closeBalance = document.getElementById('close-balance');
const balanceForm = document.getElementById('balance-form');
const balanceResult = document.getElementById('balance-result');
const balanceAmount = document.getElementById('balance-amount');

if (document.querySelector('.btn-primary')) {
  document.querySelector('.btn-primary').addEventListener('click', () => {
    balanceModal.classList.remove('hidden');
    balanceResult.classList.add('hidden');
    balanceForm.reset();
  });
}

if (closeBalance) {
  closeBalance.addEventListener('click', () => {
    balanceModal.classList.add('hidden');
  });
}

if (balanceForm) {
  balanceForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const accountNumber = document.getElementById('account-number').value;
    if (accountNumber) {
      // Simulate balance check (in a real app, this would be an API call)
      const balance = Math.floor(Math.random() * 10000) + 100; // Random balance for demo
      balanceAmount.textContent = `$${balance.toFixed(2)}`;
      balanceResult.classList.remove('hidden');
    }
  });
}

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const targetId = this.getAttribute('href');
    const targetSection = document.querySelector(targetId);
    targetSection.scrollIntoView({
      behavior: 'smooth'
    });
  });
});

// Add some interactive effects
document.querySelectorAll('.service-card').forEach(card => {
  card.addEventListener('mouseenter', () => {
    card.style.transform = 'translateY(-5px)';
  });
  card.addEventListener('mouseleave', () => {
    card.style.transform = 'translateY(0)';
  });
});

// Move chatbot icon with scroll
window.addEventListener('scroll', () => {
  const siaIcon = document.getElementById('sia-icon');
  const chatModal = document.getElementById('chat-modal');
  const scrollY = window.scrollY;

  // Calculate position to keep icon in the gap
  const heroBottom = document.querySelector('.hero').offsetTop + document.querySelector('.hero').offsetHeight;
  const footerTop = window.innerHeight; // Since footer is removed, use window height

  if (scrollY + window.innerHeight > heroBottom && scrollY < footerTop - 80) {
    siaIcon.style.position = 'absolute';
    siaIcon.style.top = (heroBottom + 20) + 'px';
    siaIcon.style.right = '60px';
    siaIcon.style.bottom = 'auto';
    chatModal.style.position = 'absolute';
    chatModal.style.top = (heroBottom + 100) + 'px';
    chatModal.style.right = '60px';
    chatModal.style.bottom = 'auto';
  } else {
    siaIcon.style.position = 'fixed';
    siaIcon.style.bottom = '40px';
    siaIcon.style.right = '60px';
    siaIcon.style.top = 'auto';
    chatModal.style.position = 'fixed';
    chatModal.style.bottom = '110px';
    chatModal.style.right = '60px';
    chatModal.style.top = 'auto';
  }
});

// Enable scrolling
