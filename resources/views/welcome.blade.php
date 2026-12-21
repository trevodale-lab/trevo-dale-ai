<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TREVO AI</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f6f7fb] h-screen flex overflow-hidden font-sans">

<!-- SIDEBAR - INITIAL -->
<div class="hidden md:flex w-[280px] bg-[#0f172a] text-white flex-col p-5 shrink-0">
  <div class="flex items-center gap-2 mb-8">
    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center font-bold text-lg">T</div>
    <div><p class="font-bold text-xl leading-none">TREVO AI</p><p class="text-[12px] text-white/50">AI Assistant</p></div>
  </div>
  <button onclick="location.reload()" class="w-full bg-white/10 hover:bg-white/20 py-3 rounded-xl text-sm mb-6 text-left px-4">✏️ New Chat</button>
  <p class="text-[11px] tracking-widest text-white/40 font-bold mb-3">RECENT CHATS</p>
  <input id="searchHistory" oninput="filterHistory()" placeholder="🔍 Search chats..." class="w-full bg-white/10 text-white placeholder-white/40 text-xs px-3 py-2.5 rounded-lg mb-3 outline-none">
  <div id="historyList" class="flex-1 overflow-y-auto text-sm space-y-1"></div>
  <div class="text-xs text-white/50 space-y-2 py-4 border-t border-white/10">
    <p>💡 Ideas</p><p>📚 Help</p>
  </div>
  <div class="bg-gradient-to-br from-blue-600 to-indigo-600 rounded-2xl p-4">
    <p class="font-bold">TREVO Pro</p>
    <p class="text-xs text-white/70 mt-1 mb-3">Faster replies, more features.</p>
    <button class="w-full bg-white text-black text-xs py-2 rounded-full font-bold">Go Pro →</button>
  </div>
  <div class="pt-4 text-sm">
    @auth
      <p class="font-semibold truncate">{{ Auth::user()->name }}</p>
      <p class="text-xs text-white/50 truncate">{{ Auth::user()->email }}</p>
      @if(Auth::user()->is_admin)<a href="/users" class="block mt-2 text-xs bg-white text-black px-3 py-2 rounded-full font-bold text-center">👑 Dashboard</a>@endif
      <form method="POST" action="/logout" class="mt-2"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button class="w-full bg-red-500/20 text-red-300 py-2 rounded-full text-xs">Logout</button></form>
    @else
      <a href="/login" class="block text-center bg-white text-black py-2 rounded-full text-xs font-bold">Login</a>
      <a href="/register" class="block text-center bg-white/10 py-2 rounded-full text-xs mt-2">Register</a>
    @endauth
  </div>
</div>

<!-- MAIN -->
<div class="flex-1 flex flex-col min-w-0">
  <div class="flex items-center justify-between px-6 py-4 bg-white border-b">
    <div><p class="font-extrabold text-xl">TREVO AI</p><p class="text-xs text-green-600 font-semibold">● Online • GPT-4 Level</p></div>
    <span class="text-xs bg-purple-50 text-purple-600 px-3 py-1.5 rounded-full font-bold">✨ Free Plan</span>
  </div>
  @if(session('error'))<div class="bg-red-100 text-red-600 text-sm text-center py-2">{{ session('error') }}</div>@endif
  <div id="chatBox" class="flex-1 overflow-y-auto p-4 md:p-8 max-w-4xl w-full mx-auto">
    <div id="welcomeMsg" class="flex flex-col items-center justify-center text-center py-16">
      <div class="w-20 h-20 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-3xl mb-5 shadow-lg">T</div>
      <h1 class="text-3xl md:text-4xl font-extrabold mb-3">How can I help you today?</h1>
      <p class="text-gray-500 text-[16px] max-w-md leading-relaxed">Welcome to <b>TREVO AI!</b> 👋 I'm here to help you learn, build, and create faster.</p>
      <div class="flex gap-2 mt-6 flex-wrap justify-center">
        <button onclick="document.getElementById('msgInput').value='Help me write a CV'; document.getElementById('msgInput').focus()" class="bg-white border px-4 py-2 rounded-full text-sm hover:bg-gray-50">📝 Write a CV</button>
        <button onclick="document.getElementById('msgInput').value='Explain photosynthesis simply'; document.getElementById('msgInput').focus()" class="bg-white border px-4 py-2 rounded-full text-sm hover:bg-gray-50">📚 Explain a topic</button>
        <button onclick="document.getElementById('msgInput').value='Give me business ideas in Tanzania'; document.getElementById('msgInput').focus()" class="bg-white border px-4 py-2 rounded-full text-sm hover:bg-gray-50">💡 Business ideas</button>
      </div>
    </div>
    </div>
  <div class="p-4 bg-white border-t">
    <div class="max-w-4xl mx-auto flex gap-2 items-center border-2 border-indigo-200 rounded-full p-1.5 pl-5">
      <input id="msgInput" onkeydown="if(event.key==='Enter') send()" placeholder="Ask TREVO AI anything..." class="flex-1 outline-none text-[15px] bg-transparent">
      <button onclick="send()" class="bg-blue-600 hover:bg-blue-700 text-white w-11 h-11 rounded-full shrink-0 text-lg">➤</button>
    </div>
    <p class="text-center text-xs text-gray-400 mt-2">TREVO AI can make mistakes. Built by Trevo Dale • Tanzania</p>
  </div>
