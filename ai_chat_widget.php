<?php
// ai_chat_widget.php
// Include this where you want the chat widget to appear (e.g., at the end of dashboard.php)
?>
<!-- START AI CHAT WIDGET -->
<style>
  /* widget styles (keeps look consistent with V4) */
  .ai-widget {
    position: fixed;
    right: 28px;
    bottom: 28px;
    width: 380px;
    max-width: calc(100% - 40px);
    z-index: 4000;
    font-family: "Inter", sans-serif;
  }
  .ai-widget .widget-card {
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(20,20,60,0.25);
    background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(250,250,255,0.9));
    width: 100%;
    display: flex;
    flex-direction: column;
  }
  body.dark .ai-widget .widget-card {
    background: linear-gradient(180deg, rgba(12,14,20,0.95), rgba(18,20,28,0.94));
    color: #ddd;
  }
  .ai-widget .header {
    padding: 14px 16px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    border-bottom: 1px solid rgba(0,0,0,0.06);
  }
  body.dark .ai-widget .header { border-bottom-color: rgba(255,255,255,0.04); }
  .ai-widget .header .title { font-weight:700; color:#4b4bff; display:flex; gap:10px; align-items:center; }
  body.dark .ai-widget .header .title { color:#9fb0ff; }
  .ai-widget .messages {
    min-height: 180px;
    max-height: 320px;
    overflow:auto;
    padding: 12px;
  }
  .ai-widget .msg {
    margin-bottom: 10px;
    display:flex;
    gap:8px;
  }
  .ai-widget .msg.user { justify-content:flex-end; }
  .ai-widget .bubble {
    max-width:75%;
    padding:10px 12px;
    border-radius:12px;
    background:#f1f3ff;
    color:#111;
    box-shadow: 0 4px 14px rgba(80,80,255,0.06);
  }
  body.dark .ai-widget .bubble { background: rgba(255,255,255,0.04); color:#e5e5e5; box-shadow:none; }
  .ai-widget .bubble.assistant { background: #fff; }
  .ai-widget .footer {
    padding: 10px;
    border-top: 1px solid rgba(0,0,0,0.06);
    display:flex;
    gap:8px;
  }
  body.dark .ai-widget .footer { border-top-color: rgba(255,255,255,0.04); }
  .ai-widget .input {
    flex:1;
  }
  .ai-mini-btn {
    border-radius:10px;
    padding:8px 10px;
    border:none;
    background:#6c63ff;
    color:white;
    cursor:pointer;
  }
  .ai-small {
    background:#eee;
    border-radius:8px;
    padding:6px 8px;
    cursor:pointer;
    border:none;
  }
  .ai-loading {
    opacity:0.6; font-style:italic;
  }
  .ai-widget .tools { display:flex; gap:6px; align-items:center; }
</style>

<div class="ai-widget" id="aiWidget">
  <div class="widget-card">
    <div class="header">
      <div class="title"><i class="fa-solid fa-robot"></i> Legal AI</div>
      <div class="tools">
        <button class="ai-small" onclick="aiReset()">Reset</button>
        <button class="ai-small" onclick="aiDownload()">Download</button>
        <button class="ai-mini-btn" onclick="aiToggle()"><i id="aiToggleIcon" class="fa-solid fa-chevron-down"></i></button>
      </div>
    </div>

    <div class="messages" id="aiMessages"></div>

    <div class="footer">
      <input id="aiInput" class="form-control input" placeholder="Ask about cases, search, or admin tasks..." onkeydown="if(event.key==='Enter'){sendMessage()}">
      <button class="ai-mini-btn" onclick="sendMessage()">Send</button>
    </div>
  </div>
</div>

<script>
  // Chat UI logic
  let widgetVisible = true;

  function aiToggle() {
    widgetVisible = !widgetVisible;
    const msgs = document.getElementById('aiMessages');
    const footer = document.querySelector('.ai-widget .footer');
    document.getElementById('aiToggleIcon').classList.toggle('fa-chevron-down', !widgetVisible);
    document.getElementById('aiToggleIcon').classList.toggle('fa-times', widgetVisible);
    msgs.style.display = widgetVisible ? 'block' : 'none';
    footer.style.display = widgetVisible ? 'flex' : 'none';
  }

  function renderMessage(role, text) {
    const container = document.createElement('div');
    container.className = 'msg ' + (role === 'user' ? 'user' : 'assistant');
    const bubble = document.createElement('div');
    bubble.className = 'bubble ' + (role === 'assistant' ? 'assistant' : 'user');
    bubble.innerHTML = text.replace(/\n/g, '<br>');
    container.appendChild(bubble);
    document.getElementById('aiMessages').appendChild(container);
    // scroll
    const msgs = document.getElementById('aiMessages');
    msgs.scrollTop = msgs.scrollHeight;
  }

  // load existing history via a quick call (optional)
  function loadHistory() {
    // no dedicated endpoint; we can call backend with empty message to get history
    fetch('chat_backend.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'message=__get_history__'
    }).then(r=>r.json()).then(d=>{
      if (d.status === 'ok' && d.history) {
        document.getElementById('aiMessages').innerHTML = '';
        d.history.forEach(m => {
          if (m.role === 'system') return; // don't show system
          renderMessage(m.role, escapeHtml(m.content));
        });
      }
    }).catch(e=>{
      console.warn('History load failed', e);
    });
  }

  // Escape HTML lightly (we allow some HTML from AI)
  function escapeHtml(s){
    if(!s) return s;
    return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
  }

  // send message
  function sendMessage() {
    const input = document.getElementById('aiInput');
    const text = input.value.trim();
    if (!text) return;
    // show user message
    renderMessage('user', escapeHtml(text));
    input.value = '';
    // show loading msg
    renderMessage('assistant','<span class="ai-loading">Thinking…</span>');

    // send to backend
    const body = 'message=' + encodeURIComponent(text);
    fetch('chat_backend.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body
    })
    .then(r => r.json())
    .then(d => {
      // remove last loading assistant bubble
      const msgs = document.getElementById('aiMessages');
      const last = msgs.lastElementChild;
      if (last && last.querySelector('.ai-loading')) last.remove();

      if (d.status === 'ok') {
        renderMessage('assistant', d.reply ? d.reply : 'No response');
      } else {
        renderMessage('assistant', '<span class="text-danger">Error: '+escapeHtml(d.message)+'</span>');
      }
    })
    .catch(err => {
      const msgs = document.getElementById('aiMessages');
      const last = msgs.lastElementChild;
      if (last && last.querySelector('.ai-loading')) last.remove();
      renderMessage('assistant', '<span class="text-danger">Network error</span>');
    });
  }

  function aiReset(){
    fetch('chat_backend.php', {
      method:'POST',
      headers:{'Content-Type':'application/x-www-form-urlencoded'},
      body:'action=reset'
    }).then(r=>r.json()).then(d=>{
      if(d.status==='ok'){
        document.getElementById('aiMessages').innerHTML='';
        renderMessage('assistant','Conversation reset. How can I help?');
      } else renderMessage('assistant','Reset failed');
    });
  }

  function aiDownload(){
    window.open('chat_backend.php?action=download','_blank');
  }

  // initialize
  document.addEventListener('DOMContentLoaded', ()=>{
    loadHistory();
  });
</script>
<!-- END AI CHAT WIDGET -->
