<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use App\Helper\ResponseBuilder;
use App\Models\BankAccount;
use Carbon\Carbon;
use App\Helper\Helper;
use Auth;
use DB;

class FedexAdminController extends Controller
{

    protected function orderData($id){
        
        $query = DB::table('order_meta')->where('order_id',$id)->get();

        if($query->count() == 0)
        return 0;

        $data = Collect($query);
        $customArray  =  [
            'shipping_last_name'   => $data->where('meta_key','shipping_last_name')->pluck('meta_value')->first(),
            'shipping_first_name'   => $data->where('meta_key','shipping_first_name')->pluck('meta_value')->first(),
            'shipping'   => $data->where('meta_key','shipping')->pluck('meta_value')->first(),
            'shipping_landmark'   => $data->where('meta_key','shipping_landmark')->pluck('meta_value')->first(),
            'shipping_zip_code'   => $data->where('meta_key','shipping_zip_code')->pluck('meta_value')->first(),
            'shipping_state'   => $data->where('meta_key','shipping_state')->pluck('meta_value')->first(),
            'shipping_country'   => $data->where('meta_key','shipping_country')->pluck('meta_value')->first(),
            'shipping_city'   => $data->where('meta_key','shipping_city')->pluck('meta_value')->first(),
            'shipping_address_type'   => $data->where('meta_key','shipping_address_type')->pluck('meta_value')->first(),
            'shipping_address2'   => $data->where('meta_key','shipping_address2')->pluck('meta_value')->first(),
            'shipping_address'   => $data->where('meta_key','shipping_address')->pluck('meta_value')->first(),
            'shipping_alternate_phone'   => $data->where('meta_key','shipping_alternate_phone')->pluck('meta_value')->first(),
            'shipping_phone'   => $data->where('meta_key','shipping_phone')->pluck('meta_value')->first(),
            'shipping_price'   => $data->where('meta_key','shipping_price')->pluck('meta_value')->first(),
            'billing_alternate_phone'   => $data->where('meta_key','billing_alternate_phone')->pluck('meta_value')->first(),
            'billing_first_name'   => $data->where('meta_key','billing_first_name')->pluck('meta_value')->first(),
            'billing_last_name'   => $data->where('meta_key','billing_last_name')->pluck('meta_value')->first(),
            'billing_phone'   => $data->where('meta_key','billing_phone')->pluck('meta_value')->first(),
            'billing_address'   => $data->where('meta_key','billing_address')->pluck('meta_value')->first(),
            'billing_address2'   => $data->where('meta_key','billing_address2')->pluck('meta_value')->first(),
            'billing_address_type'   => $data->where('meta_key','billing_address_type')->pluck('meta_value')->first(),
            'billing_city'   => $data->where('meta_key','billing_city')->pluck('meta_value')->first(),
            'billing_country'   => $data->where('meta_key','billing_country')->pluck('meta_value')->first(),
            'billing_state'   => $data->where('meta_key','billing_state')->pluck('meta_value')->first(),
            'billing_zip_code'   => $data->where('meta_key','billing_zip_code')->pluck('meta_value')->first(),
            'billing_landmark'   => $data->where('meta_key','billing_landmark')->pluck('meta_value')->first(),
            'subtotal_price'   => $data->where('meta_key','subtotal_price')->pluck('meta_value')->first(),
            'total_price'   => $data->where('meta_key','total_price')->pluck('meta_value')->first(),
            'gift_card_amount'   => $data->where('meta_key','gift_card_amount')->pluck('meta_value')->first(),
            'gift_card_data'   => $data->where('meta_key','gift_card_data')->pluck('meta_value')->first(),
            'currency_sign'   => $data->where('meta_key','currency_sign')->pluck('meta_value')->first(),
        ];
        return $customArray;
    }

