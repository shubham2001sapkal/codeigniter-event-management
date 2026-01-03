<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
<?php endif; ?>

<h2>Register for: <?php echo htmlspecialchars($event->name); ?></h2>

<?php if ($quota_full): ?>
    <div class="alert alert-warning">
        <strong>Quota Full!</strong> This event has reached its maximum capacity for your role. 
        You can still register to be added to the waitlist.
    </div>
<?php elseif ($quota): ?>
    <div class="alert alert-info">
        <strong>Available Slots:</strong> <?php echo $available_slots; ?> out of <?php echo $quota->max_participants; ?> for <?php echo ucfirst($user_role); ?> role
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <p><strong>Description:</strong> <?php echo htmlspecialchars($event->description); ?></p>
        <p><strong>Start Date:</strong> <?php echo date('M d, Y', strtotime($event->start_date)); ?></p>
        <p><strong>End Date:</strong> <?php echo date('M d, Y', strtotime($event->end_date)); ?></p>
    </div>
</div>

<?php echo form_open('index.php?c=user&m=register&id=' . $event->id, array('id' => 'registrationForm')); ?>
    <div class="card mt-3">
        <div class="card-header">Registration Form</div>
        <div class="card-body">
            <?php if (empty($form_nodes)): ?>
                <p class="text-muted">No additional fields required for this event.</p>
            <?php else: ?>
                <?php foreach ($form_nodes as $node): ?>
                    <div class="mb-3">
                        <label for="<?php echo $node->field_name; ?>" class="form-label">
                            <?php echo htmlspecialchars($node->label); ?>
                            <?php if ($node->required): ?>
                                <span class="text-danger">*</span>
                            <?php endif; ?>
                        </label>
                        
                        <?php if ($node->field_type == 'text'): ?>
                            <input type="text" 
                                   class="form-control" 
                                   id="<?php echo $node->field_name; ?>" 
                                   name="form_data[<?php echo $node->field_name; ?>]" 
                                   <?php echo $node->required ? 'required' : ''; ?>>
                        
                        <?php elseif ($node->field_type == 'email'): ?>
                            <input type="email" 
                                   class="form-control" 
                                   id="<?php echo $node->field_name; ?>" 
                                   name="form_data[<?php echo $node->field_name; ?>]" 
                                   <?php echo $node->required ? 'required' : ''; ?>>
                        
                        <?php elseif ($node->field_type == 'number'): ?>
                            <input type="number" 
                                   class="form-control" 
                                   id="<?php echo $node->field_name; ?>" 
                                   name="form_data[<?php echo $node->field_name; ?>]" 
                                   <?php echo $node->required ? 'required' : ''; ?>>
                        
                        <?php elseif ($node->field_type == 'dropdown'): ?>
                            <select class="form-select" 
                                    id="<?php echo $node->field_name; ?>" 
                                    name="form_data[<?php echo $node->field_name; ?>]" 
                                    <?php echo $node->required ? 'required' : ''; ?>>
                                <option value="">Select...</option>
                                <?php 
                                $options = explode(',', $node->field_options);
                                foreach ($options as $option): 
                                    $option = trim($option);
                                ?>
                                    <option value="<?php echo htmlspecialchars($option); ?>">
                                        <?php echo htmlspecialchars($option); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Submit Registration
                </button>
                <a href="<?php echo query_url('user/dashboard'); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </div>
<?php echo form_close(); ?>

<script>
$(document).ready(function() {
    $('#registrationForm').on('submit', function(e) {
        // Client-side validation
        let valid = true;
        $('input[required], select[required]').each(function() {
            if (!$(this).val()) {
                valid = false;
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (!valid) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });
});
</script>

