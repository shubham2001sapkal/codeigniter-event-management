<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
<?php endif; ?>

<h2>Review Registration</h2>

<div class="card mb-3">
    <div class="card-header">Registration Details</div>
    <div class="card-body">
        <p><strong>Event:</strong> <?php echo htmlspecialchars($registration->event_name); ?></p>
        <p><strong>User:</strong> <?php echo htmlspecialchars($registration->user_name); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($registration->user_email); ?></p>
        <p><strong>Role:</strong> <?php echo ucfirst($registration->user_role); ?></p>
        <p><strong>Status:</strong> 
            <span class="badge bg-warning"><?php echo ucfirst($registration->status); ?></span>
        </p>
        <p><strong>Registered At:</strong> <?php echo date('M d, Y H:i', strtotime($registration->registered_at)); ?></p>
        
        <?php if ($registration->form_data): ?>
            <h5 class="mt-3">Form Data:</h5>
            <?php 
            $form_data = json_decode($registration->form_data, true);
            if ($form_data): 
            ?>
                <ul>
                    <?php foreach ($form_data as $key => $value): ?>
                        <li><strong><?php echo htmlspecialchars($key); ?>:</strong> <?php echo htmlspecialchars($value); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php if ($current_band): ?>
    <div class="card mb-3">
        <div class="card-header">Approval History</div>
        <div class="card-body">
            <?php if (empty($approval_history)): ?>
                <p class="text-muted">No approvals yet.</p>
            <?php else: ?>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Band Order</th>
                            <th>Role</th>
                            <th>Approver</th>
                            <th>Decision</th>
                            <th>Remarks</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($approval_history as $approval): ?>
                            <tr>
                                <td><?php echo $approval->band_order; ?></td>
                                <td><?php echo ucfirst($approval->band_role); ?></td>
                                <td><?php echo htmlspecialchars($approval->approver_name); ?></td>
                                <td>
                                    <?php
                                    $badge_class = 'bg-secondary';
                                    if ($approval->decision == 'approved') $badge_class = 'bg-success';
                                    elseif ($approval->decision == 'rejected') $badge_class = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $badge_class; ?>"><?php echo ucfirst($approval->decision); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($approval->remarks); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($approval->approved_at)); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Your Decision</div>
        <div class="card-body">
            <?php echo form_open('index.php?c=approver&m=approve&id=' . $registration->id); ?>
                <div class="mb-3">
                    <label for="decision" class="form-label">Decision *</label>
                    <select class="form-select" id="decision" name="decision" required>
                        <option value="">Select...</option>
                        <option value="approved">Approve</option>
                        <option value="rejected">Reject</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="remarks" class="form-label">Remarks</label>
                    <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Optional remarks"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Decision</button>
                <a href="<?php echo query_url('approver/dashboard'); ?>" class="btn btn-secondary">Cancel</a>
            <?php echo form_close(); ?>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning">
        You cannot approve this registration at this time. It may require approval from another role first.
    </div>
    <a href="<?php echo query_url('approver/dashboard'); ?>" class="btn btn-secondary">Back</a>
<?php endif; ?>

