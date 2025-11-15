<?php
$title = "View Records";
require_once './includes/header.php';
require_once './db/conn.php';

// Fetch all
$sql = "SELECT * FROM client_info WHERE 1";
$result = mysqli_query($conn, $sql);
?>

<h1 class="h3 mb-3">All Clients</h1>

<?php if ($result && mysqli_num_rows($result) > 0): ?>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Email</th>
          <th>Address</th>
          <th>City</th>
          <th>Province</th>
          <th>Postal Code</th>
          <th style="width:120px;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= htmlspecialchars($row['client_id']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= htmlspecialchars($row['city']) ?></td>
            <td><?= htmlspecialchars($row['province']) ?></td>
            <td><?= htmlspecialchars($row['postalcode']) ?></td>
            <td>
              <form action="delete.php" method="post" onsubmit="return confirm('Delete ID <?= (int)$row['client_id'] ?>?')" style="display:inline;">
                <input type="hidden" name="client_id" value="<?= (int)$row['client_id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
<?php elseif ($result): ?>
  <div class="alert alert-info">No records found.</div>
<?php else: ?>
  <div class="alert alert-danger">Error executing query: <?= htmlspecialchars(mysqli_error($conn)) ?></div>
<?php endif; ?>

<div class="mt-4 d-flex gap-2">
  <a class="btn btn-outline-primary" href="index.php">Create New</a>
</div>

<?php require_once './includes/footer.php'; ?>
