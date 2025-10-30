<?php

return [
    /**
     * API Token Key (string)
     * Accepted value:
     * Live Token: https://myfatoorah.readme.io/docs/live-token
     * Test Token: https://myfatoorah.readme.io/docs/test-token
     */
    'api_key' => 'oiT2WXziAfsIRgc5WbRpyvTDvmkrTlJUAORfBp6E83M9-6AuiLlf827UToPLdKnnCvrhfP-6kgWLrarPe2dRyHMrT8Cf07VrTzC0Q13TCJsJZTozgRizpBWsm3XG_ty34CAsqyEZf13-gwQm2gXDTdC1amcp2PLWIzgOQVJUNxHSgoK0MLEikwBjw6aY_k3ScDFCofxLdUPiB0sMvjg6qZhAls8FrdpRZaQ2RBmn6YV4v_dEL_NIjf6UfZtj8SFW772YODsxOpaRltma3aVvyuMZqAT57i9YLB3b1rTeA_Dr6kJAFIgVgKtUjrl2Ik70Tj40Bsb8yjQPh1MCS-tbbr4NiUQQyqD5CPGliJFJOtCrYFZs6UseyPLZHFZFmg0_AL79eDqBKIyzr9sN1Z1avlT6OVVgc8bOpBDlEquXmPP6YJOd0TV5vo9RQHIfXTeHeSkXGHvbt7B-qL43q6Zlde6_9MQy77S5NlkcO4ZNxrdn9HE1iqM_ro3tm5h7-Aq_B3jm4fYRRKTYkNJ5kh4v24r7Wc95-qMp_-8Mb_FKyI0Mqj2Qj0rHnGlo66_AbYCV1ku885tsFxbpHrR2KyqA6r1Q03taeipeAX7jQ0pyrdESWCqlcr3zqTtgiuZRsm1VB6WcNLAoH5PrjuR8YjZvDUwpmLbQsuFgGrC-XETxkdZQSpEI',
    /**
     * Test Mode (boolean)
     * Accepted value: true for the test mode or false for the live mode
     */
    'test_mode' => false,
    /**
     * Country ISO Code (string)
     * Accepted value: KWT, SAU, ARE, QAT, BHR, OMN, JOD, or EGY.
     */
    'country_iso' => 'KWT',
    /**
     * Save card (boolean)
     * Accepted value: true if you want to enable save card options.
     * You should contact your account manager to enable this feature in your MyFatoorah account as well.
     */
    'save_card' => false,
    /**
     * Webhook secret key (string)
     * Enable webhook on your MyFatoorah account setting then paste the secret key here.
     * The webhook link is: https://{example.com}/myfatoorah/webhook
     */
    'webhook_secret_key' => '',
    /**
     * Register Apple Pay (boolean)
     * Set it to true to show the Apple Pay on the checkout page.
     * First, verify your domain with Apple Pay before you set it to true.
     * You can either follow the steps here: https://docs.myfatoorah.com/docs/apple-pay#verify-your-domain-with-apple-pay or contact the MyFatoorah support team (tech@myfatoorah.com).
    */
    'register_apple_pay' => false
];
