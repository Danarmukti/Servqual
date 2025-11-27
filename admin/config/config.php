<?php

session_start();

require 'dbcon.php';
date_default_timezone_set('Asia/Jakarta');

$hari = ['Sun' => 'Minggu', 'Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu'];
$bulan = ['Jan' => 'Januari', 'Feb' => 'Februari', 'Mar' => 'Maret', 'Apr' => 'April', 'May' => 'Mei', 'Jun' => 'Juni', 'Jul' => 'Juli', 'Aug' => 'Agustus', 'Sep' => 'September', 'Oct' => 'Oktober', 'Nov' => 'November', 'Dec' => 'Desember'];
$tanggal = $hari[date('D')] . ', ' . date('d') . ' ' . $bulan[date('M')] . ' ' . date('Y');
$namaTTD = "John Doe";

function formatTanggal($tanggal)
{
    return date("d-M-Y H:i:s", strtotime($tanggal));
}

function validate($inputData)
{
    global $conn;
    $validateData = mysqli_real_escape_string($conn, $inputData);
    return trim($validateData);
}


function getParamId($type)
{
    if (isset($_GET[$type])) {
        if ($_GET[$type] != '') {
            return $_GET[$type];
        } else {
            return '<h5> Id not found </h5';
        }
    } else {
        return '<h5> Id not given </h5';
    }
}

function redirect($url, $status, $response)
{
    if ($response != 200) {
        $colorAlert = "danger";
    } else {
        $colorAlert = "success";
    }
    $_SESSION['response'] = $colorAlert;
    $_SESSION['status'] = $status;
    header('Location: ' . $url);
    exit(0);
}

function alertMessage()
{
    if (isset($_SESSION['status'])) {
        echo '
        <div class="alert alert-' . $_SESSION['response'] . ' alert-dismissible fade show" role="alert">
           <h6>' . $_SESSION['status'] . '</h6>
            <button type="button" class="btn btn-close" data-bs-dismiss="alert" aria-label="Close">x</button>
        </div>
        ';
        unset($_SESSION['status']);
    }
}

function insert($tableName, $data)
{

    global $conn;

    $table = validate($tableName);

    $columns = array_keys($data);
    $values = array_values($data);

    $finalColumn = implode(',', $columns);
    $finalValues = "'" . implode("', '", $values) . "'";

    $query = "INSERT INTO $table ($finalColumn) VALUES ($finalValues)";
    $result = mysqli_query($conn, $query);
    return $result;

}

function update($tableName, $id, $data, $idDetail)
{

    global $conn;

    $table = validate($tableName);
    $id = validate($id);

    $updateDataString = "";

    foreach ($data as $column => $value) {
        $updateDataString .= $column . '=' . "'$value',";
    }

    $finalUpdateData = substr(trim($updateDataString), 0, -1);
    $query = "UPDATE $table SET $finalUpdateData WHERE $idDetail='$id'";
    $result = mysqli_query($conn, $query);
    return $result;
}

function getAll($tableName, $status = NULL)
{
    global $conn;

    $table = validate($tableName);
    $status = validate($status);

    if ($status == 'status') {
        $query = "SELECT * FROM $table WHERE status='0'";
    } else {
        $query = "SELECT * FROM $table ";
    }
    $result = mysqli_query($conn, $query);
    return $result;
}

function getById($tableName, $id, $idDetail)
{

    global $conn;

    $table = validate($tableName);
    $id = validate($id);

    $query = "SELECT * FROM $table WHERE $idDetail='$id' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result) {
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $response = [
                'status' => 200,
                'data' => $row,
                'message' => "Record Found"
            ];
            return $response;
        } else {
            $response = [
                'status' => 404,
                'message' => "Data Not Found!"
            ];
            return $response;
        }
    } else {
        $response = [
            'status' => 500,
            'message' => "Something went wrong!"
        ];
        return $response;
    }

}

function delete($tableName, $id, $idDetail)
{

    global $conn;

    $table = validate($tableName);
    $id = validate($id);

    $query = "DELETE FROM $table WHERE $idDetail='$id' LIMIT 1";
    $result = mysqli_query($conn, $query);

    return $result;
}

function logoutsession()
{
    unset($_SESSION['loggedin']);
    unset($_SESSION['loggedinuser']);
}

function jsonResponse($status, $statusType, $message)
{
    $response = [
        'status' => $status,
        'status_type' => $statusType,
        'message' => $message
    ];
    echo json_encode($response);
    return;
}

function getCount($tablename)
{
    global $conn;

    $table = validate($tablename);

    $query = "SELECT * FROM $table";
    $query_run = mysqli_query($conn, $query);
    if ($query_run) {
        $total_count = mysqli_num_rows($query_run);
        return $total_count;
    } else {
        return 'Something went wrong!';
    }
}
?>