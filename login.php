<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="./assets/css/output.css" rel="stylesheet">
</head>
<body class="flex h-dvh flex-col overflow-hidden">
    <?php include 'includes/header.php'; ?> 
    <main class="relative flex-1 min-h-0 flex justify-center items-center overflow-hidden">
        <div
            class="absolute inset-0 bg-[url('../images/bg-1.jpg')] bg-cover bg-center">
        </div>
        <div
            class="absolute inset-0 bg-black/90">
        </div>
        <div class="relative login-card w-100 h-120 bg-header-color rounded-xl text-white flex flex-col">
            <h1 class="text-5xl flex justify-center text-white m-9">Login</h1>
            <form class="flex flex-col gap-10 mx-10" action="POST">
                <input type="text" placeholder="Username">
                <input type="text" placeholder="Password">
            </form>
        </div>
    </main>
</body>
</html>