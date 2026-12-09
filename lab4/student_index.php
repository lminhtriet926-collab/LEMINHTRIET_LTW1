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
    require_once __DIR__ . "/includes/header.php";
    require_once __DIR__ . "/dao/StudentDAO.php";

    $studentDAO = new StudentDAO();
    $students = $studentDAO->getAll();

    require_once __DIR__ . "/includes/header.php";
    ?>

    <main class="container my-5">
        <div class="card shadow-sm border-0 rounded-3">
            <!-- Phần tiêu đề & nút thêm mới -->
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <h4 class="mb-0 fw-semibold text-dark">Danh sách sinh viên</h4>
                <a href="student_add.php" class="btn btn-primary">
                    +Thêm sinh viên
                </a>
            </div>

            <!-- Phần bảng dữ liệu -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-4" style="width: 70px;">STT</th>
                                <th>Mã SV</th>
                                <th>Họ và tên</th>
                                <th>Điện thoại</th>
                                <th>Giới tính</th>
                                <th class="text-center pe-4" style="width: 220px;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($students)) : ?>
                                <?php foreach ($students as $key => $student) : ?>
                                    <tr>
                                        <td class="ps-4 text-muted fw-medium"><?= $key + 1 ?></td>
                                        <td class="fw-semibold text-primary"><?= htmlspecialchars($student->studentCode) ?></td>
                                        <td><?= htmlspecialchars($student->fullName) ?></td>
                                        <td>
                                            <?= !empty($student->phone) ? htmlspecialchars($student->phone) : '<span class="text-muted fst-italic">Chưa cập nhật</span>' ?>
                                        </td>
                                        <td>
                                            <?php if ($student->gender === 'Nam') : ?>
                                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3">Nam</span>
                                            <?php else : ?>
                                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3"><?= htmlspecialchars($student->gender) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center pe-4">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="student_detail.php?id=<?= $student->id; ?>" class="btn btn-outline-info">Chi tiết</a>
                                                <a href="#" class="btn btn-outline-warning">Sửa</a>
                                                <a href="#" class="btn btn-outline-danger">Xóa</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">
                                        Không có dữ liệu sinh viên.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <?php require_once __DIR__ . "/includes/footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>


</body>

</html>