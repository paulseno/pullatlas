<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pull Atlas</title>
    <link href="./assets/css/output.css" rel="stylesheet">
</head>
<body class="flex h-dvh flex-col overflow-hidden">
    <?php include 'includes/header.php'; ?>

    <!--browse section-->
    <main class="relative flex-1 min-h-0 flex justify-center items-center overflow-hidden">
        <div
            class="absolute inset-0 bg-[url('../images/bg-1.jpg')] bg-cover bg-center">
        </div>
        <div
            class="absolute inset-0 bg-black/90">
        </div>
        <section class="hero relative z-10 w-full max-w-6xl h-full min-h-0 px-6 py-8 flex justify-center items-center overflow-hidden gap-16">
            <div class="welcome w-full max-w-6/12 min-w-0 flex flex-col justify-center items-center gap-6">
                <h1 class="text-7xl text-gray-300 font-bold">PullAtlas</h1>
                <h3 class="text-4xl text-gray-400 text-center">A Gacha Game Pull Calculator</h3>
                <div class="mantra flex flex-col items-center">
                    <p class=" text-gray-400">Your all-in-one calculator to fuel your gambling addiction.</p>
                    <p class=" text-gray-400">Plan Ahead. Pull Smarter.</p>
                </div>
                <a href="login.php" class="login-link text-black bg-accent-color rounded-2xl px-10 py-2">Get Started</a>
            </div>
            <div class="carousel flex-1 h-full min-h-0 overflow-hidden flex flex-col">
                <h1 class="shrink-0 text-4xl text-gray-300 flex flex-col items-center justify-center">Featured Games</h1>
                <hr class="mt-7 text-gray-700">
                <div class="card-container w-full flex flex-col gap-4 mt-3">
                    <div class="card-item">
                        <p>Genshin Impact</p>
                        <img src="assets/images/bg-1.jpg">
                    </div>
                    <div class="card-item">
                        <p>Wuthering Waves</p>
                        <img src="assets/images/bg-2.jpg">
                    </div>
                    <div class="card-item">
                        <p>Zenless Zone Zero</p>
                        <img src="assets/images/bg-3.jpg">
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
