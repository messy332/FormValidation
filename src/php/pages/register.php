<?php require_once __DIR__ . '/../utils/compress_output.php' ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="../../images/logo/logo.png">

    <!-- Tailwindcss -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="../../css/register.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/media.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../css/index.css?v=<?php echo time(); ?>">

    <!-- Box Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">


    <title>Registration Form</title>
</head>

<body class="insert-0 bg-[url(../../images/bg/bcg.png)] bg-no-repeat bg-top bg-cover -z-10">
    <div class="absolute inset-0 bg-white/20 -z-10"></div>

    <!-- Navbar -->
    <?php require_once __DIR__ . '/../components/navbar/nav_register.php' ?>

    <!-- Form Path -->
    <div class="box-shadow flex justify-center bg-gray-200 rounded-lg border-2 border-red-950 p-4 w-full max-w-5xl max-h-15 mt-1 mx-auto">
        <?php require_once __DIR__ . '/../components/form/form_register.php' ?>
    </div>

    <footer>
        <!-- Direct actual file path-->
        <?php require_once __DIR__ . '/../components/footer/footer.php' ?>
    </footer>
    <!-- Java Script Path -->
    <script src='../../js/register.js'></script>
</body>

</html>