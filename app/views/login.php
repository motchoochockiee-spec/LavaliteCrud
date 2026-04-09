<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="/public/css/output.css" rel="stylesheet">
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<form method="POST" action="<?= url('login'); ?>" 
      class="bg-white p-8 rounded-xl shadow-lg w-96">

    <?= csrf_field(); ?>

    <h2 class="text-2xl font-bold mb-6 text-center">
        Welcome Back 👋
    </h2>

    <!-- ERROR MESSAGE -->
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="bg-red-100 text-red-700 p-2 rounded mb-4 text-sm">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <!-- EMAIL -->
    <input type="email" name="email" placeholder="Email" required
        class="w-full p-2 mb-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400">

    <!-- PASSWORD -->
    <input type="password" name="password" placeholder="Password" required
        class="w-full p-2 mb-4 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400">

    <!-- BUTTON -->
    <button class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600 transition">
        Login
    </button>

</form>

</body>
</html>