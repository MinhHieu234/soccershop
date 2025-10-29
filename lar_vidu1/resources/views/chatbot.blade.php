@extends('layouts.app')

@section('content')
<div class="container">
    <h3>💬 Chatbot</h3>
    <div id="chat-box" style="border:1px solid #ccc; padding:10px; height:300px; overflow-y:auto;">
        <!-- Tin nhắn sẽ được append vào đây -->
    </div>
    <div class="mt-3 d-flex">
        <input type="text" id="chat-input" class="form-control me-2" placeholder="Nhập câu hỏi...">
        <button id="send-btn" class="btn btn-primary">Gửi</button>
    </div>
</div>

<script>
  const chatBox   = document.getElementById('chat-box');
  const chatInput = document.getElementById('chat-input');
  const sendBtn   = document.getElementById('send-btn');

  async function sendMessage() {
    const msg = chatInput.value.trim();
    if (!msg) return;

    // Hiển thị tin nhắn user
    chatBox.innerHTML += `
      <div class="text-end mb-2">
        <span class="badge bg-primary">${msg}</span>
      </div>`;
    chatInput.value = '';

    try {
      let res = await fetch("http://127.0.0.1:5000/chatbot", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ message: msg })
      });

      let data = await res.json();

      if (data.product) {
        // Hiển thị card sản phẩm
        chatBox.innerHTML += `
          <div class="card mb-2 shadow-sm border-0">
            <div class="row g-2 align-items-center">
              <div class="col-4">
                <img src="${data.image}" class="img-fluid rounded" alt="${data.product.name}">
              </div>
              <div class="col-8">
                <b>${data.product.name}</b><br>
                <span class="text-danger fw-bold">
                  ${Number(data.product.price).toLocaleString()}đ
                </span><br>
                <small>${data.reply ?? ""}</small>
              </div>
            </div>
          </div>`;
      } else {
        // Chỉ có text trả lời
        let replyText = data.reply || data.error || "❌ Lỗi chatbot, không có phản hồi.";
        chatBox.innerHTML += `
          <div class="mb-1">
            <span class="badge bg-light text-dark">${replyText}</span>
          </div>`;
      }

    } catch (err) {
      chatBox.innerHTML += `
        <div class="mb-1 text-danger">❌ Lỗi kết nối chatbot!</div>`;
    }

    // Auto scroll xuống cuối
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  // Gửi khi bấm nút
  sendBtn.addEventListener('click', sendMessage);

  // Gửi khi bấm Enter
  chatInput.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      sendMessage();
    }
  });
</script>
@endsection
