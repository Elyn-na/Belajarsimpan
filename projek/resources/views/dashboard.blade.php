<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body{
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    background:linear-gradient(135deg,#FFD54F,#FF7043);
    color:white;
    text-align:center;
}
.card{
    background:rgba(0,0,0,0.2);
    padding:40px;
    border-radius:15px;
}
a{
    color:white;
    text-decoration:none;
    font-weight:bold;
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    border:2px solid white;
    border-radius:8px;
}
a:hover{
    background:white;
    color:#FF7043;
}
</style>
</head>
<body>
<div class="card">
<h1>Dashboard</h1>
<p>Selamat datang, {{ $user->name }} 🎉</p>
<a href="/logout">Logout</a>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>
</div>
</body>
</html>