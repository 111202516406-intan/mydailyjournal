<?php
// memulai session atau melanjutkan session yang sudah ada
session_start();

// menyertakan code dari file koneksi
include "koneksi.php";

// check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) {
    header("location:admin.php");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil nilai input
    $userInput = $_POST['user'];
    $passInput = $_POST['pass'];

    // Cek username kosong (validasi server-side)
    if ($userInput == "") {
        echo "Username tidak boleh kosong!";
        exit;
    }

    // Cek password kosong (validasi server-side)
    if ($passInput == "") {
        echo "Password tidak boleh kosong!";
        exit;
    }

    // jika lolos semua validasi
    $username = $userInput;
    $password = md5($passInput); // menggunakan fungsi enkripsi md5 supaya sama dengan password yang tersimpan di database

    // prepared statement
    $stmt = $conn->prepare("SELECT * 
                            FROM user 
                            WHERE username=? AND password=?");

    // parameter binding
    $stmt->bind_param("ss", $username, $password); // username string dan password string

    // database executes the statement
    $stmt->execute();

    // menampung hasil eksekusi
    $hasil = $stmt->get_result();

    // mengambil baris dari hasil sebagai array asosiatif
    $row = $hasil->fetch_array(MYSQLI_ASSOC);

    // check apakah ada baris hasil data user yang cocok
    if (!empty($row)) {
        // jika data ada (berhasil), simpan username ke session dan alihkan ke halaman admin
        $_SESSION['username'] = $row['username'];
        header("location:admin.php");
    } else {
        // jika data tidak ada (gagal), tetap di halaman login
        header("location:login.php");
    }

    // menutup koneksi database
    $stmt->close();
    $conn->close();
} else {
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | Daily Journal</title>

    <!-- Favicon Website (disamakan dengan index.html) -->
    <link rel="icon" href="https://img.pikbest.com/png-images/20240821/simple-modern-book-logo-vector_10745589.png!sw800" />

    <!-- Bootstrap CSS CDN -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />

    <!-- Bootstrap Icons CDN -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />
  </head>
  <body class="bg-danger-subtle">
    <div class="container mt-5 pt-5">
      <div class="row">
        <div class="col-12 col-sm-8 col-md-6 m-auto">
          <div class="card border-0 shadow rounded-5">
            <div class="card-body">
              <div class="text-center mb-3">
                <i class="bi bi-person-circle h1 display-4"></i>
                <p>My Daily Journal</p>
                <hr />
              </div>

              <!-- Form Login -->
              <form action="" method="post" id="loginForm">
                <input
                  type="text"
                  name="user"
                  id="user"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Username"
                />

                <input
                  type="password"
                  name="pass"
                  id="pass"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Password"
                />

                <div class="text-center my-3 d-grid">
                  <button class="btn btn-danger rounded-4">Login</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Validasi Client-Side menggunakan JavaScript -->
    <script>
      document.getElementById("loginForm").addEventListener("submit", function(event) {
        const user = document.getElementById("user").value.trim();
        const pass = document.getElementById("pass").value.trim();

        // Cek username kosong
        if (user === "") {
          alert("Username tidak boleh kosong!");
          event.preventDefault();
          return;
        }

        // Cek password kosong
        if (pass === "") {
          alert("Password tidak boleh kosong!");
          event.preventDefault();
          return;
        }
      });
    </script>

    <!-- Bootstrap JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

<?php
}
?>