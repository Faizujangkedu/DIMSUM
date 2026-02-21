<h1>Dashboard User</h1>
<p>Selamat datang, {{ Auth::user()->name }}!</p>

<form action="{{ route('login') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>
