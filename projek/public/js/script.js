function toggleForm() {
    document.getElementById("loginForm").classList.toggle("active");
    document.getElementById("registerForm").classList.toggle("active");
}

function register() {
    let name = document.getElementById("regName").value;
    let email = document.getElementById("regEmail").value;
    let password = document.getElementById("regPassword").value;

    if (!name || !email || !password) {
        alert("Semua field harus diisi!");
        return;
    }

    let user = { name, email, password };
    localStorage.setItem("user", JSON.stringify(user));

    alert("Register berhasil!");
    toggleForm();
}

function login() {
    let email = document.getElementById("loginEmail").value;
    let password = document.getElementById("loginPassword").value;

    let storedUser = JSON.parse(localStorage.getItem("user"));

    if (!storedUser) {
        alert("Belum ada akun!");
        return;
    }

    if (email === storedUser.email && password === storedUser.password) {
        alert("Login berhasil! Selamat datang " + storedUser.name);
    } else {
        alert("Email atau password salah!");
    }
}