<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
<?php endif; ?>

<h2>Create New Event</h2>

<?php echo form_open('index.php?c=admin&m=create_event', array('id' => 'eventForm')); ?>
    <div class="card mb-3">
        <div class="card-header">Event Details</div>
        <div class="card-body">
            <div class="mb-3">
                <label for="name" class="form-label">Event Name *</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description *</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label for="start_date" class="form-label">Start Date *</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" required>
                </div>
                <div class="col-md-6">
                    <label for="end_date" class="form-label">End Date *</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" required>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Form Fields (Dynamic)</span>
            <button type="button" class="btn btn-sm btn-success" onclick="addFormNode()">
                <i class="bi bi-plus"></i> Add Field
            </button>
        </div>
        <div class="card-body">
            <div id="formNodes">
                <!-- Form nodes will be added here dynamically -->
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Quotas (Per Role)</span>
            <button type="button" class="btn btn-sm btn-success" onclick="addQuota()">
                <i class="bi bi-plus"></i> Add Quota
            </button>
        </div>
        <div class="card-body">
            <div id="quotas">
                <!-- Quotas will be added here dynamically -->
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Approval Bands</span>
            <button type="button" class="btn btn-sm btn-success" onclick="addApprovalBand()">
                <i class="bi bi-plus"></i> Add Band
            </button>
        </div>
        <div class="card-body">
            <div id="approvalBands">
                <!-- Approval bands will be added here dynamically -->
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Create Event</button>
    <a href="<?php echo query_url('admin/dashboard'); ?>" class="btn btn-secondary">Cancel</a>
<?php echo form_close(); ?>

<script>
let formNodeCount = 0;
let quotaCount = 0;
let bandCount = 0;

function addFormNode() {
    const html = `
        <div class="row mb-2 form-node-item" data-index="${formNodeCount}">
            <div class="col-md-3">
                <input type="text" class="form-control" name="form_nodes[${formNodeCount}][label]" placeholder="Label" required>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" name="form_nodes[${formNodeCount}][field_name]" placeholder="Field Name" required>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="form_nodes[${formNodeCount}][field_type]" required>
                    <option value="text">Text</option>
                    <option value="email">Email</option>
                    <option value="number">Number</option>
                    <option value="dropdown">Dropdown</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" name="form_nodes[${formNodeCount}][field_options]" placeholder="Options (for dropdown)">
            </div>
            <div class="col-md-1">
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="form_nodes[${formNodeCount}][required]" checked>
                    <label class="form-check-label">Required</label>
                </div>
            </div>
        </div>
    `;
    $('#formNodes').append(html);
    formNodeCount++;
}

function addQuota() {
    const html = `
        <div class="row mb-2 quota-item" data-index="${quotaCount}">
            <div class="col-md-4">
                <select class="form-select" name="quotas[${quotaCount}][role]" required>
                    <option value="">Select Role</option>
                    <option value="employee">Employee</option>
                    <option value="manager">Manager</option>
                    <option value="director">Director</option>
                    <option value="external">External</option>
                </select>
            </div>
            <div class="col-md-4">
                <input type="number" class="form-control" name="quotas[${quotaCount}][max_participants]" placeholder="Max Participants" required min="1">
            </div>
            <div class="col-md-4">
                <button type="button" class="btn btn-sm btn-danger" onclick="$(this).closest('.quota-item').remove()">Remove</button>
            </div>
        </div>
    `;
    $('#quotas').append(html);
    quotaCount++;
}

function addApprovalBand() {
    const html = `
        <div class="row mb-2 band-item" data-index="${bandCount}">
            <div class="col-md-4">
                <input type="number" class="form-control" name="approval_bands[${bandCount}][band_order]" placeholder="Order" value="${bandCount + 1}" required min="1">
            </div>
            <div class="col-md-4">
                <select class="form-select" name="approval_bands[${bandCount}][role]" required>
                    <option value="">Select Role</option>
                    <option value="manager">Manager</option>
                    <option value="director">Director</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="button" class="btn btn-sm btn-danger" onclick="$(this).closest('.band-item').remove()">Remove</button>
            </div>
        </div>
    `;
    $('#approvalBands').append(html);
    bandCount++;
}
</script>