</div>

<script>
function escapeHtml(s){ return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
function formatReply(t){ return t.replace(/\n/g,'<br>'); }
async function loadHistory(){
  let box=document.getElementById('historyList'); if(!box) return;
  let res=await fetch('/api/history'); let data=await res.json();
  if(!data.length){ box.innerHTML='<p class="text-white/40 text-xs p-2">No chats yet</p>'; return; }
  box.innerHTML=data.map(c=>`<div class="group flex items-center gap-1 p-2.5 rounded-lg hover:bg-white/10 cursor-pointer"><span onclick="loadOldChat('${c.message.replace(/'/g,"\\'")}')" class="truncate flex-1">💬 ${escapeHtml(c.message.substring(0,30))}</span><button onclick="deleteChat(${c.id},event)" class="opacity-0 group-hover:opacity-100 text-red-400 text-xs">✕</button></div>`).join('');
}
function filterHistory(){ let q=document.getElementById('searchHistory').value.toLowerCase(); document.querySelectorAll('#historyList > div').forEach(d=>{ d.style.display=d.innerText.toLowerCase().includes(q)?'flex':'none'; }); }
async function deleteChat(id,e){ e.stopPropagation(); if(!confirm('Delete this chat?')) return; await fetch('/api/chat/'+id,{method:'DELETE',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}}); loadHistory(); }
function copyReply(btn){ let t=btn.parentElement.querySelector('.reply-text').innerText; navigator.clipboard.writeText(t); btn.innerText='Copied ✓'; setTimeout(()=>btn.innerText='📋 Copy',1500); }
function loadOldChat(m){ document.getElementById('msgInput').value=m; document.getElementById('msgInput').focus(); }
async function send(){
  let input=document.getElementById('msgInput'); let msg=input.value.trim(); if(!msg) return;
  let chat=document.getElementById('chatBox');
  let welcome=document.getElementById('welcomeMsg'); if(welcome) welcome.remove();
  chat.innerHTML+=`<div class="flex justify-end mb-6"><div class="bg-blue-600 text-white px-5 py-3 rounded-2xl rounded-br-md max-w-[85%]">${escapeHtml(msg)}</div></div>`;
  input.value=''; chat.scrollTop=chat.scrollHeight;
  let lid='l-'+Date.now();
  chat.innerHTML+=`<div id="${lid}" class="flex gap-3 mb-6"><div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold shrink-0">T</div><div class="bg-white border shadow-sm p-5 rounded-2xl text-gray-400">Thinking...</div></div>`;
  chat.scrollTop=chat.scrollHeight;
  let res=await fetch('/api/chat',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},body:JSON.stringify({message:msg})});
  let data=await res.json();
  document.getElementById(lid).remove();
  chat.innerHTML+=`<div class="flex gap-3 mb-6"><div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold shrink-0">T</div><div class="bg-white border shadow-sm p-5 rounded-2xl max-w-[85%] leading-relaxed"><div class="reply-text">${formatReply(data.reply||'No reply')}</div><button onclick="copyReply(this)" class="text-xs bg-gray-100 px-2 py-1 rounded-full mt-3">📋 Copy</button></div></div>`;
  chat.scrollTop=chat.scrollHeight; loadHistory();
}
loadHistory();
</script>
</body>
</html>