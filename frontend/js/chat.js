document.addEventListener("DOMContentLoaded", function () {
  const chatBox = document.getElementById("chat-box");
  const userInput = document.getElementById("user-input");
  const sendBtn = document.getElementById("send-btn");

  // Initial greeting
  setTimeout(() => {
    addMessage(
      "I'm here to provide general health information and support. Remember, I'm not a substitute for professional medical advice.",
      "bot"
    );
  }, 1000);

  // Event listeners
  sendBtn.addEventListener("click", sendMessage);
  userInput.addEventListener("keypress", function (e) {
    if (e.key === "Enter") {
      sendMessage();
    }
  });

  // Send message function (with your backend integration)
  async function sendMessage() {
    const message = userInput.value.trim();
    if (message === "") return;

    // Add user message to chat
    addMessage(message, "user");
    userInput.value = "";

    // Show typing indicator
    showTypingIndicator();

    try {
      // Send to your backend
      const response = await fetch("http://localhost:5000/chat", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ message: message }),
      });

      const data = await response.json();

      // Remove typing indicator
      removeTypingIndicator();

      // Add bot response
      addMessage(data.response, "bot");
    } catch (error) {
      console.error("Error:", error);
      // Remove typing indicator
      removeTypingIndicator();

      // Show error message
      addMessage(
        "Sorry, I'm having trouble connecting. Please try again later.",
        "bot"
      );
    }
  }

  // Add message to chat with animation
  function addMessage(text, sender) {
    const messageDiv = document.createElement("div");
    messageDiv.classList.add("chat-message", `${sender}-message`);
    messageDiv.innerHTML = `<p>${text}</p>`;
    messageDiv.style.opacity = "0";
    messageDiv.style.transform = "translateY(10px)";
    chatBox.appendChild(messageDiv);

    // Trigger animation
    setTimeout(() => {
      messageDiv.style.opacity = "1";
      messageDiv.style.transform = "translateY(0)";
      messageDiv.style.transition = "all 0.3s ease";
    }, 10);

    chatBox.scrollTop = chatBox.scrollHeight;
  }

  // Show typing indicator with dots animation
  function showTypingIndicator() {
    const typingDiv = document.createElement("div");
    typingDiv.classList.add("typing-indicator");
    typingDiv.id = "typing-indicator";
    typingDiv.innerHTML = `
      <div class="typing-dot"></div>
      <div class="typing-dot"></div>
      <div class="typing-dot"></div>
      <span>HealthBot is typing...</span>
    `;
    chatBox.appendChild(typingDiv);
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  // Remove typing indicator
  function removeTypingIndicator() {
    const typingIndicator = document.getElementById("typing-indicator");
    if (typingIndicator) {
      typingIndicator.remove();
    }
  }
});

// document.getElementById("send-btn").addEventListener("click", sendMessage);
// document
//   .getElementById("user-input")
//   .addEventListener("keypress", function (e) {
//     if (e.key === "Enter") {
//       sendMessage();
//     }
//   });

// async function sendMessage() {
//   const userInput = document.getElementById("user-input");
//   const chatBox = document.getElementById("chat-box");

//   if (userInput.value.trim() !== "") {
//     // Add user message
//     const userMessage = document.createElement("div");
//     userMessage.classList.add("chat-message", "user-message");
//     userMessage.innerHTML = `<p>${userInput.value}</p>`;
//     chatBox.appendChild(userMessage);

//     // Show typing indicator
//     const typingIndicator = document.createElement("div");
//     typingIndicator.classList.add("chat-message", "bot-message", "typing");
//     typingIndicator.innerHTML =
//       '<div class="typing-indicator"><span></span><span></span><span></span></div>';
//     chatBox.appendChild(typingIndicator);
//     chatBox.scrollTop = chatBox.scrollHeight;

//     try {
//       // Send to your backend
//       const response = await fetch("http://localhost:5000/chat", {
//         method: "POST",
//         headers: {
//           "Content-Type": "application/json",
//         },
//         body: JSON.stringify({ message: userInput.value }),
//       });

//       const data = await response.json();

//       // Remove typing indicator
//       chatBox.removeChild(typingIndicator);

//       // Add bot response
//       const botMessage = document.createElement("div");
//       botMessage.classList.add("chat-message", "bot-message");
//       botMessage.innerHTML = `<p>${data.response}</p>`;
//       chatBox.appendChild(botMessage);
//     } catch (error) {
//       console.error("Error:", error);
//       // Remove typing indicator
//       chatBox.removeChild(typingIndicator);

//       // Show error message
//       const errorMessage = document.createElement("div");
//       errorMessage.classList.add("chat-message", "bot-message");
//       errorMessage.innerHTML = `<p>Sorry, I'm having trouble connecting. Please try again later.</p>`;
//       chatBox.appendChild(errorMessage);
//     }

//     userInput.value = ""; // Clear input
//     chatBox.scrollTop = chatBox.scrollHeight;
//   }
// }
