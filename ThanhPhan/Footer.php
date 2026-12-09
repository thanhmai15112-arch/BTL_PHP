<footer style="background:#2c3e50; color:#fff; padding:20px; text-align:center;">
    <p>© 2026 - Website Bán Hàng</p>
    <nav>
        <a href="Main.php?controller=lienhe&action=hienthi" style="color:#f39c12; margin-right:15px;">Liên hệ</a>
        <a href="Main.php?controller=gioithieu&action=hienthi" style="color:#f39c12;">Giới thiệu</a>
    </nav>
</footer>

<div id="chat-bubble" style="
  position: fixed;
  bottom: 20px;
  left: 20px;
  width: 60px;
  height: 60px;
  background-color: #f39c12;
  color: #fff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  z-index: 9999;
">
  💬
</div>

<div id="chat-box" style="
  position: fixed;
  bottom: 90px;
  left: 20px;
  width: 300px;
  height: 400px;
  background: #fff;
  border: 1px solid #ccc;
  border-radius: 8px;
  display: none;
  flex-direction: column;
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  z-index: 9999;
">
  <div style="background:#2c3e50; color:#fff; padding:10px; border-radius:8px 8px 0 0;">
    Tư vấn sản phẩm AI
  </div>
  <div id="chat-content" style="flex:1; padding:10px; overflow-y:auto; font-size:14px;">
    <p>Xin chào 👋, bạn muốn tìm sản phẩm gì?</p>
  </div>
  <div style="padding:10px; border-top:1px solid #ccc;">
    <input type="text" id="chat-input" placeholder="Nhập câu hỏi..." style="width:80%; padding:5px;">
    <button id="chat-send">Gửi</button>
  </div>
</div>

<script src="public/js/chat.js"></script>
