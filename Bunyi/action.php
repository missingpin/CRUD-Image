<?php
$con = mysqli_connect("localhost", "root", "", "informationdb");

if (!$con) {
    die('Connection Failed' . mysqli_connect_error());
}
if (isset($_POST['delete_data'])) {
    $data_id = mysqli_real_escape_string($con, $_POST['data_id']);
    $query = "DELETE FROM userinfo WHERE id='$data_id'";
    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $res = [
            'status' => 200,
            'message' => 'Deleted Successfully'
        ];
        echo json_encode($res);
        return;
    } else {
        $res = [
            'status' => 500,
            'message' => 'Not Deleted'
        ];
        echo json_encode($res);
        return;
    }
}
if (isset($_POST['save_data'])) {
    $image = ""; 
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageinsert = uniqid() . "." . $ext;
        $target = "uploads/" . $imageinsert;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $image = $imageinsert;
        }
    }
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $name = mysqli_real_escape_string($con, $_POST['fullname']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $address = mysqli_real_escape_string($con, $_POST['address']);

    $query = "INSERT INTO userinfo (image, email, name, phone, address) VALUES ('$image', '$email', '$name', '$phone', '$address')";
    $result = mysqli_query($con, $query);

    if ($result) {
        $res = [
            'status' => 200,
            'message' => 'Successfully Inserted.'
        ];
        echo json_encode($res);
        return;
    }
    $res = [
        'status' => 500,
        'message' => 'Error.'
    ];
    echo json_encode($res);
    return;
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $query = "SELECT * FROM userinfo WHERE id='$id'";
    $query_run = mysqli_query($con, $query);

    if (mysqli_num_rows($query_run) == 1) {
        $user = mysqli_fetch_array($query_run);
        
        $res = [
            'status' => 200,
            'data' => $user
        ];
        echo json_encode($res);
        return;
    }
}

if (isset($_POST['edit_data'])) {
    $id = mysqli_real_escape_string($con, $_POST['id']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $name = mysqli_real_escape_string($con, $_POST['fullname']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $address = mysqli_real_escape_string($con, $_POST['address']);

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageinsert = uniqid() . "." . $ext;
        $target = "uploads/" . $imageinsert;
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageinsert);
    $query = "UPDATE userinfo SET image='$imageinsert', email='$email', name='$name', phone='$phone', address='$address' WHERE id='$id'";
    }
    else {
        $query = "UPDATE userinfo SET email='$email', name='$name', phone='$phone', address='$address' WHERE id='$user_id'";
    }
    $result = mysqli_query($con, $query);

    if ($result) {
        $res = [
            'status' => 200,
            'message' => 'Successfully Updated.'
        ];
        echo json_encode($res);
        return;
    }
    $res = [
        'status' => 500,
        'message' => 'Error.'
    ];
    echo json_encode($res);
    return;
}
?>