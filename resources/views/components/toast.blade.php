<!-- Toast Notification Container -->
<div id="toastContainer" class="toast-container-custom">
    @if(session('success'))
        <div class="toast-item" style="border-left-color: var(--color-success);">
            <div style="font-size: 1.25rem; margin-top: 2px;">
                <i class="fa-solid fa-circle-check text-success"></i>
            </div>
            <div style="flex: 1;">
                <div style="font-weight: 700; font-size: 0.95rem; color: var(--color-text-main); margin-bottom: 2px;">Success</div>
                <div style="font-size: 0.85rem; color: var(--color-text-muted);">{{ session('success') }}</div>
            </div>
            <button type="button" style="background:none; border:none; color: var(--color-text-muted); cursor: pointer;" onclick="this.closest('.toast-item').remove()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="toast-item" style="border-left-color: var(--color-danger);">
            <div style="font-size: 1.25rem; margin-top: 2px;">
                <i class="fa-solid fa-circle-xmark text-danger"></i>
            </div>
            <div style="flex: 1;">
                <div style="font-weight: 700; font-size: 0.95rem; color: var(--color-text-main); margin-bottom: 2px;">Notice</div>
                <div style="font-size: 0.85rem; color: var(--color-text-muted);">{{ session('error') }}</div>
            </div>
            <button type="button" style="background:none; border:none; color: var(--color-text-muted); cursor: pointer;" onclick="this.closest('.toast-item').remove()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif
</div>
