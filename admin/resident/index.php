<?php
include '../../config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}
// Fetch all SMEs
$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>
<?php
$pageTitle = 'Residents';
include '../layout/header.php';
?>
<div class="content">
<div class="container mt-5">
    <h2 class="text-black text-center mb-4">Manage Residents</h2>
    <table class="table table-bordered">
        <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
            <!--            <th>Actions</th>-->
        </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td>
                    <select class="form-control status-dropdown " data-id="<?= $row['id'] ?>">
                        <option value="1" <?= $row['is_active'] ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= !$row['is_active'] ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </td>
                <!--                <td>-->
                <!--                    <a href="view.php?sme_id=-->
                <?php //= $row['id'] ?><!--" class="btn btn-primary btn-sm">View</a>-->
                <!--                </td>-->
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</div>
<script>
    document.querySelectorAll('.status-dropdown').forEach(dropdown => {
        dropdown.addEventListener('change', function () {
            let user_id = this.getAttribute('data-id');
            let newStatus = this.value;

            fetch('update_status.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'user_id=' + user_id + '&status=' + newStatus
            })
                .then(response => response.text())
                .then(data => console.log(data))
                .catch(error => console.error('Error:', error));
        });
    });
</script>
<?php include '../layout/footer.php' ?>

