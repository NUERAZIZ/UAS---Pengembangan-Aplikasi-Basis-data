<?php
// Shared appointment modal component
$modalId = $modalId ?? 'appointmentModal';
$modalTitle = $modalTitle ?? 'New Appointment';
$formId = $formId ?? 'appointmentForm';
$showBranchSelect = $showBranchSelect ?? false;
$branches = $branches ?? [];
?>

<!-- Appointment Modal -->
<div id="<?php echo $modalId; ?>" class="modal-overlay hidden">
    <div class="modal-content" style="width: 600px;">
        <div class="modal-header">
            <h3 id="modalTitle" class="modal-title"><?php echo htmlspecialchars($modalTitle); ?></h3>
            <button type="button" class="modal-close" onclick="close<?php echo ucfirst(str_replace('Modal', '', $modalId)); ?>Modal()">&times;</button>
        </div>
        <div class="modal-body">
            <form id="<?php echo $formId; ?>">
                <input type="hidden" id="appointmentId" name="id">
                
                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label for="name" class="form-label">Name *</label>
                        <input type="text" id="name" name="name" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="no_telp" class="form-label">Phone Number *</label>
                        <input type="tel" id="no_telp" name="no_telp" class="form-input" required>
                    </div>
                </div>
                
                <?php if ($showBranchSelect && !empty($branches)): ?>
                <div class="form-group">
                    <label for="branch_id" class="form-label">Branch *</label>
                    <select id="branch_id" name="branch_id" class="form-select" required>
                        <option value="">Select Branch</option>
                        <?php foreach ($branches as $branch): ?>
                            <option value="<?php echo $branch['id']; ?>"><?php echo htmlspecialchars($branch['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-textarea" rows="3" placeholder="Optional description..."></textarea>
                </div>
                
                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label for="appointment_date" class="form-label">Date *</label>
                        <input type="date" id="appointment_date" name="appointment_date" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="start_time" class="form-label">Start Time *</label>
                        <input type="time" id="start_time" name="start_time" class="form-input" required>
                    </div>
                </div>
                
                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label for="end_time" class="form-label">End Time *</label>
                        <input type="time" id="end_time" name="end_time" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="pending">Pending</option>
                            <option value="done">Done</option>
                            <option value="failed">Failed</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="close<?php echo ucfirst(str_replace('Modal', '', $modalId)); ?>Modal()">Cancel</button>
            <button type="submit" form="<?php echo $formId; ?>" class="btn btn-primary">Save Appointment</button>
        </div>
    </div>
</div>