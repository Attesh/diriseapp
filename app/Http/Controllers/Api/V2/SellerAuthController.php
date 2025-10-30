<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Shop;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Notifications\AppEmailVerificationNotification;

class SellerAuthController extends Controller
{
    /**
     * Register a new seller and their shop.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        // Validate the input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:191',
            'email' => 'required|email',
            'password' => 'required|string|min:8',
            'shop_name' => 'required|string|max:200|unique:shops,name',
            'address' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                //'message' => 'Validation failed',
                //'errors' => $validator->errors()
                'message' => $validator->errors()->all() ? implode(', ', $validator->errors()->all()) : null
            ], 422);
        }

        // Check if email already exists
        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {
            // Determine user type and return appropriate response
            $userType = $existingUser->user_type;

            if ($userType === 'seller') {
                return response()->json([
                    'success' => false,
                    'message' => 'This email is already registered as a seller.'
                ], 409);
            } elseif ($userType === 'customer') {
                return response()->json([
                    'success' => false,
                    'message' => 'This email is already registered as a customer.'
                ], 409);
            } elseif ($userType === 'delivery_boy') {
                return response()->json([
                    'success' => false,
                    'message' => 'This email is already registered as a delivery boy.'
                ], 409);
            }
        }

        // Create the user
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->user_type = 'seller'; // Setting user type to seller
        $user->verification_code = rand(100000, 999999);

        if ($user->save()) {
            // Create the shop
            $shop = new Shop();
            $shop->user_id = $user->id;
            $shop->name = $request->shop_name;
            $shop->address = $request->address;
            $shop->save();

            // Send email verification notification
           // $user->sendEmailVerificationNotification();
           $user->notify(new AppEmailVerificationNotification());

            return response()->json([
                'success' => true,
                'message' => 'Seller registered successfully. Please verify your email.',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'user_type' => $user->user_type,
                    ],
                    'shop' => [
                        'id' => $shop->id,
                        'name' => $shop->name,
                        'address' => $shop->address,
                    ]
                ]
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => 'Registration failed. Please try again later.'
        ], 500);
    }
}
