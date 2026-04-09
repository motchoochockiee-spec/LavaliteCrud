<!DOCTYPE html>
<html>
<head>
    <link href="/css/output.css" rel="stylesheet">
</head>
<body class="p-6 bg-gray-100">

<h1 class="text-xl font-bold mb-4">Update User</h1>

<form method="POST" action="<?= url('admin/users/'.$user['id']); ?>">
    <?= csrf_field(); ?>
    <input type="hidden" name="_method" value="PATCH">

    <input name="name" value="<?= $user['name']; ?>" 
        class="border p-2 mb-2 block">

    <input name="password" type="password" placeholder="New Password"
        class="border p-2 mb-2 block">

    <select name="role" class="border p-2 mb-2">
        <option value="user" <?= $user['role']=='user'?'selected':'' ?>>User</option>
        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
    </select>

    <button class="bg-blue-500 text-white px-4 py-2 rounded">
        Update
    </button>
</form>

</body>
</html>