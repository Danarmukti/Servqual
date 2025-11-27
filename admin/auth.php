<?php

if (isset($_SESSION['loggedin'])) {
    $nama = validate($_SESSION['loggedinuser']['username']);

    $query = "SELECT * FROM users Where nama='$nama' && role='admin' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 0) {

        logoutsession();
        $response = 400;
        redirect('../index.php', 'Access Denied!', $response);

    }
} else {
    $response = 400;
    redirect('../index.php', 'Login sebagai admin terlebih dahulu', $response);
}


?>