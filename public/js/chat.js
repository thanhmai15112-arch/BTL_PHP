const bubble = document.getElementById('chat-bubble');
const chatBox = document.getElementById('chat-box');
const chatContent = document.getElementById('chat-content');
const chatInput = document.getElementById('chat-input');
const chatSend = document.getElementById('chat-send');

bubble.addEventListener('click', () => {
  chatBox.style.display = chatBox.style.display === 'none' ? 'block' : 'none';
});

chatSend.addEventListener('click', () => {
  const question = chatInput.value.trim();
  if (question) {
    chatContent.innerHTML += `<p><strong>Bạn:</strong> ${question}</p>`;
    chatInput.value = "";

    fetch("Main.php?controller=chatbot&action=tuVan", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "question=" + encodeURIComponent(question)
    })
    .then(res => res.json())
    .then(data => {
      if (data.status === "success") {
        chatContent.innerHTML += `
          <div>
            <strong>AI gợi ý:</strong><br>
            ${data.name} - Giá: ${data.price} VNĐ<br>
            <img src="public/images/${data.image}" width="100"><br>
            <a href="${data.link}">Xem chi tiết</a>
          </div>
        `;
      } else {
        chatContent.innerHTML += `<p><em>${data.message}</em></p>`;
      }
      chatContent.scrollTop = chatContent.scrollHeight;
    });
  }
});
