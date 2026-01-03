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

<h2>Upcoming Events</h2>

<div class="row mb-4">
    <?php if (empty($events)): ?>
        <div class="col-12">
            <div class="alert alert-info">No upcoming events available.</div>
        </div>
    <?php else: ?>
        <?php foreach ($events as $event): ?>
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><?php echo htmlspecialchars($event->name); ?></h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text"><?php echo htmlspecialchars($event->description); ?></p>
                        <p><strong>Start Date:</strong> <?php echo date('M d, Y', strtotime($event->start_date)); ?></p>
                        <p><strong>End Date:</strong> <?php echo date('M d, Y', strtotime($event->end_date)); ?></p>
                        <a href="<?php echo query_url('user/register', ['id' => $event->id]); ?>" class="btn btn-primary">
                            <i class="bi bi-calendar-check"></i> Register
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<h2>My Registrations</h2>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Event Name</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Status</th>
                <th>Registered At</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($my_registrations)): ?>
                <tr>
                    <td colspan="5" class="text-center">No registrations yet.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($my_registrations as $reg): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reg->event_name); ?></td>
                        <td><?php echo date('M d, Y', strtotime($reg->start_date)); ?></td>
                        <td><?php echo date('M d, Y', strtotime($reg->end_date)); ?></td>
                        <td>
                            <?php
                            $badge_class = 'bg-secondary';
                            if ($reg->status == 'approved') $badge_class = 'bg-success';
                            elseif ($reg->status == 'rejected') $badge_class = 'bg-danger';
                            elseif ($reg->status == 'waitlisted') $badge_class = 'bg-warning';
                            ?>
                            <span class="badge <?php echo $badge_class; ?>"><?php echo ucfirst($reg->status); ?></span>
                        </td>
                        <td><?php echo date('M d, Y H:i', strtotime($reg->registered_at)); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

