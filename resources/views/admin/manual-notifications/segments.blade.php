<div class="modal fade" id="customSegmentModal" tabindex="-1" aria-labelledby="customSegmentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content shadow">
            <div class="modal-header bg-success">
                <h3 class="modal-title text-white" id="customSegmentModalLabel">Custom Segment</h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <form id="customSegmentForm" onsubmit="return false;">
                @csrf

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="custom_segment_name" class="form-label fw-semibold">
                            Segment Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="custom_segment_name" name="custom_segment_name"
                            placeholder="Enter segment name" maxlength="100" required>
                        <div class="invalid-feedback d-none" id="segment_name_error">
                            Segment name is required.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="custom_segment_users" class="form-label fw-semibold">
                            Select Users <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="custom_segment_users" name="custom_segment_users[]" multiple
                            required></select>
                        <div class="invalid-feedback d-none" id="segment_users_error">
                            Please select at least one user.
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" id="saveCustomSegmentBtn">
                        <i class="bi bi-check-circle me-1"></i> Save Segment
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

