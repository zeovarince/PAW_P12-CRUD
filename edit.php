<?php
include 'db.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $major = $_POST['major'];

    if ($_FILES['photo']['name']) {
        $photo = $_FILES['photo']['name'];
        $target = 'uploads/' . basename($photo);
        move_uploaded_file($_FILES['photo']['tmp_name'], $target);
        unlink('uploads/' . $data['photo']);
        $sql = "UPDATE students SET name='$name', email='$email', major='$major', photo='$photo' WHERE id=$id";
    } else {
        $sql = "UPDATE students SET name='$name', email='$email', major='$major' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header('Location: index.php');
        exit();
    } else {
        echo mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #eef2f7;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            border-radius: 12px;
            padding: 25px 30px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        input[type="text"],
        input[type="email"],
        input[type="file"] {
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            padding: 8px 12px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover {
            background: #1e3a8a;
        }

        a.back-btn {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: #2563eb;
            font-weight: 500;
        }

        a.back-btn:hover {
            text-decoration: underline;
        }

        img {
            border-radius: 6px;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Edit Mahasiswa</h1>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" value="<?php echo $data['name']; ?>" required>
            <input type="email" name="email" value="<?php echo $data['email']; ?>" required>
            <input type="text" name="major" value="<?php echo $data['major']; ?>" required>
            <label>Foto Saat Ini:</label>
            <img src="uploads/<?php echo $data['photo']; ?>" width="100">
            <input type="file" name="photo">
            <button type="submit" name="update">Update</button>
        </form>
        <a href="index.php" class="back-btn">Kembali</a>
    </div>
</body>
</html>