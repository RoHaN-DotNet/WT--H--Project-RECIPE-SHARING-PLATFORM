<?php
// admin_user.php
include 'config.php';
session_start();

// Only logged-in admin can access
if (!isset($_SESSION['admin_id'])) {
   header('location:Log_In.php');
   exit;
}

// Always keep messages as array
$message = [];

// ---------- Delete User ----------
if (isset($_GET['delete'])) {
   $delete_id = $_GET['delete'];

   $check = $conn->prepare("SELECT User_Type FROM user WHERE Id = ?");
   $check->execute([$delete_id]);
   $row = $check->fetch(PDO::FETCH_ASSOC);

   if ($row && strtolower($row['User_Type']) !== 'admin') {
      $delete = $conn->prepare("DELETE FROM user WHERE Id = ?");
      $delete->execute([$delete_id]);
      $message[] = "Account deleted successfully!";
   } else {
      $message[] = "You cannot delete an Admin account!";
   }
}

// ---------- Deactivate User ----------
if (isset($_GET['deactivate'])) {
   $deact_id = $_GET['deactivate'];

   $check = $conn->prepare("SELECT User_Type FROM user WHERE Id = ?");
   $check->execute([$deact_id]);
   $row = $check->fetch(PDO::FETCH_ASSOC);

   if ($row && strtolower($row['User_Type']) !== 'admin') {
      $update = $conn->prepare("UPDATE user SET Status = 'Inactive' WHERE Id = ?");
      $update->execute([$deact_id]);
      $message[] = "Account deactivated successfully!";
   } else {
      $message[] = "You cannot deactivate an Admin account!";
   }
}

// ---------- Activate User ----------
if (isset($_GET['activate'])) {
   $act_id = $_GET['activate'];

   $check = $conn->prepare("SELECT User_Type FROM user WHERE Id = ?");
   $check->execute([$act_id]);
   $row = $check->fetch(PDO::FETCH_ASSOC);

   if ($row && strtolower($row['User_Type']) !== 'admin') {
      $update = $conn->prepare("UPDATE user SET Status = 'Active' WHERE Id = ?");
      $update->execute([$act_id]);
      $message[] = "Account activated successfully!";
   } else {
      $message[] = "Admin is always active!";
   }
}

// ---------- Load Users ----------
$select_users = $conn->prepare("SELECT * FROM user ORDER BY Id ASC");
$select_users->execute();
$users = $select_users->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Manage Users</title>
   <link rel="stylesheet" href="CSS/admin.css">
</head>
<body>

<?php include 'admin_header.php'; ?>

<div class="admin-users">
   <h2 class="page-title">All Users</h2>

   <!-- Messages -->
   <?php if (!empty($message) && is_array($message)): ?>
      <?php foreach ($message as $msg): ?>
         <div class="msg"><?= htmlspecialchars($msg); ?></div>
      <?php endforeach; ?>
   <?php endif; ?>

   <table class="user-table">
      <thead>
         <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>User Type</th>
            <th>Status</th>
            <th>Actions</th>
         </tr>
      </thead>
      <tbody>
      <?php if (!empty($users)): ?>
         <?php foreach ($users as $user): ?>
         <tr>
            <td><?= htmlspecialchars($user['Id']); ?></td>
            <td><?= htmlspecialchars($user['Name']); ?></td>
            <td><?= htmlspecialchars($user['Email']); ?></td>
            <td><?= htmlspecialchars($user['User_Type']); ?></td>
            <td>
               <span class="badge <?= strtolower($user['Status']) === 'active' ? 'badge-active' : 'badge-inactive'; ?>">
                  <?= htmlspecialchars($user['Status']); ?>
               </span>
            </td>
            <td class="actions">
               <?php if (strtolower($user['User_Type']) !== 'admin'): ?>
                  <a href="admin_user.php?delete=<?= urlencode($user['Id']); ?>"
                     class="btn btn-delete"
                     onclick="return confirm('Are you sure you want to delete this user?')">
                     Delete
                  </a>

                  <?php if (strtolower($user['Status']) === 'active'): ?>
                     <a href="admin_user.php?deactivate=<?= urlencode($user['Id']); ?>"
                        class="btn btn-deactivate"
                        onclick="return confirm('Deactivate this user?')">
                        Deactivate
                     </a>
                  <?php else: ?>
                     <a href="admin_user.php?activate=<?= urlencode($user['Id']); ?>"
                        class="btn btn-activate"
                        onclick="return confirm('Activate this user?')">
                        Activate
                     </a>
                  <?php endif; ?>
               <?php else: ?>
                  <b>Admin (Protected)</b>
               <?php endif; ?>
            </td>
         </tr>
         <?php endforeach; ?>
      <?php else: ?>
         <tr><td colspan="6">No users found.</td></tr>
      <?php endif; ?>
      </tbody>
   </table>
</div>

</body>
</html>
