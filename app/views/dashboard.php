<!DOCTYPE html>
<html>
<head>
   <meta charset="UTF-8">
   <title>Admin Dashboard</title>
   <link href="/public/css/output.css" rel="stylesheet">
</head>

<body class="bg-gray-100 p-6">

<?php 
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<!-- =====================
HEADER
===================== -->
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">User Management</h1>

    <a href="<?= url('logout'); ?>" 
       class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
       Logout
    </a>
</div>


<!-- =====================
TOAST SUCCESS
===================== -->
<?php if(isset($_SESSION['success'])): ?>
    <div id="toast"
         class="fixed top-5 right-5 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 transform translate-x-full opacity-0 transition-all duration-500 z-50">

        <span>✅</span>
        <span><?= $_SESSION['success']; ?></span>
    </div>
<?php unset($_SESSION['success']); endif; ?>


<!-- =====================
CREATE USER
===================== -->
<div class="bg-white p-4 rounded-xl shadow mb-6">
<form method="POST" action="<?= url('admin/users/create'); ?>" 
      class="flex flex-wrap gap-3">

    <?= csrf_field(); ?>

    <input name="name" placeholder="Name" required
        class="p-2 border rounded w-40">

    <input name="email" type="email" placeholder="Email" required
        class="p-2 border rounded w-56">

    <input name="password" type="password" placeholder="Password" required minlength="4"
        class="p-2 border rounded w-40">

    <select name="role" class="p-2 border rounded">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select>

    <button class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">
        Add User
    </button>
</form>
</div>


<!-- =====================
TABLE
===================== -->
<div class="bg-white shadow rounded-xl overflow-hidden">
<table class="w-full">

<thead class="bg-gray-200 text-left">
<tr>
    <th class="p-3">ID</th>
    <th class="p-3">Edit User</th>
    <th class="p-3">Email</th>
    <th class="p-3">Role</th>
    <th class="p-3">Actions</th>
</tr>
</thead>

<tbody>
<?php 
$users = db()->table('users')->get_all();
foreach($users as $user): 
?>

<tr class="border-t hover:bg-gray-50 transition">
    <td class="p-3"><?= $user['id']; ?></td>

    <td class="p-3">
        <form method="POST" action="<?= url('admin/users/update/'.$user['id']); ?>" class="space-y-1">
            <?= csrf_field(); ?>

            <input name="name" value="<?= $user['name']; ?>"
                   class="border p-1 rounded w-full">

            <input name="email" type="email" value="<?= $user['email']; ?>"
                   class="border p-1 rounded w-full">

            <input name="password" type="password" placeholder="New Password"
                   class="border p-1 rounded w-full">

            <select name="role" class="border p-1 rounded w-full">
                <option value="user" <?= $user['role']=='user'?'selected':'' ?>>User</option>
                <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
            </select>

            <button class="bg-blue-500 text-white px-3 py-1 rounded w-full hover:bg-blue-600 transition">
                Update
            </button>
        </form>
    </td>

    <td class="p-3"><?= $user['email']; ?></td>
    <td class="p-3"><?= $user['role']; ?></td>

    <td class="p-3">
        <button 
            onclick="openModal(<?= $user['id']; ?>)"
            class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
            Delete
        </button>
    </td>
</tr>

<?php endforeach; ?>
</tbody>

</table>
</div>


<!-- =====================
DELETE MODAL
===================== -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

    <div class="bg-white p-6 rounded-xl shadow-xl w-80 text-center">

        <h2 class="text-lg font-bold mb-3">Confirm Delete</h2>
        <p class="text-gray-600 mb-5">Are you sure you want to delete this user?</p>

        <div class="flex justify-center gap-4">
            <button onclick="closeModal()" 
                class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 transition">
                Cancel
            </button>

            <a id="confirmDeleteBtn"
               class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition">
               Delete
            </a>
        </div>

    </div>
</div>


<!-- =====================
SCRIPTS
===================== -->
<script>
// DELETE MODAL
function openModal(userId) {
    const modal = document.getElementById('deleteModal');
    const confirmBtn = document.getElementById('confirmDeleteBtn');

    confirmBtn.href = `/admin/users/delete/${userId}`;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal() {
    const modal = document.getElementById('deleteModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}


// TOAST
window.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('toast');

    if (toast) {
        setTimeout(() => {
            toast.classList.remove('translate-x-full', 'opacity-0');
        }, 100);

        setTimeout(() => {
            toast.classList.add('translate-x-full', 'opacity-0');
        }, 3000);
    }
});
</script>

</body>
</html>