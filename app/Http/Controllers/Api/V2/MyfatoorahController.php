<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\CheckoutController;
use MyFatoorah\Library\PaymentMyfatoorahApiV2;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CustomerPackageController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\SellerPackageController;
use App\Models\CombinedOrder;
use App\Models\CustomerPackage;
use App\Models\SellerPackage;
use App\Models\User;
use Illuminate\Http\Request;
use Session;
use Redirect;

class MyfatoorahController extends Controller
{
    public $mfObj;
    /**
     * create MyFatoorah object
     */
    public function __construct()
    {

        // If you want to set the credentials and the mode manually.
        $this->mfObj = new PaymentMyfatoorahApiV2('oiT2WXziAfsIRgc5WbRpyvTDvmkrTlJUAORfBp6E83M9-6AuiLlf827UToPLdKnnCvrhfP-6kgWLrarPe2dRyHMrT8Cf07VrTzC0Q13TCJsJZTozgRizpBWsm3XG_ty34CAsqyEZf13-gwQm2gXDTdC1amcp2PLWIzgOQVJUNxHSgoK0MLEikwBjw6aY_k3ScDFCofxLdUPiB0sMvjg6qZhAls8FrdpRZaQ2RBmn6YV4v_dEL_NIjf6UfZtj8SFW772YODsxOpaRltma3aVvyuMZqAT57i9YLB3b1rTeA_Dr6kJAFIgVgKtUjrl2Ik70Tj40Bsb8yjQPh1MCS-tbbr4NiUQQyqD5CPGliJFJOtCrYFZs6UseyPLZHFZFmg0_AL79eDqBKIyzr9sN1Z1avlT6OVVgc8bOpBDlEquXmPP6YJOd0TV5vo9RQHIfXTeHeSkXGHvbt7B-qL43q6Zlde6_9MQy77S5NlkcO4ZNxrdn9HE1iqM_ro3tm5h7-Aq_B3jm4fYRRKTYkNJ5kh4v24r7Wc95-qMp_-8Mb_FKyI0Mqj2Qj0rHnGlo66_AbYCV1ku885tsFxbpHrR2KyqA6r1Q03taeipeAX7jQ0pyrdESWCqlcr3zqTtgiuZRsm1VB6WcNLAoH5PrjuR8YjZvDUwpmLbQsuFgGrC-XETxkdZQSpEI', 'KWT', false);

    }

    /**
     * Create MyFatoorah invoice
     *
     * @return \Illuminate\Http\Response
     */

    public function pay(Request $request)
    {
        $payment_type = $request->payment_type;
        $combined_order_id = $request->combined_order_id;
        $amount = $request->amount;
        $user = User::find($request->user_id);
        if (!$user) {
            return response()->json(['result' => false, 'message' => 'User not found']);
        }

        if ($payment_type == 'cart_payment') {
            $combined_order = CombinedOrder::findOrFail($combined_order_id);
            $amount = $combined_order->grand_total;
            $CustomerReference =  $combined_order->id;
        } elseif ($payment_type == 'wallet_payment') {
            $amount = $request->amount;
            $CustomerReference = $payment_type . '-' . $amount . '-' . $user->id;
        } elseif ($payment_type == 'customer_package_payment') {
            $customer_package = CustomerPackage::findOrFail($request->package_id);
            $amount = $customer_package->amount;
            $CustomerReference =  $payment_type . '-' . $customer_package->id . '-' . $user->id;
        } elseif ($payment_type == 'seller_package_payment') {
            $seller_package = SellerPackage::findOrFail($request->package_id);
            $amount = $seller_package->amount;
            $CustomerReference =  $payment_type . '-' . $seller_package->id . '-' . $user->id;
        }
        //
        $currency_code = \App\Models\Currency::find(get_setting('system_default_currency'))->code;
        $paymentMethodId = 0;
        $callbackURL = route('api.myfatoorah.callback');
        $data = [
            'InvoiceValue'       => $amount,
            'DisplayCurrencyIso' => $currency_code,
            'CallBackUrl'        => $callbackURL,
            'ErrorUrl'           => $callbackURL,
            'paymentMethodId'    => $paymentMethodId,
            'CustomerName'       => $user->name,
            'CustomerEmail'      => $user->email ?? 'test@test.com',
            'MobileCountryCode'  => '+965',
            'CustomerMobile'     => '12345678',
            'Language'           => 'en',
            'CustomerReference'  => $CustomerReference,
        ];
        try {
            $data = $this->mfObj->getInvoiceURL($data, $paymentMethodId);
            if ($data['invoiceId']) {
                $checkoutUrl = $data['invoiceURL'];
                return Redirect::to($checkoutUrl);
            }
            return response()->json(['result' => false, 'message' => translate("Payment failed or got cancelled")]);
        } catch (\Exception $e) {
            // return  response()->json(['IsSuccess' => 'false', 'Message' => $e->getMessage()]);
            return response()->json(['result' => false, 'message' => translate("Payment failed or got cancelled")]);
        }
    }

    /**
     * Get MyFatoorah payment information
     *
     * @return \Illuminate\Http\Response
     */

    public function callback(Request $request)
    {
        try {
            $response = $this->mfObj->getPaymentStatus(request('paymentId'), 'PaymentId');
            if ($response->InvoiceStatus == 'Paid') {
                $customerReference = explode("-", $response->CustomerReference);
                $payment_type = $customerReference[0];

                if ($payment_type == 'cart_payment') {
                    checkout_done($customerReference[1], json_encode($response));
                } elseif ($payment_type == 'wallet_payment') {

                    wallet_payment_done($customerReference[2], $customerReference[1], 'My Fatoorah', json_encode($response));
                } elseif ($payment_type == 'customer_package_payment') {
                    customer_purchase_payment_done($customerReference[2], $customerReference[1]);
                } elseif ($payment_type == 'seller_package_payment') {

                    seller_purchase_payment_done($customerReference[2], $customerReference[1], $response->InvoiceDisplayValue, 'My Fatoorah', json_encode($response));
                }

                return response()->json(['result' => true, 'message' => translate("Payment is successful")]);
            } else {
                return response()->json(['result' => false, 'message' => translate("Payment failed or got cancelled")]);
            }
        } catch (\Exception $e) {
            return response()->json(['result' => false, 'message' => translate("Payment failed or got cancelled")]);
        }
    }
}
