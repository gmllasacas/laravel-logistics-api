<?php

namespace App\Http\Controllers;

use App\Classes\CommonHelpers;
use App\Classes\PricingService;
use App\Jobs\FinalCustomerChargeProcess;
use App\Jobs\FSADriverPayProcess;
use App\Models\Delivery;
use App\Models\DeliveryGeolocation;
use App\Models\DeliveryStatus;
use App\Models\DriverPayInputs;
use App\Models\FSADriverPay;
use App\Models\Package;
use App\Models\PackageLabel;
use App\Models\PackageStatus;
use App\Models\ProofOfDelivery;
use App\Repositories\PackageRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use SendGrid\Mail\Mail;
use DB;

class WebhookController extends Controller
{
    /**
     * Consignee status updates email template id
     */
    private $consignee_status_tpl_id = 'd-19bb7d7b55b149eaaec0539bb3949224';
    /**
     * Customer status updates email template id
     */
    private $customer_status_tpl_id = 'd-7b80dce371be4291b7cdf0cc3cf9c96b';

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deliveryStatusWebhook(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'order_number' => 'required|string',
                'fareye_status' => 'nullable|string',
                'fareye_status_code' => 'required|string',
                'status_received_at' => 'required|date|date_format:Y-m-d H:i:s',
                'last_updated_at' => 'required|date|date_format:Y-m-d H:i:s',
                'delivery_id' => 'nullable|string',
                'route_id' => 'nullable|string',
                'driver_latitude' => 'nullable|string',
                'driver_longitude' => 'nullable|string',
                'order_type' => 'nullable|string',
            ]);

            Log::debug('Delivery Status Webhook Payload: ' . PHP_EOL . $request->getContent());

            if ($validator->fails()) {
                Log::debug('Delivery Status Webhook FAIL: ' . PHP_EOL . json_encode($validator->errors()->getMessages()));

                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => $validator->errors()->getMessages(),
                    ],
                    400
                );
            }

            $validator = Validator::make($request->all(), [
                'order_number' => 'exists:deliveries,delivery_id',
                'fareye_status_code' => 'in:' . implode(',', array_keys(DeliveryStatus::WEBHOOK_STATUSES)),
                'delivered_items.*.tracking_id' => 'nullable|exists:packages,tracking_number',
                'undelivered_items.*.tracking_id' => 'nullable|exists:packages,tracking_number',
            ]);

            if ($validator->fails()) {
                Log::debug('Delivery Status Webhook FAIL: ' . PHP_EOL . json_encode($validator->errors()->getMessages()));

                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => $validator->errors()->getMessages(),
                    ],
                    422
                );
            }

            $delivery = Delivery::query()->where('delivery_id', $request->input('order_number'))->first();

            DB::beginTransaction();

            $delivery->last_status = $request->input('fareye_status_code');
            $delivery->save();

            $status = DeliveryStatus::firstOrNew(['delivery_id' => $delivery->id, 'status_code' => $request->input('fareye_status_code')]);
            $status->status = $request->input('fareye_status');
            $status->status_received_at = $request->input('status_received_at');
            $status->last_updated_at = $request->input('last_updated_at');
            $status->save();

            if (in_array($status->status_code, [
                    DeliveryStatus::WEBHOOK_STATUSES['DELIVERY_SUCCESS'],
                    DeliveryStatus::WEBHOOK_STATUSES['UNDELIVERED'],
                    DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_DELIVERY']
                ]) && $request->input('order_type') != 'FedEx') {

                $validator = Validator::make($request->all(), [
                    'route_id' => 'required|string',
                    'driver_latitude' => 'nullable|string',
                    'driver_longitude' => 'nullable|string',
                    'attempt_no' => 'nullable|integer',
                    'attempt_type' => 'nullable|string',
                    'signature' => 'nullable|boolean',
                    'driver_id' => 'required|string',
                    'driver_name' => 'required|string',
                    'market' => 'required|string',
                    'vehicle_type' => 'required|string',
                    'no_of_packages' => 'required|integer',
                    'fsa' => 'required|string',
                    'delivered_items' => 'array|required_if:fareye_status_code,DELIVERY_SUCCESS',
                    'delivered_items.*.tracking_id' => 'required|string',
                    'undelivered_items' => 'array|required_if:fareye_status_code,UNDELIVERED',
                    'undelivered_items.*.tracking_id' => 'required|string',
                    'undelivered_items.*.failure_reason' => 'nullable|string',
                ]);

                if ($validator->fails()) {
                    DB::rollBack();
                    Log::debug('Delivery Status Webhook FAIL: ' . PHP_EOL . json_encode($validator->errors()->getMessages()));

                    return response()->json(
                        [
                            'status' => 'Error',
                            'statusReason' => $validator->errors()->getMessages(),
                        ],
                        400
                    );
                }

                $request_data = $request->input();
                $request_data['delivery_status_id'] = $status->id;
                FinalCustomerChargeProcess::dispatch($delivery, $request_data)->afterCommit();

                $pay_inputs = DriverPayInputs::firstOrNew(['route_id' => $request->input('route_id'), 'status' => 'Complete']);
                $pay_inputs->driver_id = $request->input('driver_id', $pay_inputs->driver_id);
                $pay_inputs->driver_name = $request->input('driver_name', $pay_inputs->driver_name);
                //$pay_inputs->route_id = $request->input('route_id');
                //$pay_inputs->status = $status->status_code;
                $pay_inputs->market = $request->input('market', $pay_inputs->market);
                $pay_inputs->vehicle_type = $request->input('vehicle_type', $pay_inputs->vehicle_type);
                $pay_inputs->route_json = $request->getContent();
//                $pay_inputs->distance = 0;
//                $pay_inputs->travel_time = 0;
//                $pay_inputs->wait_time = 0;
                $pay_inputs->save();

                $fsa_pay = new FSADriverPay();
                $fsa_pay->driver_pay_input_id = $pay_inputs->id;
                $fsa_pay->delivery_id = $delivery->id;
                $fsa_pay->fsa = $request->input('fsa');
                $fsa_pay->no_of_packages = $request->input('no_of_packages');
                $fsa_pay->status = $status->status_code;
                $fsa_pay->attempted = $request->input('attempt_no') == 0 ? 0 : 1;
                $fsa_pay->save();
                $fsa_pay->refresh();

                FSADriverPayProcess::dispatch($delivery, $fsa_pay)->afterCommit();
            }

            if (in_array($status->status_code, [
                DeliveryStatus::WEBHOOK_STATUSES['ORDER_CONFIRMED'],
                DeliveryStatus::WEBHOOK_STATUSES['ORDER_SCHEDULED'],
                DeliveryStatus::WEBHOOK_STATUSES['ORDER_UPDATED'],
                DeliveryStatus::WEBHOOK_STATUSES['CANCELLED'],
                DeliveryStatus::WEBHOOK_STATUSES['OUT_FOR_PICKUP'],
                DeliveryStatus::WEBHOOK_STATUSES['PICKUP_SUCCESS'],
                DeliveryStatus::WEBHOOK_STATUSES['PICKUP_FAILED'],
                DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_PICKUP'],
                DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_DELIVERY'],
                DeliveryStatus::WEBHOOK_STATUSES['DELIVERY_SUCCESS'],
                DeliveryStatus::WEBHOOK_STATUSES['UNDELIVERED'],
                DeliveryStatus::WEBHOOK_STATUSES['OUT_FOR_DELIVERY'],
            ])) {
                $this->sendCustomerStatusUpdatesEmail($delivery, $status->status, $status->status_code);
            }

            if (in_array($status->status_code, [
                DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_PICKUP'],
                DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_DELIVERY'],
                DeliveryStatus::WEBHOOK_STATUSES['DELIVERY_SUCCESS'],
                DeliveryStatus::WEBHOOK_STATUSES['UNDELIVERED'],
                DeliveryStatus::WEBHOOK_STATUSES['OUT_FOR_DELIVERY']
            ])) {
                $this->sendConsigneeStatusUpdatesEmail($delivery, $status->status, $status->status_code);
            }

            $preferences = $delivery->account->notification_preferences;
            $app_name = config('app.name');

            if ($preferences) {
                if ($request->input('fareye_status_code') == DeliveryStatus::WEBHOOK_STATUSES['DELIVERY_SUCCESS']) {
                    if ($phone = data_get($delivery, 'consignee_phone_number')) {
                        $text = "We have completed your delivery from {$delivery->account->customer->name} for Order {$delivery->delivery_id}. Thank you for choosing {$app_name} as your delivery partner.";

                        if ($preferences->consignee_sms) {
                            CommonHelpers::sendSMS($delivery->consignee_phone_number, $text);
                        }
                    }

                    if ($phone = data_get($delivery, 'pick_up_phone_number')) {
                        $date = new \DateTime();
                        $date->setTimezone(new \DateTimeZone('America/New_York'));

                        $name = data_get($delivery, 'consignee_first_name') . ' ' . data_get($delivery, 'consignee_last_name');
                        $name = trim($name);
                        $text = "Your Order {$delivery->delivery_id} was successfully delivered to {$name} at ".$date->format('H:i');

                        if ($preferences->customer_sms) {
                            CommonHelpers::sendSMS($delivery->pick_up_phone_number, $text);
                        }
                    }
                } elseif ($request->input('fareye_status_code') == DeliveryStatus::WEBHOOK_STATUSES['OUT_FOR_PICKUP']) {
                    if ($phone = data_get($delivery, 'pick_up_phone_number')) {
                        $text = "Your driver is Out for Pickup on your Order {$delivery->delivery_id}. Please ensure your order is ready. The {$app_name} team.";

                        if ($preferences->customer_sms) {
                            CommonHelpers::sendSMS($delivery->pick_up_phone_number, $text);
                        }
                    }
                } elseif ($request->input('fareye_status_code') == DeliveryStatus::WEBHOOK_STATUSES['PICKUP_SUCCESS']) {
                    if ($phone = data_get($delivery, 'pick_up_phone_number')) {
                        $name = data_get($delivery, 'consignee_first_name') . ' ' . data_get($delivery, 'consignee_last_name');
                        $name = trim($name);
                        $text = "Your {$app_name} driver has picked up Order {$delivery->delivery_id} and is on the way to your drop off location {$name}. The {$app_name} team.";

                        if ($preferences->customer_sms) {
                            CommonHelpers::sendSMS($delivery->pick_up_phone_number, $text);
                        }
                    }
                } elseif ($request->input('fareye_status_code') == DeliveryStatus::WEBHOOK_STATUSES['UNDELIVERED']) {
                    if ($phone = data_get($delivery, 'pick_up_phone_number')) {
                        $text = "Your {$app_name} driver was not able to pick up Order {$delivery->delivery_id}. The {$app_name} team.";

                        if ($preferences->customer_sms) {
                            CommonHelpers::sendSMS($delivery->pick_up_phone_number, $text);
                        }
                    }

                    if ($phone = data_get($delivery, 'consignee_phone_number')) {
                        $text = "Your Order {$delivery->delivery_id} from {$delivery->account->customer->name} was unable to be delivered to you. The {$app_name} team.";

                        if ($preferences->consignee_sms) {
                            CommonHelpers::sendSMS($delivery->consignee_phone_number, $text);
                        }
                    }
                } elseif ($request->input('fareye_status_code') == DeliveryStatus::WEBHOOK_STATUSES['PICKUP_FAILED']) {
                    if ($phone = data_get($delivery, 'pick_up_phone_number')) {
                        $name = data_get($delivery, 'consignee_first_name') . ' ' . data_get($delivery, 'consignee_last_name');
                        $text = "Your {$app_name} driver was not able to pick up part of Order {$delivery->delivery_id}. The rest of Order {$delivery->delivery_id} is on the way to your drop off location, {$name}. The {$app_name} team.";

                        if ($preferences->customer_sms) {
                            CommonHelpers::sendSMS($delivery->pick_up_phone_number, $text);
                        }
                    }
                } elseif ($request->input('fareye_status_code') == DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_PICKUP']) {
                    if ($phone = data_get($delivery, 'pick_up_phone_number')) {
                        $name = data_get($delivery, 'consignee_first_name') . ' ' . data_get($delivery, 'consignee_last_name');
                        $text = "Your {$app_name} driver was not able to pick up part of Order {$delivery->delivery_id}. The rest of Order {$delivery->delivery_id} is on the way to your drop off location, {$name}. The {$app_name} team.";

                        if ($preferences->customer_sms) {
                            CommonHelpers::sendSMS($delivery->pick_up_phone_number, $text);
                        }
                    }
                } elseif ($request->input('fareye_status_code') == DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_DELIVERY']) {
                    if ($phone = data_get($delivery, 'pick_up_phone_number')) {
                        $name = data_get($delivery, 'consignee_first_name') . ' ' . data_get($delivery, 'consignee_last_name');
                        $text = "Part of your Order {$delivery->delivery_id} to {$name} was unable to be delivered. The rest of Order {$delivery->delivery_id} has been delivered. Thank you for choosing {$app_name} as your delivery partner.";

                        if ($preferences->customer_sms) {
                            CommonHelpers::sendSMS($delivery->pick_up_phone_number, $text);
                        }
                    }
                    if ($phone = data_get($delivery, 'consignee_phone_number')) {
                        $text = "Part of your Order {$delivery->delivery_id} from {$delivery->account->customer->name} was unable to be delivered to you. The rest of Order {$delivery->delivery_id} has been delivered. Please follow up with {$delivery->account->customer->name} for more detail. Thank you for choosing {$app_name} as your delivery partner.";

                        if ($preferences->consignee_sms) {
                            CommonHelpers::sendSMS($delivery->consignee_phone_number, $text);
                        }
                    }
                } elseif ($request->input('fareye_status_code') == DeliveryStatus::WEBHOOK_STATUSES['OUT_FOR_DELIVERY']) {
                    if ($phone = data_get($delivery, 'consignee_phone_number')) {
                        $time = date('H:i', strtotime($request->input('estimated_delivery_date')));
                        $text = "Order {$delivery->delivery_id} from {$delivery->account->customer->name} is out for delivery and should arrive by {$time}. The {$app_name} team.";

                        if ($preferences->consignee_sms) {
                            CommonHelpers::sendSMS($delivery->consignee_phone_number, $text);
                        }
                    }
                }
            }

            DB::commit();

            Log::debug('Delivery Status Webhook SUCCESS');
            return response()->json(
                [
                    'status' => 'Success',
                    'statusReason' => 'Delivery status was saved successfully',
                ],
                201
            );
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            Log::debug('Delivery Status Webhook FAIL: ' . PHP_EOL . $e->getMessage());

            return response()->json(
                [
                    'status' => 'Error',
                    'statusReason' => $e->getMessage(),
                ],
                500
            );
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function packageStatusWebhook(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'order_no' => 'required|string',
                'type' => 'required|string',
                'value' => 'required|string',
                'fareye_status' => 'nullable|string',
                'fareye_status_code' => 'required|string',
                'fareye_status_description' => 'nullable|string',
                'status_received_at' => 'required|date|date_format:Y-m-d H:i:s',
                'last_updated_at' => 'required|date|date_format:Y-m-d H:i:s',
                'comments' => 'nullable|string',
                'expected_delivery_date' => 'nullable|date|date_format:Y-m-d H:i:s',
                'estimated_delivery_date' => 'nullable|date|date_format:Y-m-d H:i:s',
                'received_by' => 'nullable|string',
                'relation' => 'nullable|string',
                'epod' => 'nullable|string|url',
                'signature' => 'nullable|string|url',
                'customer_name' => 'nullable|string'
            ]);

            Log::debug('Package Status Webhook Payload: ' . PHP_EOL . $request->getContent());

            if ($validator->fails()) {
                Log::debug('Package Status Webhook FAIL: ' . PHP_EOL . json_encode($validator->errors()->getMessages()));

                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => $validator->errors()->getMessages(),
                    ],
                    400
                );
            }

            $validator = Validator::make($request->all(), [
                'order_no' => 'exists:deliveries,delivery_id',
                'type' => 'in:tracking',
                'value' => 'exists:packages,tracking_number',
                'fareye_status_code' => 'in:' . implode(',', array_keys(PackageStatus::WEBHOOK_STATUSES)),
            ]);

            if ($validator->fails()) {
                Log::debug('Package Status Webhook FAIL: ' . PHP_EOL . json_encode($validator->errors()->getMessages()));

                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => $validator->errors()->getMessages(),
                    ],
                    422
                );
            }

            $delivery = Delivery::query()->where('delivery_id', $request->input('order_no'))->first();

            $package = PackageRepository::getByDeliveryIdAndTrackingNumber($delivery->id, $request->input('value'));
            if (!$package) {
                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => 'Package not found',
                    ],
                    422
                );
            }

            $preferences = $delivery->account->notification_preferences;

            DB::beginTransaction();

            $status = new PackageStatus(['package_id' => $package->id]);
            $status->delivery_status = $request->input('fareye_status');
            $status->delivery_status_codes = $request->input('fareye_status_code');
            $status->delivery_status_description = $request->input('fareye_status_description');
            $status->delivery_status_received_at = $request->input('status_received_at');
            $status->last_updated_at = $request->input('last_updated_at');
            $status->comments = $request->input('comments');
            $status->expected_delivery_date = $request->input('expected_delivery_date');
            $status->estimated_delivery_date = $request->input('estimated_delivery_date');
            $status->received_by = $request->input('received_by');
            $status->relation = $request->input('relation');
            $status->epod = $request->input('epod');
            $status->signature = $request->input('signature');
            $status->customer_name = $request->input('customer_name');
            $status->save();

            DB::commit();

            Log::debug('Package Status Webhook SUCCESS');
            return response()->json(
                [
                    'status' => 'Success',
                    'statusReason' => 'Package status was saved successfully',
                ],
                201
            );
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            Log::debug('Package Status Webhook FAIL: ' . PHP_EOL . $e->getMessage());

            return response()->json(
                [
                    'status' => 'Error',
                    'statusReason' => $e->getMessage(),
                ],
                500
            );
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deliveryLabelWebhook(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'order_number' => 'required|string',
                'tracking_number' => 'required|string',
                'LabelURL' => 'required|url',
            ]);

            Log::debug('Delivery Label Webhook Payload: ' . PHP_EOL . $request->getContent());

            if ($validator->fails()) {
                Log::debug('Delivery Label Webhook FAIL: ' . PHP_EOL . json_encode($validator->errors()->getMessages()));

                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => $validator->errors()->getMessages(),
                    ],
                    400
                );
            }

            $validator = Validator::make($request->all(), [
                'order_number' => 'exists:deliveries,delivery_id',
                'tracking_number' => 'exists:packages,tracking_number',
            ]);

            if ($validator->fails()) {
                Log::debug('Delivery Label Webhook FAIL: ' . PHP_EOL . json_encode($validator->errors()->getMessages()));

                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => $validator->errors()->getMessages(),
                    ],
                    422
                );
            }

            $delivery = Delivery::query()->where('delivery_id', $request->input('order_number'))->first();
            $package = PackageRepository::getByDeliveryIdAndTrackingNumber($delivery->id, $request->input('tracking_number'));
            if (!$package) {
                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => 'Package not found',
                    ],
                    422
                );
            }

            $label = PackageLabel::firstOrNew(['package_id' => $package->id]);
            $label->label_url = $request->input('LabelURL');
            $label->save();

            Log::debug('Delivery Label Webhook SUCCESS');
            return response()->json(
                [
                    'status' => 'Success',
                    'statusReason' => 'Delivery label was saved successfully',
                ],
                201
            );
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            Log::debug('Delivery Label Webhook FAIL: ' . PHP_EOL . $e->getMessage());

            return response()->json(
                [
                    'status' => 'Error',
                    'statusReason' => $e->getMessage(),
                ],
                500
            );
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function podWebhook(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'order_number' => 'required|string',
                'fareye_status' => 'required|string',
                'fareye_status_code' => 'required|string',
                'approver_name' => 'nullable|string',
                'pods' => 'required|array',
                'pods.*.url' => 'required|url',
            ]);

            Log::debug('POD Webhook Payload: ' . PHP_EOL . $request->getContent());

            if ($validator->fails()) {
                Log::debug('POD Webhook FAIL: ' . PHP_EOL . json_encode($validator->errors()->getMessages()));

                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => $validator->errors()->getMessages(),
                    ],
                    400
                );
            }

            $validator = Validator::make($request->all(), [
                'order_number' => 'exists:deliveries,delivery_id',
                'fareye_status_code' => 'in:' . implode(',', array_keys(DeliveryStatus::WEBHOOK_STATUSES)),
            ]);

            if ($validator->fails()) {
                Log::debug('POD Webhook FAIL: ' . PHP_EOL . json_encode($validator->errors()->getMessages()));

                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => $validator->errors()->getMessages(),
                    ],
                    422
                );
            }

            $delivery = Delivery::query()->where('delivery_id', $request->input('order_number'))->first();

            DB::beginTransaction();

            foreach ($request->input('pods') as $pod_url) {
                $pod = ProofOfDelivery::firstOrNew([
                    'delivery_id' => $delivery->id,
                    'delivery_status_code' => $request->input('fareye_status_code'),
                    'url' => $pod_url['url']
                ]);
                $pod->approver_name = $request->input('approver_name');
                $pod->save();
            }

            DB::commit();

            Log::debug('POD Webhook SUCCESS');
            return response()->json(
                [
                    'status' => 'Success',
                    'statusReason' => 'Proof of deliveries were saved successfully',
                ],
                201
            );
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            Log::debug('POD Webhook FAIL: ' . PHP_EOL . $e->getMessage());

            return response()->json(
                [
                    'status' => 'Error',
                    'statusReason' => $e->getMessage(),
                ],
                500
            );
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function routesWebhook(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'market' => 'required|string',
                'vehicle' => 'required|string',
                'driver_id' => 'required|string',
                'driver_name' => 'required|string',
                'vehicle_type' => 'required|string',
                'route_id' => 'required|string',
                'route_status' => 'required|string',
                'total_wait_time' => 'nullable|integer',
                'total_loading_time' => 'nullable|integer',
                'total_unloading_time' => 'nullable|integer',
                'total_estimated_distance' => 'nullable|integer',
                'total_estimated_time' => 'nullable|integer',
                'route_details' => 'nullable|array',
                'route_details.*.delivery_id' => 'required|string',
                'route_details.*.no_of_packages' => 'required|integer',
                'route_details.*.fsa' => 'required|string',
                'route_details.*.job_type' => 'nullable|string',
                'route_details.*.wait_time' => 'nullable|integer',
                'route_details.*.loading_time' => 'nullable|integer',
                'route_details.*.unloading_time' => 'nullable|integer',
                'route_details.*.estimated_distance' => 'nullable|numeric',
                'route_details.*.estimated_time' => 'nullable|integer',
                'route_details.*.traveled_distance' => 'nullable|integer',
                'route_details.*.traveled_time' => 'nullable|integer',
                'route_details.*.status_code' => 'nullable|string',
                'route_details.*.attempted' => 'nullable|boolean',
            ]);

            Log::debug('Driver Route Webhook Payload: ' . PHP_EOL . $request->getContent());

            if ($validator->fails()) {
                Log::debug('Driver Route Webhook FAIL: ' . PHP_EOL . json_encode($validator->errors()->getMessages()));

                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => $validator->errors()->getMessages(),
                    ],
                    400
                );
            }

            $validator = Validator::make($request->all(), [
                'route_details.*.delivery_id' => 'exists:deliveries,delivery_id',
                'route_details.*.status_code' => 'nullable|in:' . implode(',', array_keys(DeliveryStatus::WEBHOOK_STATUSES)),
            ]);

            if ($validator->fails()) {
                Log::debug('Driver Route Webhook FAIL: ' . PHP_EOL . json_encode($validator->errors()->getMessages()));

                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => $validator->errors()->getMessages(),
                    ],
                    422
                );
            }

            DB::beginTransaction();

            if ($request->input('route_status') == 'Planned') {
                $pay_inputs = new DriverPayInputs(['route_id' => $request->input('route_id')]);
            } elseif ($request->input('route_id') && $request->input('route_status') != 'Planned') {
                $pay_inputs = DriverPayInputs::firstOrNew(['route_id' => $request->input('route_id'), 'status' => $request->input('route_status')]);
            } else {
                $pay_inputs = new DriverPayInputs();
            }

            $pay_inputs->driver_id = $pay_inputs->driver_id ? $pay_inputs->driver_id : $request->input('driver_id');
            $pay_inputs->driver_name = $pay_inputs->driver_name ? $pay_inputs->driver_name : $request->input('driver_name');
            $pay_inputs->status = $request->input('route_status') ? $request->input('route_status') : $pay_inputs->status;
            $pay_inputs->market = $pay_inputs->market ? $pay_inputs->market : $request->input('market');
            $pay_inputs->vehicle_type = $pay_inputs->vehicle_type ? $pay_inputs->vehicle_type : $request->input('vehicle_type');
            $pay_inputs->route_json = $request->getContent();
            $pay_inputs->distance = $request->input('total_estimated_distance');
            $pay_inputs->travel_time = $request->input('total_estimated_time');

            $wait_time = (int)$request->input('total_wait_time') +
                (int)$request->input('total_loading_time') +
                (int)$request->input('total_unloading_time');

            $pay_inputs->wait_time = $wait_time;
            $pay_inputs->save();

            DB::beginTransaction();

            if ($request->input('route_status') == 'Planned') {
                $distance = 0;
                $travel_time = 0;
                $wait_time = 0;

                foreach ($request->input('route_details') as $route_detail) {
                    $attempted = data_get($route_detail, 'attempted') !== null ? data_get($route_detail, 'attempted') : 1;
                    $delivery = Delivery::query()->where('delivery_id', data_get($route_detail, 'delivery_id'))->first();

                    $fsa_pay = new FSADriverPay();
                    $fsa_pay->driver_pay_input_id = $pay_inputs->id;
                    $fsa_pay->delivery_id = $delivery->id;
                    $fsa_pay->fsa = data_get($route_detail, 'fsa');
                    $fsa_pay->no_of_packages = data_get($route_detail, 'no_of_packages');
                    $fsa_pay->status = data_get($route_detail, 'status_code');
                    $fsa_pay->attempted = $attempted;
                    $fsa_pay->save();
                    $fsa_pay->refresh();

                    $distance += data_get($route_detail, 'estimated_distance');
                    $travel_time += data_get($route_detail, 'estimated_time');
                    $wait_time += (int)data_get($route_detail, 'wait_time') +
                        (int)data_get($route_detail, 'loading_time') +
                        (int)data_get($route_detail, 'unloading_time');

                    //run if status code not UNDELIVERED and attempted=no
                    if (!(data_get($route_detail, 'status_code') == DeliveryStatus::WEBHOOK_STATUSES['UNDELIVERED'] && !$attempted)) {
                        FSADriverPayProcess::dispatch($delivery, $fsa_pay)->afterCommit();
                    }
                }

                $pay_inputs->distance = $distance;
                $pay_inputs->travel_time = $travel_time;
                $pay_inputs->wait_time = $wait_time;
                $pay_inputs->save();
            }

            DB::commit();

            Log::debug('Driver Route Webhook SUCCESS');
            return response()->json(
                [
                    'status' => 'Success',
                    'statusReason' => 'Driver Route was saved successfully',
                ],
                201
            );
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            Log::debug('Driver Route Webhook FAIL: ' . PHP_EOL . $e->getMessage());

            return response()->json(
                [
                    'status' => 'Error',
                    'statusReason' => $e->getMessage(),
                ],
                500
            );
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deliveryGeolocationWebhook(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'delivery_id' => 'required|string',
                'pickup_address' => 'required|string',
                'pickup_lat' => 'required|string',
                'pickup_long' => 'required|string',
                'delivery_address' => 'required|string',
                'delivery_lat' => 'required|string',
                'delivery_long' => 'required|string',
                'error_code' => 'nullable|string',
                'error_message' => 'nullable|string',
            ]);

            Log::debug('Delivery Geolocation Webhook Payload: ' . PHP_EOL . $request->getContent());

            if ($validator->fails()) {
                Log::debug('Delivery Geolocation Webhook FAIL: ' . PHP_EOL . json_encode($validator->errors()->getMessages()));

                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => $validator->errors()->getMessages(),
                    ],
                    400
                );
            }

            $validator = Validator::make($request->all(), [
                'delivery_id' => 'exists:deliveries,delivery_id',
            ]);

            if ($validator->fails()) {
                Log::debug('Delivery Geolocation Webhook FAIL: ' . PHP_EOL . json_encode($validator->errors()->getMessages()));

                return response()->json(
                    [
                        'status' => 'Error',
                        'statusReason' => $validator->errors()->getMessages(),
                    ],
                    422
                );
            }

            $delivery = Delivery::query()->where('delivery_id', $request->input('delivery_id'))->first();
            $inputs = $request->input();
            $inputs['delivery_id'] = $delivery->id;

            $geolocation = new DeliveryGeolocation();
            $geolocation->fill($inputs);
            $geolocation->json_data = $request->getContent();
            $geolocation->save();

            Log::debug('Delivery Geolocation Webhook SUCCESS');
            return response()->json(
                [
                    'status' => 'Success',
                    'statusReason' => 'Delivery Geolocation was saved successfully',
                ],
                201
            );
        } catch (\Throwable $e) {
            Log::debug('Delivery Geolocation Webhook FAIL: ' . PHP_EOL . $e->getMessage());

            return response()->json(
                [
                    'status' => 'Error',
                    'statusReason' => $e->getMessage(),
                ],
                500
            );
        }
    }

    /**
     * Generate and send consignee status updates emails
     *
     * @param Delivery $delivery
     * @param string $status_ui
     * @param string $status_code
     * @throws \SendGrid\Mail\TypeException
     */
    private function sendConsigneeStatusUpdatesEmail(Delivery $delivery, string $status_ui, string $status_code): void
    {
        $messages = [
            DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_PICKUP'] => "Your order was partially picked up.",
            DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_DELIVERY'] => "Your order was partially delivered.",
            DeliveryStatus::WEBHOOK_STATUSES['DELIVERY_SUCCESS'] => "Your order has been delivered.",
            DeliveryStatus::WEBHOOK_STATUSES['UNDELIVERED'] => "Your order was unable to be delivered.",
        ];

        $preferences = $delivery->account->notification_preferences;

        if ($preferences && $preferences->consignee_email) {
            $email = new Mail();
            $email->addTo($delivery->consignee_email, $delivery->consignee_first_name);
            $email->setTemplateId($this->consignee_status_tpl_id);
            $email->addDynamicTemplateDatas([
                'statusUi' => $status_ui,
                'statusMessage' => data_get($messages, $status_code),
                'dropoffContactFirstName' => $delivery->consignee_first_name,
                'deliveryId' => $delivery->delivery_id,
                'dateDeliveryDayOfWeek' => date('l', strtotime($delivery->delivery_date)),
                'dateDeliveryMonth' => date('F', strtotime($delivery->delivery_date)),
                'dateDeliveryDay' => date('j', strtotime($delivery->delivery_date)),
                'datePlacedDayOfWeek' => date('l', strtotime($delivery->created_at)),
                'datePlacedMonth' => date('F', strtotime($delivery->created_at)),
                'datePlacedDay' => date('j', strtotime($delivery->created_at)),
                'speedService' => $delivery->speed_service,
                'orderNumber' => $delivery->packages[0]->order_number,
                'pickupName' => $delivery->pickup_address->name,
                'pickupAddressLine1' => $delivery->pickup_address->line1,
                'pickupAddressLine2' => $delivery->pickup_address->line2,
                'pickupCity' => $delivery->pickup_address->city,
                'pickupStateProvince' => $delivery->pickup_address->province_state->name,
                'pickupPostalZipCode' => $delivery->pickup_address->postal_code,
                'specialInstructions' => $delivery->special_instructions,
                'dropoffName' => $delivery->dropoff_address->name,
                'dropoffAddressLine1' => $delivery->dropoff_address->line1,
                'dropoffAddressLine2' => $delivery->dropoff_address->line2,
                'dropoffCity' => $delivery->dropoff_address->city,
                'dropoffStateProvince' => $delivery->dropoff_address->province_state->name,
                'dropoffPostalZipCode' => $delivery->dropoff_address->postal_code,
            ]);
            CommonHelpers::sendEmail($email);
        }
    }

    /**
     * Generate and send customer status updates emails
     *
     * @param Delivery $delivery
     * @param string $status_ui
     * @param string $status_code
     * @throws \SendGrid\Mail\TypeException
     */
    private function sendCustomerStatusUpdatesEmail(Delivery $delivery, string $status_ui, string $status_code): void
    {
        $app_name = config('app.name');
        $messages = [
            DeliveryStatus::WEBHOOK_STATUSES['ORDER_CONFIRMED'] => "Your order is confirmed. We’ll let you know when to expect your {$app_name} driver.",
            DeliveryStatus::WEBHOOK_STATUSES['ORDER_SCHEDULED'] => "Your order is scheduled for " . date('F, d, Y', strtotime($delivery->delivery_date)) . ". We’ll let you know when to expect your {$app_name} driver.",
            DeliveryStatus::WEBHOOK_STATUSES['ORDER_UPDATED'] => "Your order was successfully updated.",
            DeliveryStatus::WEBHOOK_STATUSES['CANCELLED'] => "Your order was successfully cancelled.",
            DeliveryStatus::WEBHOOK_STATUSES['OUT_FOR_PICKUP'] => "A {$app_name} driver is on the way to pick up your order. Please make sure your order is ready.",
            DeliveryStatus::WEBHOOK_STATUSES['PICKUP_SUCCESS'] => "Your order has been picked up by your {$app_name} driver and is on its way to the delivery location.",
            DeliveryStatus::WEBHOOK_STATUSES['PICKUP_FAILED'] => "Your order was unable to be picked up.

Please follow up with {$app_name} customer care for more details.",
            DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_PICKUP'] => "Part of your order was unable to be picked up.

Please follow up with {$app_name} customer care for more details.",
            DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_DELIVERY'] => "Part of your order was unable to be delivered.

Please follow up with {$app_name} customer care for more details.",
            DeliveryStatus::WEBHOOK_STATUSES['DELIVERY_SUCCESS'] => "Your order was delivered.",
            DeliveryStatus::WEBHOOK_STATUSES['UNDELIVERED'] => "Your order was unable to be delivered.

Please follow up with {$app_name} customer care for more details.",
        ];

        $preferences = $delivery->account->notification_preferences;

        if ($preferences && $preferences->customer_email) {
            $quantity = count($delivery->packages);

            $contact = $delivery->pickup_contact[0];

            $email = new Mail();
            $email->addTo($contact->email, $contact->name);
            $email->setTemplateId($this->customer_status_tpl_id);
            $email->addDynamicTemplateDatas([
                'statusUi' => $status_ui,
                'statusMessage' => data_get($messages, $status_code),
                'pickupContactFirstName' => $contact->name,
                'deliveryId' => $delivery->delivery_id,
                'dateDeliveryDayOfWeek' => date('l', strtotime($delivery->delivery_date)),
                'dateDeliveryMonth' => date('F', strtotime($delivery->delivery_date)),
                'dateDeliveryDay' => date('j', strtotime($delivery->delivery_date)),
                'datePlacedDayOfWeek' => date('l', strtotime($delivery->created_at)),
                'datePlacedMonth' => date('F', strtotime($delivery->created_at)),
                'datePlacedDay' => date('j', strtotime($delivery->created_at)),
                'speedService' => $delivery->speed_service,
                'orderNumber' => $delivery->packages[0]->order_number,
                'pickupName' => $delivery->pickup_address->name,
                'pickupAddressLine1' => $delivery->pickup_address->line1,
                'pickupAddressLine2' => $delivery->pickup_address->line2,
                'pickupCity' => $delivery->pickup_address->city,
                'pickupStateProvince' => $delivery->pickup_address->province_state->name,
                'pickupPostalZipCode' => $delivery->pickup_address->postal_code,
                'specialInstructions' => $delivery->special_instructions,
                'dropoffName' => $delivery->dropoff_address->name,
                'dropoffAddressLine1' => $delivery->dropoff_address->line1,
                'dropoffAddressLine2' => $delivery->dropoff_address->line2,
                'dropoffCity' => $delivery->dropoff_address->city,
                'dropoffStateProvince' => $delivery->dropoff_address->province_state->name,
                'dropoffPostalZipCode' => $delivery->dropoff_address->postal_code,
                'quantity' => $quantity,
                'totalPrice' => number_format($quantity * 2.50, 2),
            ]);
            CommonHelpers::sendEmail($email);
        }
    }

    /**
     * Test if FarEye webhook signature is valid
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function testFareyeWebhookHeader(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Webhook signature is valid!'], 201);
    }
}
