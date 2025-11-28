{{-- Attend Event Modal (Step 1) --}}
<div class="modal fade" id="attendEventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content event-modal-content">
            <div class="modal-header border-0">
                <h3 class="modal-title gold-text w-100 text-center mb-0">Attend Event</h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-4">
                    You're all set! Tap 'Confirm Sign-Up' to apply, or choose 'Add Guest' if you'd like to bring someone along.
                </p>
                <button type="button"
                        onclick="confirmSignUp()"
                        id="confirmSignUpBtn"
                        class="w-100 cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 mb-3">
                    <span class="btn-text">Confirm Sign-Up</span>
                    <span class="btn-spinner d-none">
                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                        Processing...
                    </span>
                </button>
                <button type="button"
                        onclick="showAddGuestModal()"
                        id="addGuestBtn"
                        class="w-100 cs_btn cs_style_1 cs_white_bg cs_primary_color cs_medium cs_primary_font cs_radius_10">
                    <span>Add Guest</span>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Add Guest Modal (Step 2) --}}
<div class="modal fade" id="addGuestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content event-modal-content">
            <div class="modal-header border-0">
                <h3 class="modal-title gold-text w-100 text-center mb-0">Add Guest</h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-center mb-4">
                    We love your enthusiasm! But heads up—bringing extra guests might affect your invite due to limited spots. We'll do our best to fit everyone in!
                </p>

                <form id="guestForm">
                    <div id="guestList">
                        <div class="guest-item mb-3" data-guest-index="0">
                            <label class="form-label">Name</label>
                            <input type="text"
                                   class="cs_form_field cs_radius_10 mb-3"
                                   name="guests[0][name]"
                                   placeholder="Guest name"
                                   required>

                            <label class="form-label">Instagram Handle</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text">@</span>
                                <input type="text"
                                       class="cs_form_field"
                                       style="border-radius: 0 10px 10px 0;"
                                       name="guests[0][instagram_handler]"
                                       placeholder="username"
                                       required>
                            </div>
                        </div>
                    </div>

                    <button type="button"
                            onclick="addAnotherGuest()"
                            class="btn btn-link gold-text text-decoration-none p-0 mb-3"
                            id="addAnotherGuestBtn">
                        <i class="fa-solid fa-plus-circle me-2"></i>Add Guest
                    </button>

                    <button type="button"
                            onclick="signUpWithGuests()"
                            id="signUpWithGuestsBtn"
                            class="w-100 cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 mb-2">
                        <span class="btn-text">Sign Us Up</span>
                        <span class="btn-spinner d-none">
                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            Processing...
                        </span>
                    </button>

                    <button type="button"
                            onclick="goBackToAttendModal()"
                            class="w-100 cs_btn cs_style_1 cs_white_bg cs_primary_color cs_medium cs_primary_font cs_radius_10">
                        <span>Back</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Success/Apply Modal --}}
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content event-modal-content">
            <div class="modal-header border-0">
                <h3 class="modal-title gold-text w-100 text-center mb-0">
                    <span id="successTitle">Apply</span>
                </h3>
            </div>
            <div class="modal-body text-center">
                <div id="successIcon" class="mb-3">
                    <i class="fa-solid fa-circle-check text-success" style="font-size: 64px;"></i>
                </div>
                <p class="mb-4" id="successMessage">
                    Your application is pending. You will be notified if you are approved. You will find the QR code in your invite tab if you are approved.
                </p>
                <button type="button"
                        onclick="closeSuccessModal()"
                        class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10">
                    <span>Ok</span>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Unregister Confirmation Modal --}}
<div class="modal fade" id="unregisterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content event-modal-content">
            <div class="modal-header border-0">
                <h3 class="modal-title gold-text w-100 text-center mb-0">Un Register</h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fa-solid fa-triangle-exclamation text-warning mb-3" style="font-size: 64px;"></i>
                <p class="mb-4">
                    Do you really want to unregister from this event?
                </p>
                <button type="button"
                        onclick="confirmUnregister()"
                        id="unregisterBtn"
                        class="w-100 cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 mb-2">
                    <span class="btn-text">Un Register</span>
                    <span class="btn-spinner d-none">
                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                        Processing...
                    </span>
                </button>
                <button type="button"
                        data-bs-dismiss="modal"
                        class="w-100 cs_btn cs_style_1 cs_white_bg cs_primary_color cs_medium cs_primary_font cs_radius_10">
                    <span>Cancel</span>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Toast Notification --}}
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <div id="eventToast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="fa-solid fa-circle-info me-2 toast-icon"></i>
            <strong class="me-auto toast-title">Notification</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            <span id="toastMessage"></span>
        </div>
    </div>
