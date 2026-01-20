document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('hubtel-donation-form');

    if (!form) {
        return;
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const button = form.querySelector('button[type="submit"]');
        const messages = form.querySelector('.form-messages');

        // Disable button and show loading
        button.disabled = true;
        button.textContent = 'Processing...';
        messages.style.display = 'none';
        messages.classList.remove('error', 'success');

        // Get form data
        const formData = new FormData();
        formData.append('action', 'hubtel_process_donation');
        formData.append('nonce', hubtelDonations.nonce);
        formData.append('donor_name', document.getElementById('donor_name').value);
        formData.append('donor_email', document.getElementById('donor_email').value);
        formData.append('amount', document.getElementById('amount').value);

        // Send AJAX request
        fetch(hubtelDonations.ajaxUrl, {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to Hubtel checkout
                    window.location.href = data.data.checkout_url;
                } else {
                    // Show error message
                    messages.classList.add('error');
                    messages.textContent = data.data.message;
                    messages.style.display = 'block';
                    button.disabled = false;
                    button.textContent = 'Donate Now';
                }
            })
            .catch(error => {
                messages.classList.add('error');
                messages.textContent = 'An error occurred. Please try again.';
                messages.style.display = 'block';
                button.disabled = false;
                button.textContent = 'Donate Now';
            });
    });
});