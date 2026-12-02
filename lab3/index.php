<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
   <?php require __DIR__ . "/includes/header.php"; ?>
   <?php require __DIR__ . "/Function/common.php"; ?>
   
    <!-- main -->
<main class="container my-5">

    <section class="mb-5">
        <?php showProductTable($products_C1, "Danh sách Loại C1"); ?>
    </section>

    <section class="mb-5">
        <?php showProductTable($products_C2, "Danh sách Loại C2"); ?>
    </section>

    

</main>

    <?php require __DIR__ . "/includes/footer.php" ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>