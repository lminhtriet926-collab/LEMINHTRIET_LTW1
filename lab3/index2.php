<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>

<body>
    <?php require_once __DIR__ . "/includes/header.php";
    require_once __DIR__ . "/Classes/Student.php";

    ?>
    <main class="container my-5">
        <section class="mb-5">
            <h3 class="mb-3">Danh sách sinh viên</h3>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Mã SV</th>
                        <th>Họ tên</th>
                        <th>Gioi tinh</th>
                        <th>Nam sinh</th>
                        <th>Html</th>
                        <th>Css</th>
                        <th>PHP</th>
                        <th>Tong diem</th>
                        // ***
                        // ***
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($students as $student) {
                        $student->showInfo();
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>

    <?php
    require __DIR__ . "/includes/footer.php";

    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>

</html>