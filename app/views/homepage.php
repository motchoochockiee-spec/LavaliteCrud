<!DOCTYPE html>
<html>
<head>
    <link href="/public/css/output.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">

<h1 class="text-2xl font-bold mb-4">Welcome 👋</h1>
<a href="<?= url('logout'); ?>" class="text-red-500 mt-4 inline-block">
    Logout
</a>

<div class="bg-white p-4 rounded shadow">
    <p>Hello, <?= $_SESSION['user']['name']; ?>!</p>
    <p class="text-gray-600">You are a normal user.</p>
</div>



</body>
</html>