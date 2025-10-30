<?php

namespace App\Utility;

use App\Mail\InvoiceEmailManager;
use App\Models\User;
use App\Models\SmsTemplate;
use App\Http\Controllers\OTPVerificationController;
use Mail;
use Illuminate\Support\Facades\Notification;
use App\Notifications\OrderNotification;
use App\Models\FirebaseNotification;
use Illuminate\Support\Facades\Log;

class NotificationUtility
{
    public static function sendOrderPlacedNotification($order, $request = null)
    {
        $emailView = 'emails.invoice-';

        // --- Customer Email ---
        try {
            if (!empty($order->shipping_address)) {
                $customerArray = [
                    'view' => $emailView . 'customer',
                    'subject' => translate('Your Order Confirmation') . ' - ' . $order->code,
                    'order' => $order,
                ];
                Mail::to(json_decode($order->shipping_address, true)['email'])->queue(new InvoiceEmailManager($customerArray));
            }
        } catch (\Exception $e) {
            Log::error('Failed to send customer order email', ['email' => json_decode($order->shipping_address, true)['email'] ?? null, 'order_id' => $order->id, 'error' => $e->getMessage()]);
        }

        // --- Seller(s) Email ---
        try {
            $sellers = $order->orderDetails->pluck('seller')->unique()->filter();
            foreach ($sellers as $seller) {
                if ($seller && $seller->email) {
                    $sellerArray = [
                        'view' => $emailView . 'seller',
                        'subject' => translate('A new order has been placed for your product') . ' - ' . $order->code,
                        'order' => $order,
                        'seller' => $seller
                    ];
                    Mail::to($seller->email)->queue(new InvoiceEmailManager($sellerArray, $seller));
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to send seller order email', ['order_id' => $order->id, 'error' => $e->getMessage()]);
        }

        // --- Admin Email ---
        try {
            $adminEmail = get_setting('contact_email') ?? 'admin@example.com';
            if (!empty($adminEmail)) {
                $adminArray = [
                    'view' => $emailView . 'admin',
                    'subject' => translate('New Order Placed') . ' - ' . $order->code,
                    'order' => $order,
                ];
                Mail::to($adminEmail)->queue(new InvoiceEmailManager($adminArray));
                Log::info('Order email sent to admin', ['email' => $adminEmail, 'order_id' => $order->id]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to send admin order email', ['order_id' => $order->id, 'error' => $e->getMessage()]);
        }

        if (addon_is_activated('otp_system') && SmsTemplate::where('identifier', 'order_placement')->first()->status == 1) {
            try {
                $otpController = new OTPVerificationController;
                $otpController->send_order_code($order);
            } catch (\Exception $e) {
            }
        }

        //sends Notifications to user
        self::sendNotification($order, 'placed');
        if ($request != null && get_setting('google_firebase') == 1 && $order->user->device_token != null) {
            $request->device_token = $order->user->device_token;
            $request->title = "Order placed !";
            $request->text = "An order {$order->code} has been placed";

            $request->type = "order";
            $request->id = $order->id;
            $request->user_id = $order->user->id;

            self::sendFirebaseNotification($request);
        }
    }

    public static function sendNotification($order, $order_status)
    {
        $admin = User::where('user_type', 'admin')->first();
        if ($order->seller_id == $admin->id) {
            $users = User::findMany([$order?->user?->id, $order->seller_id]);
        } else {
            $users = User::findMany([$order?->user?->id, $order->seller_id, $admin->id]);
        }

        $order_notification = array();
        $order_notification['order_id'] = $order->id;
        $order_notification['order_code'] = $order->code;
        $order_notification['user_id'] = $order->user_id;
        $order_notification['seller_id'] = $order->seller_id;
        $order_notification['status'] = $order_status;

        Notification::send($users, new OrderNotification($order_notification));
    }

    public static function sendFirebaseNotification($req)
    {
        $url = 'https://fcm.googleapis.com/fcm/send';

        $fields = array(
            'to' => $req->device_token,
            'notification' => [
                'body' => $req->text,
                'title' => $req->title,
                'sound' => 'default' /*Default sound*/
            ],
            'data' => [
                'item_type' => $req->type,
                'item_type_id' => $req->id,
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
            ]
        );

        //$fields = json_encode($arrayToSend);
        $headers = array(
            'Authorization: key=' . env('FCM_SERVER_KEY'),
            'Content-Type: application/json'
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

        $result = curl_exec($ch);
        curl_close($ch);

        $firebase_notification = new FirebaseNotification;
        $firebase_notification->title = $req->title;
        $firebase_notification->text = $req->text;
        $firebase_notification->item_type = $req->type;
        $firebase_notification->item_type_id = $req->id;
        $firebase_notification->receiver_id = $req->user_id;

        $firebase_notification->save();
    }
}
