<?php

defined('ABSPATH') or die('No script kiddies please!');

/**
 * Hubtel Service Class
 * Handles communication with Hubtel API
 */
final class Hubtel_Service
{
    private $apiId;
    private $apiKey;
    private $merchantAccount;
    private $apiBaseUrl = 'https://payproxyapi.hubtel.com/items/initiate';


    public function __construct()
    {
        $this->apiId = get_option('hubtel_api_id');
        $this->apiKey = get_option('hubtel_api_key');
        $this->merchantAccount = get_option('hubtel_merchant_account');
    }

    /**
     * Check if Hubtel API credentials are set
     */
    public function isConfigured()
    {
        return !empty($this->apiId) &&
            !empty($this->apiKey) &&
            !empty($this->merchantAccount);
    }
    /**
     * Initialize a payment and get checkout URL
     */
    public function initializePayment(
        $donationId,
        $amount,
        $donorName,
        $donorEmail
    ) {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Hubtel payment gateway is not configured. Please contact the administrator.',
            ];
        }

        // Prepare callback and return URLs
        $callBackUrl = rest_url('hubtel/v1/callback');
        $returnUrl = home_url('?donation_complete=' . $donationId);
        $cancellationUrl = home_url('?donation_cancelled=' . $donationId);

        // Prepare payment data - match official Hubtel format exactly
        $paymentData = [
            'totalAmount' => (float)$amount,
            'description' => 'Donation from ' . $donorName,
            'callbackUrl' => $callBackUrl,
            'returnUrl' => $returnUrl,
            'merchantAccountNumber' => $this->merchantAccount,
            'cancellationUrl' => $cancellationUrl,
            'clientReference' => 'DON-' . $donationId,
        ];

        // Make API request with correct authentication
        $auth_string = $this->apiId . ':' . $this->apiKey;
        $auth_header = 'Basic ' . base64_encode($auth_string);

        $response = wp_remote_post($this->apiBaseUrl, [
            'headers' => [
                'Content-Type' => 'application/json',
                'Authorization' => $auth_header,
            ],
            'body' => json_encode($paymentData),
            'timeout' => 60,
        ]);

        // Check for errors
        if (is_wp_error($response)) {
            return [
                'success' => false,
                'message' => 'Failed to connect to Hubtel: ' . $response->get_error_message(),
            ];
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);
        $status_code = wp_remote_retrieve_response_code($response);
        $raw_body = wp_remote_retrieve_body($response);

        if ($status_code !== 200) {
            // Return detailed debug info to see what's wrong
            return [
                'success' => false,
                'message' => 'Auth Failed (401). API ID: ' . $this->apiId . ' | Encoded: ' . $auth_header . ' | Response: ' . $raw_body,
            ];
        }
        /** sample response data
         *
         * {
         *    "responseCode": "0000",
         *    "status": "Success",
         *  "data": {
         *    "checkoutUrl": "https://pay.hubtel.com/7569a11e8b784f21baa9443b3fce31ed",
         *    "checkoutId": "7569a11e8b784f21baa9443b3fce31ed",
         *    "clientReference": "inv0012",
         *    "message": "",
         *    "checkoutDirectUrl": "https://pay.hubtel.com/7569a11e8b784f21baa9443b3fce31ed/direct"
         *   }
         *  }
         */


        // Store Hubtel reference
        if (isset($body['data']['checkoutId'])) {
            update_post_meta($donationId, 'hubtel_reference', $body['data']['checkoutId']);
        }

        // Return checkout URL
        return [
            'success' => true,
            'checkout_url' => $body['data']['checkoutUrl'] ?? '',
        ];
    }

    /**
     * Check transaction status from Hubtel
     * 
     * @param string $clientReference The client reference (e.g., DON-123)
     * @param string $hubtelTransactionId Optional Hubtel transaction ID
     * @param string $networkTransactionId Optional network transaction ID
     * @return array Response with status and technical details
     */
    public function checkTransactionStatus(
        $clientReference,
        $hubtelTransactionId = '',
        $networkTransactionId = ''
    ) {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Hubtel payment gateway is not configured.',
                'technical_details' => null,
            ];
        }

        // Build API URL with POS Sales ID
        $baseUrl = 'https://api-txnstatus.hubtel.com/transactions/' . $this->merchantAccount . '/status';
        
        // Build query parameters
        $queryParams = [];
        if (!empty($clientReference)) {
            $queryParams['clientReference'] = $clientReference;
        }
        if (!empty($hubtelTransactionId)) {
            $queryParams['hubtelTransactionId'] = $hubtelTransactionId;
        }
        if (!empty($networkTransactionId)) {
            $queryParams['networkTransactionId'] = $networkTransactionId;
        }

        // At least one parameter is required
        if (empty($queryParams)) {
            return [
                'success' => false,
                'message' => 'At least one transaction identifier is required.',
                'technical_details' => null,
            ];
        }

        $url = add_query_arg($queryParams, $baseUrl);

        // Prepare authentication
        $auth_string = $this->apiId . ':' . $this->apiKey;
        $auth_header = 'Basic ' . base64_encode($auth_string);

        // Store request details for technical display
        $requestDetails = [
            'url' => $url,
            'method' => 'GET',
            'headers' => [
                'Authorization' => $auth_header,
            ],
            'timestamp' => current_time('mysql'),
        ];

        // Make API request
        $response = wp_remote_get($url, [
            'headers' => [
                'Authorization' => $auth_header,
            ],
            'timeout' => 30,
        ]);

        // Check for errors
        if (is_wp_error($response)) {
            return [
                'success' => false,
                'message' => 'Failed to connect to Hubtel: ' . $response->get_error_message(),
                'technical_details' => [
                    'request' => $requestDetails,
                    'response' => [
                        'error' => $response->get_error_message(),
                        'timestamp' => current_time('mysql'),
                    ],
                ],
            ];
        }

        $status_code = wp_remote_retrieve_response_code($response);
        $raw_body = wp_remote_retrieve_body($response);
        $body = json_decode($raw_body, true);

        // Store response details for technical display
        $responseDetails = [
            'status_code' => $status_code,
            'body' => $body,
            'raw_body' => $raw_body,
            'timestamp' => current_time('mysql'),
        ];

        // Handle different response codes
        if ($status_code === 403) {
            return [
                'success' => false,
                'message' => 'Access forbidden. Your IP address may not be whitelisted. Contact Hubtel support.',
                'technical_details' => [
                    'request' => $requestDetails,
                    'response' => $responseDetails,
                ],
            ];
        }

        if ($status_code !== 200) {
            return [
                'success' => false,
                'message' => 'Status check failed with HTTP ' . $status_code . ': ' . $raw_body,
                'technical_details' => [
                    'request' => $requestDetails,
                    'response' => $responseDetails,
                ],
            ];
        }

        // Parse successful response
        /**
         * Sample response:
         * {
         *   "message": "Successful",
         *   "responseCode": "0000",
         *   "data": {
         *     "date": "2024-04-25T21:45:48.4740964Z",
         *     "status": "Paid",
         *     "transactionId": "7fd01221faeb41469daec7b3561bddc5",
         *     "externalTransactionId": "0000006824852622",
         *     "paymentMethod": "mobilemoney",
         *     "clientReference": "1sc2rc8nwmchngs9ds2f1dmn",
         *     "currencyCode": null,
         *     "amount": 0.1,
         *     "charges": 0.02,
         *     "amountAfterCharges": 0.08,
         *     "isFulfilled": null
         *   }
         * }
         */

        return [
            'success' => true,
            'message' => $body['message'] ?? 'Status check completed',
            'data' => $body['data'] ?? null,
            'response_code' => $body['responseCode'] ?? '',
            'technical_details' => [
                'request' => $requestDetails,
                'response' => $responseDetails,
            ],
        ];
    }
}
