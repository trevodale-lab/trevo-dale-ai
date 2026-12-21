<h1>All Users - Admin Only</h1>
<table border="1" cellpadding="10">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Is Admin?</th></tr>
    @foreach($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->is_admin ? 'YES - ADMIN' : 'No' }}</td>
    </tr>
    @endforeach
</table>