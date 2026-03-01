<?php
$conn = mysqli_connect("localhost","root","","ujikom_12rpl2_rikaaa");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password_baru = $_POST['password_baru'];

    // cek user ada atau tidak
    $cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");

    if(mysqli_num_rows($cek) > 0){

        $query = mysqli_query($conn, "
            UPDATE user 
            SET password='$password_baru' 
            WHERE username='$username'
        ");

        if($query){
            echo "
            <script>
                alert('Password berhasil diubah');
                window.location='login.php';
            </script>
            ";
        }else{
            echo "Gagal reset password";
        }

    }else{
        echo "
        <script>
            alert('Username tidak ditemukan');
            window.location='lupa_password.php';
        </script>
        ";
    }
}
?>