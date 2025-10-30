<?php

namespace App\Http\Controllers\Payment;

use Session;
use Redirect;
use App\Models\Cart;
use App\Models\User;
use App\Models\Currency;
use Illuminate\Http\Request;
use App\Models\CombinedOrder;
use App\Models\SellerPackage;
use App\Models\CustomerPackage;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\CheckoutController;
use MyFatoorah\Library\PaymentMyfatoorahApiV2;
use App\Http\Controllers\SellerPackageController;
use App\Http\Controllers\CustomerPackageController;

class MyfatoorahController extends Controller
{
    public $mfObj;

    /**
     * create MyFatoorah object
     */
    public function __construct()
    {

        // If you want to set the credentials and the mode manually.
        // $this->mfObj = new PaymentMyfatoorahApiV2(env('MYFATOORAH_API_KEY'), env('MYFATOORAH_COUNTRY_ISO'), true);
        // $this->mfObj = new PaymentMyfatoorahApiV2(env('MYFATOORAH_API_KEY'), env('MYFATOORAH_COUNTRY_ISO'), get_setting('myfatoorah_sandbox') == 1 ? true : false);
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
        $user = auth()->user();
        $amount = 0;
        $user_defined_field = [];
        if ($request->session()->has('payment_type')) {


            if ($request->session()->get('payment_type') == 'cart_payment') {

                $combined_order = CombinedOrder::findOrFail(Session::get('combined_order_id'));
                $amount = $combined_order->grand_total;

                $user_defined_field['payment_type'] = 'cart_payment';
                $user_defined_field['combined_order_id'] = $combined_order->id;

                $user_defined_field['cart_user_id'] = auth()->check() ? $user->id : session('temp_user_id');
                $user_defined_field['cart_user_type'] = auth()->check() ? 'auth_user' : 'temp_user';
            } elseif ($request->session()->get('payment_type') == 'wallet_payment') {

                $amount = $request->session()->get('payment_data')['amount'];

                $user_defined_field['payment_type'] = 'wallet_payment';
                $user_defined_field['user_id'] = auth()->id();
                $user_defined_field['amount'] = $amount;
            } elseif ($request->session()->get('payment_type') == 'customer_package_payment') {

                $customer_package = CustomerPackage::findOrFail(Session::get('payment_data')['customer_package_id']);
                $amount = $customer_package->amount;

                $user_defined_field['payment_type'] = 'customer_package_payment';
                $user_defined_field['user_id'] = auth()->id();
                $user_defined_field['customer_package_id'] = $customer_package->id();
            } elseif ($request->session()->get('payment_type') == 'seller_package_payment') {

                $seller_package = SellerPackage::findOrFail(Session::get('payment_data')['seller_package_id']);
                $amount = $seller_package->amount;

                $user_defined_field['payment_type'] = 'seller_package_payment';
                $user_defined_field['user_id'] = auth()->id();
                $user_defined_field['seller_package_id'] = $seller_package->id();
            }
        }

        $currency_code = Currency::find(get_setting('system_default_currency'))->code;
        $paymentMethodId = 0;
        $callbackURL = route('myfatoorah.callback');
        $data = [
            'InvoiceValue' => $amount,
            'DisplayCurrencyIso' => $currency_code,
            'CallBackUrl' => $callbackURL,
            'ErrorUrl' => $callbackURL,
            'paymentMethodId' => $paymentMethodId,
            'CustomerName' => $user->name ?? 'guest',
            'CustomerEmail' => $user->email ?? 'test@test.com',
            'MobileCountryCode' => '+965',
            'CustomerMobile' => '12345678',
            'Language' => 'en',
            'CustomerReference' => '',
            'UserDefinedField'  => json_encode($user_defined_field),
            'NotificationOption' => 'Lnk'
        ];
        try {
            $data = $this->mfObj->getInvoiceURL($data, $paymentMethodId);
            if ($data['invoiceId']) {
                $checkoutUrl = $data['invoiceURL'];
                return Redirect()->to($checkoutUrl);
            }
            flash(translate('Payment failed or got cancelled'))->error();
            return redirect()->route('home');
        } catch (\Exception $e) {
            flash(translate('Payment failed or got cancelled'))->error();
            return redirect()->route('home');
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

            Log::info(json_encode($response));

            if ($response->InvoiceStatus == 'Paid') {

                $pt_details =  json_decode($response->UserDefinedField, true);
                $payment_type = $pt_details["payment_type"];

                if ($payment_type == 'cart_payment') {
                    if ($pt_details['cart_user_type'] == 'auth_user') {
                        Cart::where('user_id', $pt_details['cart_user_id'])->delete();
                    } else if ($pt_details['cart_user_type'] == 'temp_user') {
                        Cart::where('temp_user_id', $pt_details['cart_user_id'])->delete();
                    }
                    checkout_done($pt_details['combined_order_id'], json_encode($response));
                } elseif ($payment_type == 'wallet_payment') {

                    wallet_payment_done($pt_details['user_id'], $pt_details['amount'], 'My Fatoorah', json_encode($response));
                } elseif ($payment_type == 'customer_package_payment') {
                    customer_purchase_payment_done($pt_details['user_id'], $pt_details['customer_package_id']);
                } elseif ($payment_type == 'seller_package_payment') {

                    seller_purchase_payment_done($pt_details['user_id'], $pt_details['seller_package_id'], $response->InvoiceDisplayValue, 'My Fatoorah', json_encode($response));
                }

                flash(translate('Payment is successful'))->success();
                return redirect()->route('home');
            } else {
                flash(translate('Payment failed or got cancelled'))->error();
                return redirect()->route('home');
            }
        } catch (\Exception $e) {
            flash(translate('Payment failed or got cancelled'))->error();
            return redirect()->route('home');
        }
    }
}
