
<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Staffs</h2>
        <p class="text-muted mb-0">Manage and track all your staffs</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <!-- Form Header -->
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?php echo isset($astaff) ? 'Edit Staff' : 'Staff Form'; ?>
                </h5>
                <small class="text-muted">Fill in the details of a staff member</small>
            </div>

            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>staffcontroller/<?= isset($astaff) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>

            <!-- Original Staff ID -->
            <?php if (isset($astaff)): ?>
                <input type="hidden" name="original_staff_num"
                    value="<?= htmlspecialchars($astaff['fld_staff_num'], ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>

            <div class="row g-3">

                <!-- Staff ID -->
                <div class="col-md-3">
                    <label for="staff_num" class="form-label">
                        Staff ID <span class="text-danger">*</span>
                    </label>
                    <input name="staff_num" id="staff_num" type="text"
                        class="form-control" placeholder="Enter Staff ID"
                        value="<?= htmlspecialchars($astaff['fld_staff_num'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Staff ID.
                    </div>
                </div>

                <!-- Staff Name -->
                <div class="col-md-3">
                    <label for="staff_name" class="form-label">
                        Name <span class="text-danger">*</span>
                    </label>
                    <input name="staff_name" id="staff_name" type="text"
                        class="form-control" placeholder="Enter Staff Name"
                        value="<?= htmlspecialchars($astaff['fld_staff_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Staff Name.
                    </div>
                </div>

                <!-- Phone -->
                <div class="col-md-3">
                    <label for="staff_phone" class="form-label">
                        Phone <span class="text-danger">*</span>
                    </label>
                    <input name="staff_phone" id="staff_phone" type="text"
                        class="form-control" placeholder="Enter Phone Number"
                        value="<?= htmlspecialchars($astaff['fld_staff_phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Phone Number.
                    </div>
                </div>

                <!-- Email -->
                <div class="col-md-3">
                    <label for="staff_email" class="form-label">
                        Email Address <span class="text-danger">*</span>
                    </label>
                    <input name="staff_email" id="staff_email" type="email"
                        class="form-control" placeholder="Enter Email Address"
                        value="<?= htmlspecialchars($astaff['fld_staff_email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Email Address.
                    </div>
                </div>
                <!-- Password -->
                <div class="col-md-3">
                    <label for="staff_password" class="form-label">
                        Password
                        <?php if (!isset($astaff)): ?>
                            <span class="text-danger">*</span>
                        <?php endif; ?>
                    </label>

                    <input name="staff_password" id="staff_password"
                        type="password"
                        class="form-control"
                        placeholder="<?= isset($astaff) ? 'Leave blank to keep current password' : 'Enter Password' ?>"
                        <?= !isset($astaff) ? 'required' : '' ?>>

                    <div class="invalid-feedback">
                        Please enter a password.
                    </div>
                </div>

                <!-- Staff Role -->
                <div class="col-md-3">
                    <label for="staff_role" class="form-label">
                        Staff Role <span class="text-danger">*</span>
                    </label>

                    <select name="staff_role" id="staff_role"
                        class="form-select" required>

                        <option value="">Select Role</option>

                        <option value="Admin"
                            <?= (isset($astaff) && $astaff['fld_staff_role'] == 'Admin') ? 'selected' : '' ?>>
                            Admin
                        </option>

                        <option value="Normal Staff"
                            <?= (isset($astaff) && $astaff['fld_staff_role'] == 'Normal Staff') ? 'selected' : '' ?>>
                            Normal Staff
                        </option>

                    </select>

                    <div class="invalid-feedback">
                        Please select a staff role.
                    </div>
                </div>

            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit"
                    name="<?= isset($astaff) ? 'update' : 'create' ?>"
                    class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= isset($astaff) ? 'Update' : 'Create' ?>
                </button>

                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Staff List -->
<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Staff List
                </h5>
                <small class="text-muted">View and manage all staff members</small>
            </div>

            <div class="col-auto">
                <span class="badge bg-success">
                    Total: <?= count($staffs) ?> items
                </span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>Staff ID</th>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Email Address</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($staffs)): ?>
                        <?php foreach ($staffs as $staff): ?>
                            <tr>
                                <td><?= htmlspecialchars($staff['fld_staff_num']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_name'] ?? '') ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_phone'] ?? '') ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_email'] ?? '') ?></td>
                                <td>
                                    <?php if ($staff['fld_staff_role'] == 'Admin'): ?>
                                        <span class="badge bg-primary">Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Normal Staff</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <!-- Edit -->
                                    <a href="<?= BASE_URL ?>staffcontroller/edit/<?= htmlspecialchars($staff['fld_staff_num'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <!-- Delete -->
                                    <a href="<?= BASE_URL ?>staffcontroller/delete/<?= htmlspecialchars($staff['fld_staff_num'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure to delete this staff member?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                No staff members found
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('productToast');
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000
        });
        toast.show();
    }
});
</script>

<!-- Product Toast Notification -->
<?php if (!empty($flash)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="productToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
