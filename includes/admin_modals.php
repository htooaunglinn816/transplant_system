<!-- Logout Confirmation Modal -->
<div class="modal-overlay" id="logout-modal">
    <div class="modal-dialog-custom">
        <i class="bi bi-box-arrow-left" style="font-size: 3.5rem; color: #ef4444;"></i>
        <h4 class="mt-3 mb-2 fw-bold">Log Out?</h4>
        <p class="text-muted mb-4">Are you sure you want to log out of the Transplant Management System?</p>
        <div class="d-flex gap-3 justify-content-center">
            <button class="btn btn-outline-secondary px-4" onclick="hideLogoutModal()">Cancel</button>
            <a href="logout.php" class="btn btn-danger-custom text-white px-4">
                <i class="bi bi-box-arrow-left me-2"></i>Log Out
            </a>
        </div>
    </div>
</div>

<!-- Delete Hospital Confirmation Modal -->
<div class="modal-overlay" id="delete-modal">
    <div class="modal-dialog-custom">
        <i class="bi bi-exclamation-triangle-fill" style="font-size: 3.5rem; color: #ef4444;"></i>
        <h4 class="mt-3 mb-2 fw-bold">Delete Hospital?</h4>
        <p class="text-muted mb-4" id="delete-message">Are you sure you want to delete this hospital account?</p>
        <div class="d-flex gap-3 justify-content-center">
            <button class="btn btn-outline-secondary px-4" onclick="hideDeleteModal()">Cancel</button>
            <button class="btn btn-danger-custom text-white px-4" id="confirm-delete-btn">
                <i class="bi bi-trash-fill me-2"></i>Delete
            </button>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 3000;">
    <div id="toast" class="toast align-items-center text-white border-0" role="alert" style="border-radius: 0.75rem; display: none;">
        <div class="d-flex">
            <div class="toast-body fw-semibold" id="toast-message"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" onclick="hideToast()"></button>
        </div>
    </div>
</div>