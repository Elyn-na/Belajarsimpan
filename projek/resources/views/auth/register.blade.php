<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<style>
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial;
    background:linear-gradient(135deg,#FFD54F,#FF7043);
}
.card{
    background:white;
    padding:40px;
    border-radius:15px;
    width:320px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    text-align:center;
}
input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ccc;
}
button{
    width:100%;
    padding:10px;
    background:#FF7043;
    border:none;
    color:white;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}
button:hover{
    background:#f4511e;
}
a{
    text-decoration:none;
    color:#ff7043;
}
</style>
</head>
<body>
<div class="card">
<h2>Register</h2>

@if ($errors->any())
<ul style="color:red">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
@endif

<form method="POST" action="/register">
@csrf
<input type="text" name="name" placeholder="Nama" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Register</button>
</form>

<p>Sudah punya akun? <a href="/login">Login</a></p>
</div>
</body>
</html>