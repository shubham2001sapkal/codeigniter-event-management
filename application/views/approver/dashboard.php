<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?php echo $this->session->flashdata('error'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<h2>Pending Approvals</h2>

<div class="mb-3">
    <label for="eventFilter" class="form-label">Filter by Event:</label>
    <select class="form-select" id="eventFilter" onchange="filterByEvent()" style="max-width: 300px;">
        <option value="">All Events</option>
        <?php foreach ($events as $event): ?>
            <option value="<?php echo $event->id; ?>"><?php echo htmlspecialchars($event->name); ?></option>
        <?php endforeach; ?>
    </select>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Event Name</th>
                <th>User Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Registered At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($registrations)): ?>
                <tr>
                    <td colspan="6" class="text-center">No pending approvals.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($registrations as $reg): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reg->event_name); ?></td>
                        <td><?php echo htmlspecialchars($reg->user_name); ?></td>
                        <td><?php echo htmlspecialchars($reg->user_email); ?></td>
                        <td><?php echo ucfirst($reg->user_role); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($reg->registered_at)); ?></td>
                        <td>
                            <a href="<?php echo query_url('approver/approve', ['id' => $reg->id]); ?>" class="btn btn-sm btn-primary">
                                <i class="bi bi-check-circle"></i> Review
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function filterByEvent() {
    const eventId = document.getElementById('eventFilter').value;
    if (eventId) {
        window.location.href = '<?php echo query_url('approver/view_registrations'); ?>' + '&event_id=' + eventId;
    } else {
        window.location.href = '<?php echo query_url('approver/dashboard'); ?>';
    }
}
</script>

