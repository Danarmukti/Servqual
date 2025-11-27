<?php

require 'config/config.php';

if (isset($_POST['loginAdmin'])) {

    $username = validate($_POST['name']);
    $password = validate($_POST['password']);

    if ($username != '' && $password != '') {

        $query = "SELECT * FROM users Where username='$username' && role='admin' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result) {
            $row = mysqli_fetch_assoc($result);

            if (mysqli_num_rows($result) == 1) {
                if (!$password) {
                    $response = 400;
                    redirect('admin.php', 'Invalid Password', $response);
                }

                $_SESSION['loggedin'] = true;
                $_SESSION['loggedinuser'] = [
                    'user_id' => $row['user_id'],
                    'username' => $row['username'],
                    'password' => $row['password'],
                ];
                $response = 200;
                redirect('admin/index.php', 'Login Success!', $response);

            } else {
                $response = 400;
                redirect('admin.php', 'Username Salah!', $response);
            }
        } else {
            redirect('admin.php', 'Something Went Wrong!', $response);
        }

    } else {
        redirect('admin.php', 'Isi Semua Form!', $response);
    }

}

?>