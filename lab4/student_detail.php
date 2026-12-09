<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>

<body>
    <?php
    require __DIR__ . "/includes/header.php";

    require_once __DIR__ . "/dao/StudentDAO.php";
    $studentDAO = new StudentDAO();
    if (!isset($_GET["id"])) {
        // chuyển hướng
        header("Location: student_index.php");
        exit;
    }
    $id = (int)$_GET["id"];
    $student = $studentDAO->getById($id);
    ?>
    <main class="container my-5">
        <section class="mb-5">
            <?php if ($student == null) { ?>
                <div class="alert alert-warning">
                    Không tìm thấy thông tin sinh viên!
                </div>
            <?php } else { ?>
                <h2 class="mb-4">Chi tiết sinh viên</h2>
                <table class="table table-bordered">
                    <tr>
                        <th width="200">Mã sinh viên</th>
                        <td><?= $student->studentCode ?></td>
                    </tr>
                    <tr>
                        <th>Họ và tên</th>
                        <td><?= $student->fullName ?></td>
                    </tr>
                    <tr>
                        <th>Số điện thoại</th>
                        <td><?= $student->phone ?></td>
                    </tr>
                    <tr>
                        <th>Giới tính</th>
                        <td><?= $student->gender ?></td>
                    </tr>
                </table>
            <?php }
            require __DIR__ . "/includes/footer.php"; ?>
            <a href="student_index.php" class="btn btn-secondary">
                Quay lại
            </a>
        </section>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>

</html>