    public function createShipment($id) {
        $orderData =  $this->orderData($id);
        
        if($orderData == 0)
        return 'something went worng';


        // return 0;

        try {
            //code...
            $accessToken = Helper::fedexAcessToken();
            $name = $orderData['shipping_last_name'].' '.$orderData['shipping_last_name'];
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://apis-sandbox.fedex.com/ship/v1/shipments',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS =>'{
                    "labelResponseOptions": "URL_ONLY",
                    "requestedShipment": {
                      "shipper": {
                        "contact": {
                          "personName": "SHIPPER NAME",
                          "phoneNumber": 1581069387,
                          "companyName": "Shipper Company Name"
                        },
                        "address": {
                          "streetLines": [
                            "SHIPPER STREET LINE 1"
                          ],
                          "city": "Memphis",
                          "stateOrProvinceCode": "TN",
                          "postalCode": 38116,
                          "countryCode": "US"
                        }
                      },
                      "recipients": [
                        {
                          "contact": {
                            "personName": "RECIPIENT NAME",
                            "phoneNumber": 1234567890,
                            "companyName": "Recipient Company Name"
                          },
                          "address": {
                            "streetLines": [
                              "RECIPIENT STREET LINE 1",
                              "RECIPIENT STREET LINE 2",
                              "RECIPIENT STREET LINE 3"
                            ],
                            "city": "RICHMOND",
                            "stateOrProvinceCode": "BC",
                            "postalCode": "V7C4V7",
                            "countryCode": "CA"
                          }
                        }
                      ],
                    "shipDatestamp": "'.Carbon::now()->format('Y-m-d').'",
                    "serviceType": "INTERNATIONAL_PRIORITY",
                    "packagingType": "YOUR_PACKAGING",
                    "pickupType": "USE_SCHEDULED_PICKUP",
                    "blockInsightVisibility": false,
                    "shippingChargesPayment": {
                    "paymentType": "SENDER"
                    },
                    "labelSpecification": {
                    "imageType": "PDF",
                    "labelStockType": "PAPER_85X11_TOP_HALF_LABEL"
                    },
                    "customsClearanceDetail": {
                    "dutiesPayment": {
                        "paymentType": "SENDER"
                    },
                    "isDocumentOnly": false,
                    "commodities": [
                        {
                        "description": "Commodity description",
                        "countryOfManufacture": "US",
                        "quantity": 3,
                        "quantityUnits": "PCS",
                        "unitPrice": {
                            "amount": 100,
                            "currency": "USD"
                        },
                        "customsValue": {
                            "amount": 300,
                            "currency": "USD"
                        },
                        "weight": {
                            "units": "LB",
                            "value": 20
                        }
                        }
                    ]
                    },
                    "shippingDocumentSpecification": {
                    "shippingDocumentTypes": [
                        "COMMERCIAL_INVOICE"
                    ],
                    "commercialInvoiceDetail": {
                        "documentFormat": {
                        "docType": "PDF",
                        "stockType": "PAPER_LETTER"
                        }
                    }
                    },
                    "requestedPackageLineItems": [
                    {
                        "groupPackageCount": 1,
                        "weight": {
                        "value": 10,
                        "units": "LB"
                        },
                        "declaredValue": {
                        "amount": 100,
                        "currency": "USD"
                        }
                    },
                    {
                        "groupPackageCount": 2,
                        "weight": {
                        "value": 5,
                        "units": "LB"
                        },
                        "declaredValue": {
                        "amount": 100,
                        "currency": "USD"
                        }
                    }
                    ]
                },
                "accountNumber": {
                    "value": "740561073"
                }
                }',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer '.$accessToken.''
                ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
            $rData = json_decode($response);
            // return $rData;
            $data = [
                'trackingNo'    => $rData->output->transactionShipments[0]->pieceResponses[0]->masterTrackingNumber,
                'url'    => $rData->output->transactionShipments[0]->pieceResponses[0]->packageDocuments[0]->url,
            ];

            DB::table('shipment_data')->insert([
                'order_id'      => $id,
                'tracking_no'      => $data['trackingNo'],
                'label'         =>  $data['url'],
                'provider'         =>  'fedex',
                'resposnse'         =>  $response,
            ]);
            DB::table('orders')->where('id',$id)->update(['status' => 'shipped']);
            return redirect()->route('dashboard.order.show', $id)->with(['success'=>'Shipment created sucessfully']);
        } catch (\Throwable $th) {
            return redirect()->route('dashboard.order.show', $id)->with(['success'=>$th->getMessage()]);
        }
    }
}