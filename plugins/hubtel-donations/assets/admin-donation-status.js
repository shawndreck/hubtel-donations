/**
 * Admin donation status check functionality
 */
(function($) {
    'use strict';

    $(document).ready(function() {
        const statusBtn = $('#hubtel-check-status-btn');
        const statusMessage = $('#hubtel-status-message');
        const technicalDetailsContainer = $('#hubtel-technical-details');
        const toggleTechnicalBtn = $('#hubtel-toggle-technical');
        const technicalContent = $('#hubtel-technical-content');
        const toggleText = $('#toggle-text');
        const requestDetails = $('#hubtel-request-details');
        const responseDetails = $('#hubtel-response-details');
        const statusDisplay = $('#donation-status-display');

        // Check status button click handler
        statusBtn.on('click', function() {
            const donationId = $(this).data('donation-id');
            
            // Disable button and show loading
            statusBtn.prop('disabled', true).html(
                '<span class="dashicons dashicons-update spin" style="margin-top: 3px;"></span> Checking...'
            );
            statusMessage.removeClass('success error').text('');
            
            // Make AJAX request
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'hubtel_check_transaction_status',
                    donation_id: donationId,
                    nonce: hubtelAdmin.nonce
                },
                success: function(response) {
                    if (response.success) {
                        const result = response.data;
                        
                        // Show success message
                        statusMessage.addClass('success').text(result.message);
                        
                        // Update status display if data is available
                        if (result.data && result.data.status) {
                            const status = result.data.status;
                            let statusColor = '#ffc107'; // pending
                            
                            if (status === 'Paid') {
                                statusColor = '#28a745';
                            } else if (status === 'Refunded') {
                                statusColor = '#6c757d';
                            }
                            
                            statusDisplay.css('color', statusColor).text(status);
                            
                            // Show detailed information
                            if (result.data) {
                                let detailsHtml = '<div style="margin-top: 15px; padding: 10px; background: #e7f5ff; border-left: 4px solid #0066cc;">';
                                detailsHtml += '<h4 style="margin: 0 0 10px 0;">Transaction Details</h4>';
                                detailsHtml += '<p><strong>Status:</strong> ' + result.data.status + '</p>';
                                detailsHtml += '<p><strong>Amount:</strong> GHS ' + (result.data.amount || 'N/A') + '</p>';
                                
                                if (result.data.charges) {
                                    detailsHtml += '<p><strong>Charges:</strong> GHS ' + result.data.charges + '</p>';
                                }
                                if (result.data.amountAfterCharges) {
                                    detailsHtml += '<p><strong>Amount After Charges:</strong> GHS ' + result.data.amountAfterCharges + '</p>';
                                }
                                if (result.data.paymentMethod) {
                                    detailsHtml += '<p><strong>Payment Method:</strong> ' + result.data.paymentMethod + '</p>';
                                }
                                if (result.data.date) {
                                    detailsHtml += '<p><strong>Transaction Date:</strong> ' + result.data.date + '</p>';
                                }
                                detailsHtml += '</div>';
                                
                                statusMessage.after(detailsHtml);
                            }
                        }
                        
                        // Show technical details section
                        if (result.technical_details) {
                            technicalDetailsContainer.show();
                            
                            // Format and display request details
                            const reqDetails = result.technical_details.request;
                            let reqText = 'HTTP Method: ' + reqDetails.method + '\n';
                            reqText += 'URL: ' + reqDetails.url + '\n';
                            reqText += 'Timestamp: ' + reqDetails.timestamp + '\n';
                            reqText += '\nHeaders:\n';
                            reqText += 'Authorization: ' + reqDetails.headers.Authorization;
                            requestDetails.text(reqText);
                            
                            // Format and display response details
                            const resDetails = result.technical_details.response;
                            let resText = 'HTTP Status Code: ' + resDetails.status_code + '\n';
                            resText += 'Timestamp: ' + resDetails.timestamp + '\n\n';
                            resText += 'Response Body:\n';
                            resText += JSON.stringify(resDetails.body, null, 2);
                            responseDetails.text(resText);
                        }
                        
                        // Reload page after 3 seconds to show updated data
                        setTimeout(function() {
                            location.reload();
                        }, 3000);
                        
                    } else {
                        statusMessage.addClass('error').text('Error: ' + (response.data.message || 'Unknown error'));
                        
                        // Show technical details if available
                        if (response.data && response.data.technical_details) {
                            technicalDetailsContainer.show();
                            
                            const reqDetails = response.data.technical_details.request;
                            let reqText = 'HTTP Method: ' + reqDetails.method + '\n';
                            reqText += 'URL: ' + reqDetails.url + '\n';
                            reqText += 'Timestamp: ' + reqDetails.timestamp;
                            requestDetails.text(reqText);
                            
                            const resDetails = response.data.technical_details.response;
                            let resText = '';
                            
                            if (resDetails.error) {
                                resText = 'Error: ' + resDetails.error + '\n';
                                resText += 'Timestamp: ' + resDetails.timestamp;
                            } else {
                                resText = 'HTTP Status Code: ' + resDetails.status_code + '\n';
                                resText += 'Timestamp: ' + resDetails.timestamp + '\n\n';
                                resText += 'Response Body:\n';
                                resText += resDetails.raw_body || JSON.stringify(resDetails.body, null, 2);
                            }
                            responseDetails.text(resText);
                        }
                    }
                },
                error: function(xhr, status, error) {
                    statusMessage.addClass('error').text('Request failed: ' + error);
                },
                complete: function() {
                    // Re-enable button
                    statusBtn.prop('disabled', false).html(
                        '<span class="dashicons dashicons-update" style="margin-top: 3px;"></span> Check Transaction Status'
                    );
                }
            });
        });

        // Toggle technical details visibility
        toggleTechnicalBtn.on('click', function() {
            technicalContent.slideToggle(300, function() {
                if (technicalContent.is(':visible')) {
                    toggleText.text('Hide Technical Details');
                    toggleTechnicalBtn.find('.dashicons').removeClass('dashicons-visibility').addClass('dashicons-hidden');
                } else {
                    toggleText.text('Show Technical Details');
                    toggleTechnicalBtn.find('.dashicons').removeClass('dashicons-hidden').addClass('dashicons-visibility');
                }
            });
        });
    });

    // Add spinning animation for loading icon
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .dashicons.spin {
            animation: spin 1s linear infinite;
        }
    `;
    document.head.appendChild(style);

})(jQuery);
