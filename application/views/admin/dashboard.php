<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Events Management</h2>
    <a href="<?php echo query_url('admin/create_event'); ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Create New Event
    </a>
</div>

<div class="row">
    <?php if (empty($events)): ?>
        <div class="col-12">
            <div class="alert alert-info">No events found. Create your first event!</div>
        </div>
    <?php else: ?>
        <?php foreach ($events as $event): ?>
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><?php echo htmlspecialchars($event->name); ?></h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text"><?php echo htmlspecialchars($event->description); ?></p>
                        <p><strong>Start Date:</strong> <?php echo date('M d, Y', strtotime($event->start_date)); ?></p>
                        <p><strong>End Date:</strong> <?php echo date('M d, Y', strtotime($event->end_date)); ?></p>
                        <div class="mt-3">
                            <a href="<?php echo query_url('admin/edit_event') . '&id=' . $event->id; ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="<?php echo query_url('admin/delete_event') . '&id=' . $event->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

