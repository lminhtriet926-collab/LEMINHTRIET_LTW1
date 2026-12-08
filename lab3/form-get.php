<?php
$fullname = "";
$age = "";
$email = "";
$gender = "";
$mclass = "";

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $mclass = $_POST['mclass'] ?? '';

    // Kiểm tra họ và tên
    if (empty($fullname)) {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullname) < 5) {
        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";
    }

    // Kiểm tra tuổi
    if ($age === '') {
        $errors[] = "Tuổi không được để trống.";
    } elseif (!is_numeric($age) || $age < 18 || $age > 60) {
        $errors[] = "Tuổi phải là số và nằm trong khoảng từ 18 đến 60.";
    }

    // Kiểm tra giới tính
    if (!in_array($gender, ["1", "2", "3"], true)) {
        $errors[] = "Giới tính không hợp lệ.";
    }

    // Kiểm tra lớp
    if (!in_array($mclass, ["CNTT1", "CNTT2", "CNTT3"], true)) {
        $errors[] = "Lớp không hợp lệ.";
    }

    // Kiểm tra email
    if (empty($email)) {
        $errors[] = "Email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }

    // Chuyển mã giới tính thành chữ
    $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
}
?>


<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin sinh viên</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            background-color: #f1f3f5;
            font-family: Arial, sans-serif;
        }

        .main-box {
            max-width: 600px;
            margin: 50px auto;
        }

        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header {
            background-color: #212529;
            color: white;
            padding: 18px;
        }

        .card-body {
            padding: 25px;
        }

        .form-control,
        .form-select {
            border-radius: 7px;
            padding: 10px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, .15);
        }

        .btn {
            padding: 9px 25px;
            border-radius: 7px;
        }

        .result-title {
            background-color: #212529;
            color: white;
            padding: 12px 16px;
        }

        .table th {
            width: 35%;
            background-color: #f1f1f1;
        }
    </style>
</head>

<body>

    <div class="container main-box">

        <!-- FORM NHẬP THÔNG TIN -->
        <div class="card shadow mb-4">

            <div class="card-header text-center">
                <h4 class="mb-1">THÔNG TIN SINH VIÊN</h4>
                <small>Vui lòng nhập đầy đủ thông tin bên dưới</small>
            </div>

            <div class="card-body">

                <form action="" method="post">

                    <!-- Họ tên -->
                    <div class="mb-3">
                        <label for="fullname" class="form-label fw-semibold">
                            Họ và tên
                        </label>
                        <input type="text" class="form-control"
                            id="fullname" name="fullname"
                            placeholder="Nhập họ và tên"
                            value="<?= htmlspecialchars($fullname) ?>"
                            required>
                    </div>
                    <!-- Tuổi -->
                    <div class="mb-3">
                        <label for="age" class="form-label fw-semibold">
                            Tuổi
                        </label>
                        <input type="number" class="form-control"
                            id="age" name="age"
                            placeholder="Nhập tuổi"
                            value="<?= htmlspecialchars($age) ?>"
                            required>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            Email
                        </label>
                        <input type="email" class="form-control"
                            id="email" name="email"
                            placeholder="example@gmail.com"
                            value="<?= htmlspecialchars($email) ?>"
                            required>
                    </div>

                    <!-- Giới tính -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">
                            Giới tính
                        </label>

                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input"
                                    type="radio" name="gender"
                                    value="1" id="male"
                                    <?= $gender == "1" ? "checked" : "" ?>
                                    required>
                                <label class="form-check-label" for="male">
                                    Nam
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                    type="radio" name="gender"
                                    value="2" id="female"
                                    <?= $gender == "2" ? "checked" : "" ?>>
                                <label class="form-check-label" for="female">
                                    Nữ
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                    type="radio" name="gender"
                                    value="3" id="other"
                                    <?= $gender == "3" ? "checked" : "" ?>>
                                <label class="form-check-label" for="other">
                                    Khác
                                </label>
                            </div>
                        </div>
                    </div>


                    <!-- Lớp -->
                    <div class="mb-4">
                        <label for="mclass" class="form-label fw-semibold">
                            Lớp
                        </label>

                        <select class="form-select" id="mclass" name="mclass" required>
                            <option value="">-- Chọn lớp --</option>
                            <option value="CNTT1" <?= $mclass == "CNTT1" ? "selected" : "" ?>>CNTT1</option>
                            <option value="CNTT2" <?= $mclass == "CNTT2" ? "selected" : "" ?>>CNTT2</option>
                            <option value="CNTT3" <?= $mclass == "CNTT3" ? "selected" : "" ?>>CNTT3</option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-center gap-3">
                        <button type="submit" class="btn btn-primary">
                            Gửi thông tin
                        </button>

                        <button type="button" class="btn btn-secondary"
                            onclick="window.location.href = window.location.pathname">
                            Làm lại
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <!-- HIỂN THỊ KẾT QUẢ -->
        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
            <?php if (count($errors) > 0): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else: ?>
                <!-- Hiển thị bảng thông tin sinh viên -->

                <div class="card shadow">

                    <div class="result-title">
                        <h5 class="mb-0">THÔNG TIN ĐÃ NHẬP</h5>
                    </div>

                    <div class="card-body">

                        <table class="table table-bordered table-striped mb-0">

                            <tr>
                                <th>Họ và tên</th>
                                <td><?= htmlspecialchars($fullname) ?></td>
                            </tr>

                            <tr>
                                <th>Tuổi</th>
                                <td><?= htmlspecialchars($age) ?></td>
                            </tr>

                            <tr>
                                <th>Email</th>
                                <td><?= htmlspecialchars($email) ?></td>
                            </tr>

                            <tr>
                                <th>Giới tính</th>
                                <td><?= htmlspecialchars($genderText) ?></td>
                            </tr>

                            <tr>
                                <th>Lớp</th>
                                <td><?= htmlspecialchars($mclass) ?></td>
                            </tr>

                        </table>

                    </div>
                </div>
            <?php endif; ?>


        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>