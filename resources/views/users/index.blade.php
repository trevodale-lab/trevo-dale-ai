<!DOCTYPE html><html><head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 p-4 md:p-8">
<div class="max-w-5xl mx-auto">
<div class="flex justify-between items-center mb-6">
<h1 class="text-2xl font-extrabold">👑 Admin Dashboard</h1>
<a href="/" class="bg-violet-600 text-white px-4 py-2 rounded-full text-sm">Back to Chat</a>
</div>

<div class="grid grid-cols-3 gap-3 mb-6">
<div class="bg-white p-5 rounded-2xl text-center"><p class="text-3xl font-extrabold">{{$totalUsers}}</p><p class="text-gray-500 text-sm">Total Users</p></div>
<div class="bg-white p-5 rounded-2xl text-center"><p class="text-3xl font-extrabold">{{$totalChats}}</p><p class="text-gray-500 text-sm">Total Chats</p></div>
<div class="bg-white p-5 rounded-2xl text-center"><p class="text-3xl font-extrabold">{{$todayChats}}</p><p class="text-gray-500 text-sm">Chats Today</p></div>
</div>

<div class="bg-white p-6 rounded-2xl mb-6">
<h2 class="font-bold mb-4">Recent Chats (What user's asked)</h2>
@foreach($recentChats as $c)
<div class="border-b py-3 flex justify-between"><div><p class="text-sm"><b>{{$c->user?->name ?? 'Guest'}}:</b> {{$c->message}}</p><p class="text-xs text-gray-400 truncate max-w-[400px]">AI: {{$c->reply}}</p></div><span class="text-xs text-gray-400">{{$c->created_at->diffForHumans()}}</span></div>
@endforeach
</div>

<div class="bg-white p-6 rounded-2xl">
<h2 class="font-bold mb-4">All Users ({{$totalUsers}})</h2>
<input id="searchUser" oninput="filterUsers()" placeholder="🔍 Search users..." class="w-full bg-gray-100 px-4 py-2.5 rounded-xl text-sm outline-none mb-4">
@if(session('success'))<p class="text-green-600 text-sm mb-3">{{ session('success') }}</p>@endif
@if(session('error'))<p class="text-red-600 text-sm mb-3">{{ session('error') }}</p>@endif
<table class="w-full text-left" id="usersTable"><tr class="border-b text-gray-500 text-sm"><th class="py-3">Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Action</th></tr>
@foreach($users as $u)<tr class="border-b"><td class="py-3 font-semibold">{{$u->name}}</td><td>{{$u->email}}</td><td>@if($u->is_admin)<span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-bold">ADMIN</span>@else<span class="bg-gray-100 px-2 py-1 rounded-full text-xs">User</span>@endif</td><td>{{$u->created_at->format('d M Y')}}</td><td class="py-3">@if($u->id != auth()->id())<form method="POST" action="/users/{{$u->id}}" onsubmit="return confirm('Delete {{$u->name}}?')">@csrf @method('DELETE')<button class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">Delete</button></form>@else<span class="text-xs text-gray-400">You</span>@endif</td></tr>@endforeach
</table>
</div>
</div>
<script>
function filterUsers(){
  let q=document.getElementById('searchUser').value.toLowerCase();
  document.querySelectorAll('#usersTable tr').forEach((row,i)=>{
    if(i==0) return;
    row.style.display=row.innerText.toLowerCase().includes(q)?'':'none';
  });
}
</script>
</body>
</html>