</div>

{{-- Styles --}}
<style>
    /* Modal Styles */
    .event-modal-content {
        background: linear-gradient(135deg, #1a1a1a 0%, #0f0f0f 100%);
        border: 1px solid #D4AF37;
        border-radius: 20px;
        color: #e0e0e0;
    }

    .event-modal-content .modal-header {
        padding: 25px 25px 15px;
    }

    .event-modal-content .modal-body {
        padding: 15px 25px 25px;
    }

    .event-modal-content .btn-close-white {
        filter: brightness(0) saturate(100%) invert(75%) sepia(71%) saturate(459%) hue-rotate(358deg) brightness(92%) contrast(90%);
    }

    .guest-item {
        padding: 15px;
        background: rgba(212, 175, 55, 0.05);
        border-radius: 10px;
        border-left: 3px solid #D4AF37;
        position: relative;
    }

    .guest-item .remove-guest {
        position: absolute;
        top: 10px;
        right: 10px;
        color: #dc3545;
        cursor: pointer;
        font-size: 20px;
        z-index: 10;
    }

    .guest-item .remove-guest:hover {
        color: #ff0000;
    }

    .input-group-text {
        background: rgba(212, 175, 55, 0.1);
        border: 1px solid rgba(212, 175, 55, 0.3);
        color: #D4AF37;
    }

    .form-label {
        color: #D4AF37;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .gold-text {
        color: #D4AF37 !important;
    }

    /* Button Loading States */
    .btn-spinner {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    /* Toast Styles */
    .toast {
        background: linear-gradient(135deg, #1a1a1a 0%, #0f0f0f 100%);
        border: 1px solid #D4AF37;
        color: #e0e0e0;
    }

    .toast-header {
        background: rgba(212, 175, 55, 0.1);
        border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        color: #e0e0e0;
    }

    .toast.toast-success .toast-icon {
        color: #28a745;
    }

    .toast.toast-error .toast-icon {
        color: #dc3545;
    }

    .toast.toast-info .toast-icon {
        color: #17a2b8;
    }

    .toast.toast-warning .toast-icon {
        color: #ffc107;
    }
</style>

{{-- JavaScript --}}
<script>
    let currentEventId = null;
    let guestCount = 1;
    let isSubmitting = false;

    // Show loading state on button
    function setButtonLoading(buttonId, loading) {
        const btn = document.getElementById(buttonId);
        if (!btn) return;

        const textSpan = btn.querySelector('.btn-text');
        const spinnerSpan = btn.querySelector('.btn-spinner');

        if (loading) {
            btn.disabled = true;
            if (textSpan) textSpan.classList.add('d-none');
            if (spinnerSpan) spinnerSpan.classList.remove('d-none');
        } else {
            btn.disabled = false;
            if (textSpan) textSpan.classList.remove('d-none');
            if (spinnerSpan) spinnerSpan.classList.add('d-none');
        }
    }

    // Show toast notification
    function showToast(message, type = 'info') {
        const toastEl = document.getElementById('eventToast');
        const toast = new bootstrap.Toast(toastEl);

        // Remove previous type classes
        toastEl.classList.remove('toast-success', 'toast-error', 'toast-info', 'toast-warning');

        // Add new type class
        toastEl.classList.add(`toast-${type}`);

        // Set message
        document.getElementById('toastMessage').textContent = message;

        // Update icon
        const icon = toastEl.querySelector('.toast-icon');
        icon.className = 'fa-solid me-2 toast-icon ';

        switch(type) {
            case 'success':
                icon.classList.add('fa-circle-check');
                document.querySelector('.toast-title').textContent = 'Success';
                break;
            case 'error':
                icon.classList.add('fa-circle-exclamation');
                document.querySelector('.toast-title').textContent = 'Error';
                break;
            case 'warning':
                icon.classList.add('fa-triangle-exclamation');
                document.querySelector('.toast-title').textContent = 'Warning';
                break;
            default:
                icon.classList.add('fa-circle-info');
                document.querySelector('.toast-title').textContent = 'Info';
        }

        toast.show();
    }

    // Show Attend Event Modal
    function showAttendEventModal(eventId) {
        currentEventId = eventId;
        const modal = new bootstrap.Modal(document.getElementById('attendEventModal'));
        modal.show();
    }

    // Show Add Guest Modal
    function showAddGuestModal() {
        bootstrap.Modal.getInstance(document.getElementById('attendEventModal')).hide();
        setTimeout(() => {
            const modal = new bootstrap.Modal(document.getElementById('addGuestModal'));
            modal.show();
        }, 300);
    }

    // Go back to Attend Modal
    function goBackToAttendModal() {
        bootstrap.Modal.getInstance(document.getElementById('addGuestModal')).hide();
        setTimeout(() => {
            const modal = new bootstrap.Modal(document.getElementById('attendEventModal'));
            modal.show();
        }, 300);
    }

    // Confirm Sign-Up (No Guests)
    function confirmSignUp() {
        if (isSubmitting || !currentEventId) return;

        isSubmitting = true;
        setButtonLoading('confirmSignUpBtn', true);
        const baseUrl = document.querySelector('meta[name="app-url"]').content;
        fetch(`${baseUrl}/events/${currentEventId}/apply`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            isSubmitting = false;
            setButtonLoading('confirmSignUpBtn', false);

            // Close attend modal
            const attendModal = bootstrap.Modal.getInstance(document.getElementById('attendEventModal'));
            if (attendModal) attendModal.hide();

            if (data.success) {
                showSuccess('Apply', data.message);
            } else {
                // Show error in toast
                showToast(data.message || 'Failed to apply. Please try again.', 'error');
            }
        })
        .catch(error => {
            isSubmitting = false;
            setButtonLoading('confirmSignUpBtn', false);
            console.error('Error:', error);
            showToast('An error occurred. Please try again.', 'error');
        });
    }

    // Add Another Guest
    function addAnotherGuest() {
        if (guestCount >= 5) {
            showToast('Maximum 5 guests allowed.', 'warning');
            return;
        }

        const guestList = document.getElementById('guestList');
        const guestItem = document.createElement('div');
        guestItem.className = 'guest-item mb-3';
        guestItem.setAttribute('data-guest-index', guestCount);
        guestItem.innerHTML = `
            <span class="remove-guest" onclick="removeGuest(this)">
                <i class="fa-solid fa-times-circle"></i>
            </span>
            <label class="form-label">Name</label>
            <input type="text"
                   class="cs_form_field cs_radius_10 mb-3"
                   name="guests[${guestCount}][name]"
                   placeholder="Guest name"
                   required>

            <label class="form-label">Instagram Handle</label>
            <div class="input-group mb-2">
                <span class="input-group-text">@</span>
                <input type="text"
                       class="cs_form_field"
                       style="border-radius: 0 10px 10px 0;"
                       name="guests[${guestCount}][instagram_handler]"
                       placeholder="username"
                       required>
            </div>
        `;
        guestList.appendChild(guestItem);
        guestCount++;

        // Hide add button if max guests reached
        if (guestCount >= 5) {
            document.getElementById('addAnotherGuestBtn').style.display = 'none';
        }
    }

    // Remove Guest
    function removeGuest(element) {
        const guestItem = element.closest('.guest-item');
        const index = parseInt(guestItem.getAttribute('data-guest-index'));

        if (index === 0) {
            showToast('You must have at least one guest.', 'warning');
            return;
        }

        guestItem.remove();
        guestCount--;

        // Show add button if below max
        if (guestCount < 5) {
            document.getElementById('addAnotherGuestBtn').style.display = 'block';
        }
    }

    // Sign Up With Guests
    function signUpWithGuests() {
        if (isSubmitting || !currentEventId) return;

        const form = document.getElementById('guestForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        isSubmitting = true;
        setButtonLoading('signUpWithGuestsBtn', true);

        const formData = new FormData(form);
        const guests = [];

        // Collect all guest data
        const guestItems = document.querySelectorAll('.guest-item');
        guestItems.forEach((item, index) => {
            const nameInput = item.querySelector(`input[name="guests[${item.getAttribute('data-guest-index')}][name]"]`);
            const instagramInput = item.querySelector(`input[name="guests[${item.getAttribute('data-guest-index')}][instagram_handler]"]`);

            if (nameInput && instagramInput && nameInput.value && instagramInput.value) {
                guests.push({
                    name: nameInput.value.trim(),
                    instagram_handler: instagramInput.value.replace('@', '').trim()
                });
            }
        });

        if (guests.length === 0) {
            isSubmitting = false;
            setButtonLoading('signUpWithGuestsBtn', false);
            showToast('Please add at least one guest.', 'warning');
            return;
        }
        const baseUrl = document.querySelector('meta[name="app-url"]').content;
        fetch(`${baseUrl}/events/${currentEventId}/apply-with-guests`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ guests: guests })
        })
        .then(response => response.json())
        .then(data => {
            isSubmitting = false;
            setButtonLoading('signUpWithGuestsBtn', false);

            // Close add guest modal
            const guestModal = bootstrap.Modal.getInstance(document.getElementById('addGuestModal'));
            if (guestModal) guestModal.hide();

            if (data.success) {
                showSuccess('Congratulations', data.message);
                resetGuestForm();
            } else {
                showToast(data.message || 'Failed to apply. Please try again.', 'error');
            }
        })
        .catch(error => {
            isSubmitting = false;
            setButtonLoading('signUpWithGuestsBtn', false);
            console.error('Error:', error);
            showToast('An error occurred. Please try again.', 'error');
        });
    }

    // Reset Guest Form
    function resetGuestForm() {
        const guestList = document.getElementById('guestList');
        guestList.innerHTML = `
            <div class="guest-item mb-3" data-guest-index="0">
                <label class="form-label">Name</label>
                <input type="text"
                       class="cs_form_field cs_radius_10 mb-3"
                       name="guests[0][name]"
                       placeholder="Guest name"
                       required>

                <label class="form-label">Instagram Handle</label>
                <div class="input-group mb-2">
                    <span class="input-group-text">@</span>
                    <input type="text"
                           class="cs_form_field"
                           style="border-radius: 0 10px 10px 0;"
                           name="guests[0][instagram_handler]"
                           placeholder="username"
                           required>
                </div>
            </div>
        `;
        guestCount = 1;
        document.getElementById('addAnotherGuestBtn').style.display = 'block';
    }

    // Show Success Modal
    function showSuccess(title, message) {
        document.getElementById('successTitle').textContent = title;
        document.getElementById('successMessage').textContent = message;

        const modal = new bootstrap.Modal(document.getElementById('successModal'));
        modal.show();
    }

    // Close Success Modal and Reload
    function closeSuccessModal() {
        const modal = bootstrap.Modal.getInstance(document.getElementById('successModal'));
        if (modal) modal.hide();

        setTimeout(() => {
            window.location.reload();
        }, 300);
    }

    // Show Unregister Modal
    function showUnregisterModal(eventId) {
        currentEventId = eventId;
        const modal = new bootstrap.Modal(document.getElementById('unregisterModal'));
        modal.show();
    }

    // Confirm Unregister
    function confirmUnregister() {
        if (isSubmitting || !currentEventId) return;

        isSubmitting = true;
        setButtonLoading('unregisterBtn', true);
        const baseUrl = document.querySelector('meta[name="app-url"]').content;
        fetch(`${baseUrl}/events/${currentEventId}/unregister`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            isSubmitting = false;
            setButtonLoading('unregisterBtn', false);

            const unregisterModal = bootstrap.Modal.getInstance(document.getElementById('unregisterModal'));
            if (unregisterModal) unregisterModal.hide();

            if (data.success) {
                showSuccess('Success', data.message);
            } else {
                showToast(data.message || 'Failed to unregister. Please try again.', 'error');
            }
        })
        .catch(error => {
            isSubmitting = false;
            setButtonLoading('unregisterBtn', false);
            console.error('Error:', error);
            showToast('An error occurred. Please try again.', 'error');
        });
    }
</script>
