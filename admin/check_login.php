<?php
include dirname(__DIR__) . '/koneksi.php';

$username = 'ilhamboyfurtune';
$password = 'DIHAPUS';

echo "Testing login with:<br>";
echo "Username: $username<br>";
echo "Password: $password<br>";
echo "MD5 Password: " . md5($password) . "<br><br>";

$query = "SELECT * FROM users WHERE username = '$username' AND role = 'admin'";
$result = mysqli_query($koneksi, $query);

if(mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    echo "User found in database!<br>";
    echo "Stored password hash: " . $user['password'] . "<br>";
    
    if(md5($password) == $user['password']) {
        echo "<span style='color:green'>✓ MD5 MATCH! Login akan berhasil.</span>";
    } else {
        echo "<span style='color:red'>✗ MD5 MISMATCH!</span>";
    }
} else {
    echo "<span style='color:red'>User tidak ditemukan di database!</span>";
}
?>