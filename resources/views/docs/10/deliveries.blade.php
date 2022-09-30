<div class="horizontal-line"></div>
<h1 id='delivery'>Delivery</h1>
    <h2 id='delivery-create'>Create Delivery</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "delivery_id": "1101895a-4e48-47e3-9005-327bb4298f7c",
        "pickup": {
            "id": 385,
            "type": "business",
            "name": "Pianno Pianno",
            "line1": "88 Harbord St",
            "line2": "Building A",
            "unit_number": null,
            "buzzer_code": null,
            "location": "Backdoor Entrance",
            "landmark": "Beside garbage bins",
            "address_type": null,
            "city": "Toronto",
            "postal_code": "M5S",
            "province_state_id": 60,
            "country_id": 2,
            "created_at": "2022-03-02T16:51:05.000000Z",
            "updated_at": "2022-03-02T16:51:05.000000Z",
            "province_state": {
                "id": 60,
                "code": "CA-ON",
                "name": "Ontario",
                "country_id": 2
            },
            "store": null
        },
        "dropoff": {
            "id": 386,
            "type": "business",
            "name": "Frechco",
            "line1": "1830 bloor st E",
            "line2": "Building A",
            "unit_number": "Unit 101",
            "buzzer_code": "4040",
            "location": "Backdoor Entrance",
            "landmark": "Beside garbage bins",
            "address_type": null,
            "city": "Toronto",
            "postal_code": "M4W",
            "province_state_id": 60,
            "country_id": 2,
            "created_at": "2022-03-02T16:51:05.000000Z",
            "updated_at": "2022-03-02T16:51:05.000000Z",
            "province_state": {
                "id": 60,
                "code": "CA-ON",
                "name": "Ontario",
                "country_id": 2
            }
        },
        "delivery_windows": [
            {
                "id": 166,
                "delivery_id": "1101895a-4e48-47e3-9005-327bb4298f7c",
                "start_datetime": "2022-02-15 00:15:00",
                "end_datetime": "2022-02-15 00:18:00"
            }
        ]
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">POST {{ env('APP_URL').route('delivery.create_deliveries', [], false) }}</code></p>

    <h3 id="delivery-create-parameters">Query Parameters</h3>
    <table>
        <thead>
        <tr>
            <td>Parameter</td>
            <td>Optional?</td>
            <td>Description</td>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>delivery_windows</td>
            <td>No</td>
            <td>Delivery windows array</td>
        </tr>
        <tr>
            <td>delivery_windows => start_datetime</td>
            <td>No</td>
            <td>Delivery window start datetime. Format: Y-m-d H:i:s</td>
        </tr>
        <tr>
            <td>delivery_windows => end_datetime</td>
            <td>No</td>
            <td>Delivery window start datetime. Format: Y-m-d H:i:s</td>
        </tr>
        <tr>
            <td>speed_service</td>
            <td>No</td>
            <td>
                Speed service. Available values:
                <ul>
                    @foreach(\App\Models\SpeedService::SPEED as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>pickup</td>
            <td>No</td>
            <td>Pickup object</td>
        </tr>
        <tr>
            <td>pickup => store_id</td>
            <td>Yes</td>
            <td>Pickup store id</td>
        </tr>
        <tr>
            <td>pickup => address</td>
            <td>Yes</td>
            <td>Pickup address object</td>
        </tr>
        <tr>
            <td>pickup => address => type</td>
            <td>Yes</td>
            <td>
                Pickup address type. Available values:
                <ul>
                    @foreach(\App\Models\Address::TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>pickup => address => name</td>
            <td>No</td>
            <td>Pickup address name</td>
        </tr>
        <tr>
            <td>pickup => address => address_line1</td>
            <td>No</td>
            <td>Pickup address line 1</td>
        </tr>
        <tr>
            <td>pickup => address => address_line2</td>
            <td>Yes</td>
            <td>Pickup address line 2</td>
        </tr>
        <tr>
            <td>pickup => address => location</td>
            <td>Yes</td>
            <td>Pickup address location</td>
        </tr>
        <tr>
            <td>pickup => address => landmark</td>
            <td>Yes</td>
            <td>Pickup address landmark</td>
        </tr>
        <tr>
            <td>pickup => address => city</td>
            <td>No</td>
            <td>Pickup address city</td>
        </tr>
        <tr>
            <td>pickup => address => state_province</td>
            <td>No</td>
            <td>Pickup address state/province ISO code</td>
        </tr>
        <tr>
            <td>pickup => address => country</td>
            <td>No</td>
            <td>Pickup address country ISO code</td>
        </tr>
        <tr>
            <td>pickup => address => postal_zip_code</td>
            <td>No</td>
            <td>Pickup address postal code</td>
        </tr>
        <tr>
            <td>pickup => pick_up_phone_number</td>
            <td>No</td>
            <td>Phone number. Format: +12345678999</td>
        </tr>
        <tr>
            <td>pickup => contacts</td>
            <td>No</td>
            <td>Pickup contacts object</td>
        </tr>
        <tr>
            <td>pickup => contacts</td>
            <td>No</td>
            <td>Pickup contacts object</td>
        </tr>
        <tr>
            <td>pickup => contacts => type</td>
            <td>Yes</td>
            <td>
                Pickup contacts type. Available values:
                <ul>
                    @foreach(\App\Models\Contact::TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>pickup => contacts => first_name</td>
            <td>No</td>
            <td>Pickup contacts first name</td>
        </tr>
        <tr>
            <td>pickup => contacts => last_name</td>
            <td>No</td>
            <td>Pickup contacts last name</td>
        </tr>
        <tr>
            <td>pickup => contacts => notification_type</td>
            <td>Yes</td>
            <td>
                Pickup contacts notification type. Available values:
                <ul>
                    @foreach(\App\Models\Contact::NOTIFICATION_TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>pickup => contacts => phone_number</td>
            <td>Yes</td>
            <td>Phone contact phone number. Format: +12345678999</td>
        </tr>
        <tr>
            <td>pickup => contacts => email</td>
            <td>Yes</td>
            <td>Pickup contacts email address</td>
        </tr>
        <tr>
            <td>dropoff</td>
            <td>No</td>
            <td>Pickup object</td>
        </tr>
        <tr>
            <td>dropoff => address</td>
            <td>No</td>
            <td>Dropoff address object</td>
        </tr>
        <tr>
            <td>dropoff => address => type</td>
            <td>Yes</td>
            <td>
                Dropoff address type. Available values:
                <ul>
                    @foreach(\App\Models\Address::TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>dropoff => address => name</td>
            <td>No</td>
            <td>Dropoff address name</td>
        </tr>
        <tr>
            <td>dropoff => address => address_line1</td>
            <td>No</td>
            <td>Dropoff address line 1</td>
        </tr>
        <tr>
            <td>dropoff => address => address_line2</td>
            <td>Yes</td>
            <td>Dropoff address line 2</td>
        </tr>
        <tr>
            <td>dropoff => address => unit_number</td>
            <td>Yes</td>
            <td>Dropoff address unit number</td>
        </tr>
        <tr>
            <td>dropoff => address => buzzer_code</td>
            <td>Yes</td>
            <td>Dropoff address buzzer code</td>
        </tr>
        <tr>
            <td>dropoff => address => location</td>
            <td>Yes</td>
            <td>Dropoff address location</td>
        </tr>
        <tr>
            <td>dropoff => address => landmark</td>
            <td>Yes</td>
            <td>Dropoff address landmark</td>
        </tr>
        <tr>
            <td>dropoff => address => city</td>
            <td>No</td>
            <td>Dropoff address city</td>
        </tr>
        <tr>
            <td>dropoff => address => state_province</td>
            <td>No</td>
            <td>Dropoff address state/province ISO code</td>
        </tr>
        <tr>
            <td>dropoff => address => country</td>
            <td>No</td>
            <td>Dropoff address country ISO code</td>
        </tr>
        <tr>
            <td>dropoff => address => postal_zip_code</td>
            <td>No</td>
            <td>Dropoff address postal code</td>
        </tr>
        <tr>
            <td>dropoff => consignee_phone_number</td>
            <td>No</td>
            <td>Phone number. Format: +12345678999</td>
        </tr>
        <tr>
            <td>dropoff => consignee_email</td>
            <td>Yes</td>
            <td>Dropoff email address</td>
        </tr>
        <tr>
            <td>dropoff => consignee_first_name</td>
            <td>No</td>
            <td>Consignee first name</td>
        </tr>
        <tr>
            <td>dropoff => consignee_last_name</td>
            <td>Yes</td>
            <td>Consignee last name</td>
        </tr>
        <tr>
            <td>dropoff => contacts</td>
            <td>No</td>
            <td>Dropoff contacts object</td>
        </tr>
        <tr>
            <td>dropoff => contacts => type</td>
            <td>Yes</td>
            <td>
                Dropoff contacts type. Available values:
                <ul>
                    @foreach(\App\Models\Contact::TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>dropoff => contacts => first_name</td>
            <td>No</td>
            <td>Dropoff contacts first name</td>
        </tr>
        <tr>
            <td>dropoff => contacts => last_name</td>
            <td>No</td>
            <td>Dropoff contacts last name</td>
        </tr>
        <tr>
            <td>dropoff => contacts => notification_type</td>
            <td>Yes</td>
            <td>
                Dropoff contacts notification type. Available values:
                <ul>
                    @foreach(\App\Models\Contact::NOTIFICATION_TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>dropoff => contacts => phone_number</td>
            <td>Yes</td>
            <td>Phone contact phone number. Format: +12345678999</td>
        </tr>
        <tr>
            <td>dropoff => contacts => email</td>
            <td>Yes</td>
            <td>Dropoff contacts email address</td>
        </tr>
        <tr>
            <td>packages</td>
            <td>No</td>
            <td>Packages object</td>
        </tr>
        <tr>
            <td>packages => order_number</td>
            <td>Yes</td>
            <td>Packages order number</td>
        </tr>
        <tr>
            <td>packages => name</td>
            <td>No</td>
            <td>Packages name</td>
        </tr>
        <tr>
            <td>packages => description</td>
            <td>Yes</td>
            <td>Packages description</td>
        </tr>
        <tr>
            <td>packages => tracking_number</td>
            <td>Yes</td>
            <td>Packages tracking number</td>
        </tr>
        <tr>
            <td>packages => value</td>
            <td>No</td>
            <td>Packages price</td>
        </tr>
        <tr>
            <td>packages => value_currency</td>
            <td>No</td>
            <td>
                Packages value currency.
                <ul>
                    @foreach(\App\Models\Package::CURRENCY as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>packages => weight</td>
            <td>No</td>
            <td>Packages weight</td>
        </tr>
        <tr>
            <td>packages => weight_uom</td>
            <td>No</td>
            <td>
                Packages weight unit of measure. Available values:
                <ul>
                    @foreach(\App\Models\Package::WEIGHT as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>packages => dimensions</td>
            <td>No</td>
            <td>Packages dimensions object</td>
        </tr>
        <tr>
            <td>packages => dimensions => length</td>
            <td>No</td>
            <td>Packages length</td>
        </tr>
        <tr>
            <td>packages => dimensions => width</td>
            <td>No</td>
            <td>Packages width</td>
        </tr>
        <tr>
            <td>packages => dimensions => height</td>
            <td>No</td>
            <td>Packages height</td>
        </tr>
        <tr>
            <td>packages => dimensions => uom</td>
            <td>No</td>
            <td>
                Packages dimensions unit of measure. Available values:
                <ul>
                    @foreach(\App\Models\Package::DIMENSION as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>packages => special_instructions</td>
            <td>Yes</td>
            <td>Packages special instruction object</td>
        </tr>
        <tr>
            <td>packages => special_instructions => fragile</td>
            <td>Yes</td>
            <td>Is package fragile? Boolean</td>
        </tr>
        <tr>
            <td>packages => special_instructions => hazardous</td>
            <td>Yes</td>
            <td>Is package hazardous? Boolean</td>
        </tr>
        <tr>
            <td>packages => special_instructions => stackable</td>
            <td>Yes</td>
            <td>Is package stackable? Boolean</td>
        </tr>
        <tr>
            <td>packages => esign</td>
            <td>Yes</td>
            <td>Is package need esign? Boolean</td>
        </tr>
        <tr>
            <td>special_instructions</td>
            <td>Yes</td>
            <td>Special instructions details</td>
        </tr>
        <tr>
            <td>ready_for_pickup</td>
            <td>No</td>
            <td>Ready for Pickup. 1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>reattempt</td>
            <td>No</td>
            <td>Reattempt option. 1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>esignature</td>
            <td>No</td>
            <td>E-signature option. 1 - Yes, 0 - No</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('delivery.create_deliveries', false),
        'method' => 'post',
        'id' => 'delivery-create-form',
        'form' => [
            'access_token' => ['text'],
            'delivery_windows[0][start_datetime]' => ['text'],
            'delivery_windows[0][end_datetime]' => ['text'],
            'speed_service' => ['text'],
            'pickup[store_id]' => ['text'],
            'pickup[address][type]' => ['text'],
            'pickup[address][name]' => ['text'],
            'pickup[address][address_line1]' => ['text'],
            'pickup[address][address_line2]' => ['text'],
            'pickup[address][location]' => ['text'],
            'pickup[address][landmark]' => ['text'],
            'pickup[address][city]' => ['text'],
            'pickup[address][state_province]' => ['text'],
            'pickup[address][country]' => ['text'],
            'pickup[address][postal_zip_code]' => ['text'],
            'pickup[pick_up_phone_number]' => ['text'],
            'pickup[contacts][0][type]' => ['text'],
            'pickup[contacts][0][first_name]' => ['text'],
            'pickup[contacts][0][last_name]' => ['text'],
            'pickup[contacts][0][notification_type]' => ['text'],
            'pickup[contacts][0][phone_number]' => ['text'],
            'pickup[contacts][0][email]' => ['text'],
            'dropoff[address][type]' => ['text'],
            'dropoff[address][name]' => ['text'],
            'dropoff[address][address_line1]' => ['text'],
            'dropoff[address][address_line2]' => ['text'],
            'dropoff[address][unit_number]' => ['text'],
            'dropoff[address][buzzer_code]' => ['text'],
            'dropoff[address][location]' => ['text'],
            'dropoff[address][landmark]' => ['text'],
            'dropoff[address][city]' => ['text'],
            'dropoff[address][state_province]' => ['text'],
            'dropoff[address][country]' => ['text'],
            'dropoff[address][postal_zip_code]' => ['text'],
            'dropoff[consignee_phone_number]' => ['text'],
            'dropoff[consignee_email]' => ['text'],
            'dropoff[consignee_first_name]' => ['text'],
            'dropoff[consignee_last_name]' => ['text'],
            'dropoff[contacts][0][type]' => ['text'],
            'dropoff[contacts][0][first_name]' => ['text'],
            'dropoff[contacts][0][last_name]' => ['text'],
            'dropoff[contacts][0][notification_type]' => ['text'],
            'dropoff[contacts][0][phone_number]' => ['text'],
            'dropoff[contacts][0][email]' => ['text'],
            'packages[0][order_number]' => ['text'],
            'packages[0][name]' => ['text'],
            'packages[0][description]' => ['text'],
            'packages[0][tracking_number]' => ['text'],
            'packages[0][value]' => ['text'],
            'packages[0][value_currency]' => ['text'],
            'packages[0][weight]' => ['text'],
            'packages[0][weight_uom]' => ['text'],
            'packages[0][dimensions][length]' => ['text'],
            'packages[0][dimensions][width]' => ['text'],
            'packages[0][dimensions][height]' => ['text'],
            'packages[0][dimensions][uom]' => ['text'],
            'packages[0][special_instructions][fragile]' => ['text'],
            'packages[0][special_instructions][hazardous]' => ['text'],
            'packages[0][special_instructions][stackable]' => ['text'],
            'packages[0][esign]' => ['text'],
            'special_instructions' => ['text'],
            'ready_for_pickup' => ['text'],
            'reattempt' => ['text'],
            'esignature' => ['text'],
        ],]
    )

    <h2 id='consolidated-delivery-create'>Create Consolidated Delivery</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "delivery_id": "98946920",
        "delivery_date": "2022-07-22T00:00:00.000000Z",
        "pickup": {
            "id": 3,
            "type": "BUSINESS",
            "name": "Pianno Pianno",
            "line1": "88 Harbord St",
            "line2": null,
            "unit_number": null,
            "buzzer_code": null,
            "location": null,
            "landmark": null,
            "city": "Ottawa",
            "postal_code": "L4T",
            "created_at": "2022-06-27T14:11:09.000000Z",
            "updated_at": "2022-06-27T14:11:09.000000Z",
            "store": {
                "type": "pickup",
                "name": "Piano Piano",
                "store_id": "PP01",
                "created_at": "2022-06-27T14:11:09.000000Z",
                "updated_at": "2022-06-27T14:11:09.000000Z"
            },
            "province_state": {
                "code": "CA-ON",
                "name": "Ontario"
            }
        },
        "dropoff": {
            "id": 4,
            "type": "business",
            "name": "Bruno's Fine Foods - North York",
            "line1": "2055 Avenue Road",
            "line2": null,
            "unit_number": null,
            "buzzer_code": null,
            "location": null,
            "landmark": null,
            "city": "Toronto",
            "postal_code": "M5E",
            "created_at": "2022-06-27T14:11:10.000000Z",
            "updated_at": "2022-06-27T14:11:10.000000Z",
            "store": {
                "type": "dropoff",
                "name": "Bruno's Fine Foods - North York",
                "store_id": "PPO304",
                "created_at": "2022-06-27T14:11:10.000000Z",
                "updated_at": "2022-06-27T14:11:10.000000Z"
            },
            "province_state": {
                "code": "CA-ON",
                "name": "Ontario"
            }
        },
        "delivery_windows": []
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">POST {{ env('APP_URL').route('delivery.create_consolidated_deliveries', [], false) }}</code></p>

    <h3 id="consolidated-delivery-create-parameters">Query Parameters</h3>
    <table>
        <thead>
        <tr>
            <td>Parameter</td>
            <td>Optional?</td>
            <td>Description</td>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>delivery_windows</td>
            <td>No</td>
            <td>Delivery windows array</td>
        </tr>
        <tr>
            <td>delivery_windows => start_datetime</td>
            <td>No</td>
            <td>Delivery window start datetime. Format: Y-m-d H:i:s</td>
        </tr>
        <tr>
            <td>delivery_windows => end_datetime</td>
            <td>No</td>
            <td>Delivery window start datetime. Format: Y-m-d H:i:s</td>
        </tr>
        <tr>
            <td>speed_service</td>
            <td>No</td>
            <td>
                Speed service. Available values:
                <ul>
                    @foreach(\App\Models\SpeedService::SPEED as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>pickup</td>
            <td>No</td>
            <td>Pickup object</td>
        </tr>
        <tr>
            <td>pickup => store_id</td>
            <td>Yes</td>
            <td>Pickup store id</td>
        </tr>
        <tr>
            <td>pickup => address</td>
            <td>Yes</td>
            <td>Pickup address object</td>
        </tr>
        <tr>
            <td>pickup => address => type</td>
            <td>Yes</td>
            <td>
                Pickup address type. Available values:
                <ul>
                    @foreach(\App\Models\Address::TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>pickup => address => name</td>
            <td>No</td>
            <td>Pickup address name</td>
        </tr>
        <tr>
            <td>pickup => address => address_line1</td>
            <td>No</td>
            <td>Pickup address line 1</td>
        </tr>
        <tr>
            <td>pickup => address => address_line2</td>
            <td>Yes</td>
            <td>Pickup address line 2</td>
        </tr>
        <tr>
            <td>pickup => address => location</td>
            <td>Yes</td>
            <td>Pickup address location</td>
        </tr>
        <tr>
            <td>pickup => address => landmark</td>
            <td>Yes</td>
            <td>Pickup address landmark</td>
        </tr>
        <tr>
            <td>pickup => address => city</td>
            <td>No</td>
            <td>Pickup address city</td>
        </tr>
        <tr>
            <td>pickup => address => state_province</td>
            <td>No</td>
            <td>Pickup address state/province ISO code</td>
        </tr>
        <tr>
            <td>pickup => address => country</td>
            <td>No</td>
            <td>Pickup address country ISO code</td>
        </tr>
        <tr>
            <td>pickup => address => postal_zip_code</td>
            <td>No</td>
            <td>Pickup address postal code</td>
        </tr>
        <tr>
            <td>pickup => pick_up_phone_number</td>
            <td>No</td>
            <td>Phone number. Format: +12345678999</td>
        </tr>
        <tr>
            <td>pickup => contacts</td>
            <td>No</td>
            <td>Pickup contacts object</td>
        </tr>
        <tr>
            <td>pickup => contacts</td>
            <td>No</td>
            <td>Pickup contacts object</td>
        </tr>
        <tr>
            <td>pickup => contacts => type</td>
            <td>Yes</td>
            <td>
                Pickup contacts type. Available values:
                <ul>
                    @foreach(\App\Models\Contact::TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>pickup => contacts => first_name</td>
            <td>No</td>
            <td>Pickup contacts first name</td>
        </tr>
        <tr>
            <td>pickup => contacts => last_name</td>
            <td>No</td>
            <td>Pickup contacts last name</td>
        </tr>
        <tr>
            <td>pickup => contacts => notification_type</td>
            <td>Yes</td>
            <td>
                Pickup contacts notification type. Available values:
                <ul>
                    @foreach(\App\Models\Contact::NOTIFICATION_TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>pickup => contacts => phone_number</td>
            <td>Yes</td>
            <td>Phone contact phone number. Format: +12345678999</td>
        </tr>
        <tr>
            <td>pickup => contacts => email</td>
            <td>Yes</td>
            <td>Pickup contacts email address</td>
        </tr>
        <tr>
            <td>dropoff</td>
            <td>No</td>
            <td>Pickup object</td>
        </tr>
        <tr>
            <td>dropoff => address</td>
            <td>No</td>
            <td>Dropoff address object</td>
        </tr>
        <tr>
            <td>dropoff => address => type</td>
            <td>Yes</td>
            <td>
                Dropoff address type. Available values:
                <ul>
                    @foreach(\App\Models\Address::TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>dropoff => address => name</td>
            <td>No</td>
            <td>Dropoff address name</td>
        </tr>
        <tr>
            <td>dropoff => address => address_line1</td>
            <td>No</td>
            <td>Dropoff address line 1</td>
        </tr>
        <tr>
            <td>dropoff => address => address_line2</td>
            <td>Yes</td>
            <td>Dropoff address line 2</td>
        </tr>
        <tr>
            <td>dropoff => address => unit_number</td>
            <td>Yes</td>
            <td>Dropoff address unit number</td>
        </tr>
        <tr>
            <td>dropoff => address => buzzer_code</td>
            <td>Yes</td>
            <td>Dropoff address buzzer code</td>
        </tr>
        <tr>
            <td>dropoff => address => location</td>
            <td>Yes</td>
            <td>Dropoff address location</td>
        </tr>
        <tr>
            <td>dropoff => address => landmark</td>
            <td>Yes</td>
            <td>Dropoff address landmark</td>
        </tr>
        <tr>
            <td>dropoff => address => city</td>
            <td>No</td>
            <td>Dropoff address city</td>
        </tr>
        <tr>
            <td>dropoff => address => state_province</td>
            <td>No</td>
            <td>Dropoff address state/province ISO code</td>
        </tr>
        <tr>
            <td>dropoff => address => country</td>
            <td>No</td>
            <td>Dropoff address country ISO code</td>
        </tr>
        <tr>
            <td>dropoff => address => postal_zip_code</td>
            <td>No</td>
            <td>Dropoff address postal code</td>
        </tr>
        <tr>
            <td>dropoff => consignee_phone_number</td>
            <td>No</td>
            <td>Phone number. Format: +12345678999</td>
        </tr>
        <tr>
            <td>dropoff => consignee_email</td>
            <td>Yes</td>
            <td>Dropoff email address</td>
        </tr>
        <tr>
            <td>dropoff => consignee_first_name</td>
            <td>No</td>
            <td>Consignee first name</td>
        </tr>
        <tr>
            <td>dropoff => consignee_last_name</td>
            <td>Yes</td>
            <td>Consignee last name</td>
        </tr>
        <tr>
            <td>dropoff => contacts</td>
            <td>No</td>
            <td>Dropoff contacts object</td>
        </tr>
        <tr>
            <td>dropoff => contacts => type</td>
            <td>Yes</td>
            <td>
                Dropoff contacts type. Available values:
                <ul>
                    @foreach(\App\Models\Contact::TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>dropoff => contacts => first_name</td>
            <td>No</td>
            <td>Dropoff contacts first name</td>
        </tr>
        <tr>
            <td>dropoff => contacts => last_name</td>
            <td>No</td>
            <td>Dropoff contacts last name</td>
        </tr>
        <tr>
            <td>dropoff => contacts => notification_type</td>
            <td>Yes</td>
            <td>
                Dropoff contacts notification type. Available values:
                <ul>
                    @foreach(\App\Models\Contact::NOTIFICATION_TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>dropoff => contacts => phone_number</td>
            <td>Yes</td>
            <td>Phone contact phone number. Format: +12345678999</td>
        </tr>
        <tr>
            <td>dropoff => contacts => email</td>
            <td>Yes</td>
            <td>Dropoff contacts email address</td>
        </tr>
        <tr>
            <td>packages</td>
            <td>No</td>
            <td>Packages object</td>
        </tr>
        <tr>
            <td>packages => order_number</td>
            <td>Yes</td>
            <td>Packages order number</td>
        </tr>
        <tr>
            <td>packages => name</td>
            <td>No</td>
            <td>Packages name</td>
        </tr>
        <tr>
            <td>packages => description</td>
            <td>Yes</td>
            <td>Packages description</td>
        </tr>
        <tr>
            <td>packages => tracking_number</td>
            <td>Yes</td>
            <td>Packages tracking number</td>
        </tr>
        <tr>
            <td>packages => value</td>
            <td>No</td>
            <td>Packages price</td>
        </tr>
        <tr>
            <td>packages => value_currency</td>
            <td>No</td>
            <td>
                Packages value currency.
                <ul>
                    @foreach(\App\Models\Package::CURRENCY as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>packages => weight</td>
            <td>No</td>
            <td>Packages weight</td>
        </tr>
        <tr>
            <td>packages => weight_uom</td>
            <td>No</td>
            <td>
                Packages weight unit of measure. Available values:
                <ul>
                    @foreach(\App\Models\Package::WEIGHT as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>packages => dimensions</td>
            <td>No</td>
            <td>Packages dimensions object</td>
        </tr>
        <tr>
            <td>packages => dimensions => length</td>
            <td>No</td>
            <td>Packages length</td>
        </tr>
        <tr>
            <td>packages => dimensions => width</td>
            <td>No</td>
            <td>Packages width</td>
        </tr>
        <tr>
            <td>packages => dimensions => height</td>
            <td>No</td>
            <td>Packages height</td>
        </tr>
        <tr>
            <td>packages => dimensions => uom</td>
            <td>No</td>
            <td>
                Packages dimensions unit of measure. Available values:
                <ul>
                    @foreach(\App\Models\Package::DIMENSION as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>packages => special_instructions</td>
            <td>Yes</td>
            <td>Packages special instruction object</td>
        </tr>
        <tr>
            <td>packages => special_instructions => fragile</td>
            <td>Yes</td>
            <td>Is package fragile? Boolean</td>
        </tr>
        <tr>
            <td>packages => special_instructions => hazardous</td>
            <td>Yes</td>
            <td>Is package hazardous? Boolean</td>
        </tr>
        <tr>
            <td>packages => special_instructions => stackable</td>
            <td>Yes</td>
            <td>Is package stackable? Boolean</td>
        </tr>
        <tr>
            <td>special_instructions</td>
            <td>Yes</td>
            <td>Special instructions details</td>
        </tr>
        <tr>
            <td>ready_for_pickup</td>
            <td>No</td>
            <td>Ready for Pickup. 1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>reattempt</td>
            <td>No</td>
            <td>Reattempt option. 1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>esignature</td>
            <td>No</td>
            <td>E-signature option. 1 - Yes, 0 - No</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('delivery.create_consolidated_deliveries', false),
        'method' => 'post',
        'id' => 'consolidated-delivery-create-form',
        'form' => [
            'access_token' => ['text'],
            'delivery_windows[0][start_datetime]' => ['text'],
            'delivery_windows[0][end_datetime]' => ['text'],
            'speed_service' => ['text'],
            'pickup[store_id]' => ['text'],
            'pickup[address][type]' => ['text'],
            'pickup[address][name]' => ['text'],
            'pickup[address][address_line1]' => ['text'],
            'pickup[address][address_line2]' => ['text'],
            'pickup[address][location]' => ['text'],
            'pickup[address][landmark]' => ['text'],
            'pickup[address][city]' => ['text'],
            'pickup[address][state_province]' => ['text'],
            'pickup[address][country]' => ['text'],
            'pickup[address][postal_zip_code]' => ['text'],
            'pickup[pick_up_phone_number]' => ['text'],
            'pickup[contacts][0][type]' => ['text'],
            'pickup[contacts][0][first_name]' => ['text'],
            'pickup[contacts][0][last_name]' => ['text'],
            'pickup[contacts][0][notification_type]' => ['text'],
            'pickup[contacts][0][phone_number]' => ['text'],
            'pickup[contacts][0][email]' => ['text'],
            'dropoff[address][type]' => ['text'],
            'dropoff[address][name]' => ['text'],
            'dropoff[address][address_line1]' => ['text'],
            'dropoff[address][address_line2]' => ['text'],
            'dropoff[address][unit_number]' => ['text'],
            'dropoff[address][buzzer_code]' => ['text'],
            'dropoff[address][location]' => ['text'],
            'dropoff[address][landmark]' => ['text'],
            'dropoff[address][city]' => ['text'],
            'dropoff[address][state_province]' => ['text'],
            'dropoff[address][country]' => ['text'],
            'dropoff[address][postal_zip_code]' => ['text'],
            'dropoff[consignee_phone_number]' => ['text'],
            'dropoff[consignee_email]' => ['text'],
            'dropoff[consignee_first_name]' => ['text'],
            'dropoff[consignee_last_name]' => ['text'],
            'dropoff[contacts][0][type]' => ['text'],
            'dropoff[contacts][0][first_name]' => ['text'],
            'dropoff[contacts][0][last_name]' => ['text'],
            'dropoff[contacts][0][notification_type]' => ['text'],
            'dropoff[contacts][0][phone_number]' => ['text'],
            'dropoff[contacts][0][email]' => ['text'],
            'packages[0][order_number]' => ['text'],
            'packages[0][name]' => ['text'],
            'packages[0][description]' => ['text'],
            'packages[0][tracking_number]' => ['text'],
            'packages[0][value]' => ['text'],
            'packages[0][value_currency]' => ['text'],
            'packages[0][weight]' => ['text'],
            'packages[0][weight_uom]' => ['text'],
            'packages[0][dimensions][length]' => ['text'],
            'packages[0][dimensions][width]' => ['text'],
            'packages[0][dimensions][height]' => ['text'],
            'packages[0][dimensions][uom]' => ['text'],
            'packages[0][special_instructions][fragile]' => ['text'],
            'packages[0][special_instructions][hazardous]' => ['text'],
            'packages[0][special_instructions][stackable]' => ['text'],
            'special_instructions' => ['text'],
            'ready_for_pickup' => ['text'],
            'reattempt' => ['text'],
            'esignature' => ['text'],
        ],]
    )

    <h2 id='delivery-update'>Update Delivery</h2>
    <blockquote>
        <p>Successful response same as <a href="#delivery-create">Delivery Create</a></p>
    </blockquote>

    <p><code class="prettyprint">PUT {{ env('APP_URL').route('deliveries.update_delivery', ['delivery_id' => '|delivery_id|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('deliveries.update_delivery', ['delivery_id' => '|delivery_id|'], false),
        'method' => 'put',
        'id' => 'delivery-update-form',
        'form' => [
            'access_token' => ['text'],
            'delivery_date' => ['text'],
            'delivery_windows[0][start_datetime]' => ['text'],
            'delivery_windows[0][end_datetime]' => ['text'],
            'speed_service' => ['text'],
            'pickup[store_id]' => ['text'],
            'pickup[address][name]' => ['text'],
            'pickup[address][address_line1]' => ['text'],
            'pickup[address][address_line2]' => ['text'],
            'pickup[address][location]' => ['text'],
            'pickup[address][landmark]' => ['text'],
            'pickup[address][city]' => ['text'],
            'pickup[address][state_province]' => ['text'],
            'pickup[address][postal_zip_code]' => ['text'],
            'pickup[pick_up_phone_number]' => ['text'],
            'dropoff[address][name]' => ['text'],
            'dropoff[address][address_line1]' => ['text'],
            'dropoff[address][address_line2]' => ['text'],
            'dropoff[address][location]' => ['text'],
            'dropoff[address][landmark]' => ['text'],
            'dropoff[address][unit_number]' => ['text'],
            'dropoff[address][buzzer_code]' => ['text'],
            'dropoff[address][city]' => ['text'],
            'dropoff[address][state_province]' => ['text'],
            'dropoff[address][postal_zip_code]' => ['text'],
            'dropoff[consignee_phone_number]' => ['text'],
            'dropoff[consignee_email]' => ['text'],
            'dropoff[consignee_first_name]' => ['text'],
            'dropoff[consignee_last_name]' => ['text'],
            'special_instructions' => ['text'],
            'ready_for_pickup' => ['text'],
        ],
        'add_url_parameters' => ['delivery_id']]
    )

    <h2 id='bulk-update-ready-for-pickup'>Bulk Update Ready for Pickup</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "deliveries": [
            {
                "id": 71,
                "delivery_id": "56592925",
                "ready_for_pickup": 1,
                "delivery_date": "2022-09-09T00:00:00.000000Z"
            },
            {
                "id": 66,
                "delivery_id": "15103028",
                "ready_for_pickup": 1,
                "delivery_date": "2022-09-09T00:00:00.000000Z"
            }
        ]
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">PUT {{ env('APP_URL').route('deliveries.bulk_ready_for_pickup', [], false) }}</code></p>

    <h3 id="bulk-update-ready-for-pickup-parameters">Query Parameters</h3>
    <table>
        <thead>
        <tr>
            <td>Parameter</td>
            <td>Optional?</td>
            <td>Description</td>
        </tr>
        </thead>
        <tbody>
            <tr>
                <td>deliveries</td>
                <td>No</td>
                <td>Delivery object</td>
            </tr>
            <tr>
                <td>deliveries =></td>
                <td>No</td>
                <td>Delivery IDs</td>
            </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('deliveries.bulk_ready_for_pickup', [], false),
        'method' => 'put',
        'id' => 'bulk-update-ready-for-pickup-form',
        'form' => [
            'access_token' => ['text'],
            'deliveries[0]' => ['text'],
        ]]
    )

    <h2 id='delivery-cancel'>Cancel Delivery</h2>
    <blockquote>
        <p>Successful response same as <a href="#delivery-create">Delivery Create</a></p>
    </blockquote>

    <p><code class="prettyprint">DEL {{ env('APP_URL').route('deliveries.cancel_delivery', ['delivery_id' => '|delivery_id|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('deliveries.cancel_delivery', ['delivery_id' => '|delivery_id|'], false),
        'method' => 'delete',
        'id' => 'delivery-cancel-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['delivery_id']]
    )

    <h2 id='get-delivery'>Get Delivery</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "delivery_id": "PPSD48225132",
        "type": "PP",
        "distance": 200,
        "pick_up_phone_number": "+16132522610",
        "consignee_phone_number": "+16132522618",
        "consignee_email": "consignee@example.com",
        "consignee_first_name": "Test",
        "consignee_last_name": "Tester",
        "speed_service": "SAME_DAY",
        "delivery_date": "2022-04-15",
        "special_instructions": "cash on delivery!",
        "ready_for_pickup": 1,
        "created_at": "2022-04-13T13:47:50.000000Z",
        "price": 40,
        "delivery_windows": [
            {
                "id": 385,
                "start_datetime": "2022-04-08 15:00:00",
                "end_datetime": "2022-04-08 18:30:00"
            }
        ],
        "pickup_address": {
            "id": 751,
            "type": "BUSINESS",
            "name": "Pianno Pianno",
            "line1": "1579 Carronbridge Circle",
            "line2": "Kanata",
            "unit_number": null,
            "buzzer_code": null,
            "location": "Front door",
            "landmark": "Beside tree",
            "address_type": null,
            "city": "Ottawa",
            "postal_code": "K2M",
            "province_state_id": 60,
            "country_id": 2,
            "created_at": "2022-04-08T07:17:07.000000Z",
            "updated_at": "2022-04-08T07:17:07.000000Z"
        },
        "pickup_contacts": [
            {
                "id": 1623,
                "type": "BUSINESS",
                "delivery_contact_type": "pickup",
                "name": null,
                "email": "shipping@company.com",
                "phone_number": "+18779876543",
                "notification_type": "EMAIL"
            },
            {
                "id": 1624,
                "type": "PERSON",
                "delivery_contact_type": "pickup",
                "name": null,
                "email": "jdoe123@company.com",
                "phone_number": "+18771231212",
                "notification_type": "SMS"
            }
        ],
        "dropoff_address": {
            "id": 752,
            "type": "BUSINESS",
            "name": "Freshco",
            "line1": "1575 Carronbridge Circle",
            "line2": "Ottawa, Ontario",
            "unit_number": null,
            "buzzer_code": null,
            "location": "Backdoor Entrance",
            "landmark": "Beside garbage bins",
            "address_type": null,
            "city": "Ottawa",
            "postal_code": "K2M",
            "province_state_id": 60,
            "country_id": 2,
            "created_at": "2022-04-08T07:17:07.000000Z",
            "updated_at": "2022-04-08T07:17:07.000000Z"
        },
        "dropoff_contacts": [
            {
                "id": 1625,
                "type": "BUSINESS",
                "delivery_contact_type": "dropoff",
                "name": null,
                "email": "shipping@company.com",
                "phone_number": "+18779876543",
                "notification_type": "SMS"
            },
            {
                "id": 1626,
                "type": "PERSON",
                "delivery_contact_type": "dropoff",
                "name": null,
                "email": "jdoe123@company.com",
                "phone_number": "+18771231212",
                "notification_type": "NONE"
            }
        ],
        "status": {
            "status": "Order Locked For Routing",
            "status_code": "ORDER_LOCKED"
        },
        "packages": [
            {
                "id": 419,
                "description": "Propane Grill",
                "name": "Spirit II E-92",
                "value": "100.00",
                "value_currency": "USD",
                "weight": "10.00",
                "weight_uom": "LBS",
                "length": "25.00",
                "height": "25.00",
                "width": "25.00",
                "dimension_uoms": "IN",
                "size": "small",
                "order_number": "WP2333535",
                "tracking_number": "67024022275471",
                "label_link": null,
                "group": null,
                "esign": 0,
                "special_instructions": [
                    "FRAGILE",
                    "HAZARDOUS",
                    "STACKABLE"
                ],
                "status": {
                    "package_id": 419,
                    "delivery_status": "Damaged at Pickup",
                    "delivery_status_codes": "DELIVERED",
                    "delivery_status_description": "Order ORD_100 is confirmed",
                    "delivery_status_received_at": "2022-01-25 20:41:00",
                    "last_updated_at": "2022-01-28 07:01:35",
                    "comments": "any special comment",
                    "expected_delivery_date": "2022-01-25 20:41:00",
                    "estimated_delivery_date": "2022-01-25 20:41:00",
                    "received_by": "Tester Test",
                    "relation": "test",
                    "epod": "http://test.com",
                    "signature": "http://test.com",
                    "customer_name": "John Smith"
                }
            }
        ]
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('deliveries.get_delivery', ['delivery_id' => '|delivery_id|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('deliveries.get_delivery', ['delivery_id' => '|delivery_id|'], false),
        'method' => 'get',
        'id' => 'get-delivery-statuses-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['delivery_id']]
    )

    <h2 id='list-deliveries'>List Deliveries</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "per_page": 20,
        "current_page": 1,
        "last_page": 1,
        "items": [
            "{List of Delivery Responses}"
        ]
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('deliveries.list_deliveries', [], false) }}</code></p>

    <h3 id="list-deliveries-parameters">Query Parameters</h3>
    <table>
        <thead>
        <tr>
            <td>Parameter</td>
            <td>Optional?</td>
            <td>Description</td>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>search</td>
            <td>Yes</td>
            <td>Search term</td>
        </tr>
        <tr>
            <td>status</td>
            <td>Yes</td>
            <td>
                Status filter. Available values:
                <ul>
                    @foreach(\App\Models\DeliveryStatus::WEBHOOK_STATUSES as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>ready_for_pickup</td>
            <td>Yes</td>
            <td>Ready for pickup filter. 1 - enabled, 0 - disabled</td>
        </tr>
        <tr>
            <td>created_at_from</td>
            <td>Yes</td>
            <td>Delivery create date filter. Required with created_at_to</td>
        </tr>
        <tr>
            <td>created_at_to</td>
            <td>Yes</td>
            <td>Delivery create date filter. Required with created_at_from</td>
        </tr>
        <tr>
            <td>delivery_date_from</td>
            <td>Yes</td>
            <td>Delivery date filter. Required with delivery_date_to</td>
        </tr>
        <tr>
            <td>delivery_date_to</td>
            <td>Yes</td>
            <td>Delivery date filter. Required with delivery_date_from</td>
        </tr>
        <tr>
            <td>page</td>
            <td>Yes</td>
            <td>Page number for pagination</td>
        </tr>
        <tr>
            <td>per_page</td>
            <td>Yes</td>
            <td>Amount of records per page</td>
        </tr>
        <tr>
            <td>sort_by</td>
            <td>Yes</td>
            <td>
                Sorting by. Available values:
                <ul>
                    <li>id</li>
                    <li>delivery_date</li>
                    <li>created_at</li>
                </ul>
            </td>
        </tr>
        <tr>
            <td>sort_order</td>
            <td>Yes</td>
            <td>Sorting order. Available values: asc, desc</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('deliveries.list_deliveries', [], false),
        'method' => 'get',
        'id' => 'list-deliveries-form',
        'form' => [
            'access_token' => ['text'],
            'search' => ['text'],
            'status' => ['text'],
            'ready_for_pickup' => ['text'],
            'created_at_from' => ['text'],
            'created_at_to' => ['text'],
            'delivery_date_from' => ['text'],
            'delivery_date_to' => ['text'],
            'page' => ['text'],
            'per_page' => ['text'],
            'sort_by' => ['text'],
            'sort_order' => ['text'],
        ]]
    )

    <h2 id='get-delivery-labels'>Get Delivery Labels</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "delivery_id": "a780ffd8-7925-4911-8844-8a8a1d4d3b1d",
        "labels": [
            {
                "tracking_number": "PP-SD-GFR-20220218-Umtshv-a7",
                "label_url": "http://test"
            }
        ]
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('deliveries.list_deliveries_labels', ['delivery_id' => '|delivery_id|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('deliveries.list_deliveries_labels', ['delivery_id' => '|delivery_id|'], false),
        'method' => 'get',
        'id' => 'get-delivery-labels-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['delivery_id']]
    )

    <h2 id='get-delivery-label'>Get Single Delivery Labels</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "delivery_id": "a780ffd8-7925-4911-8844-8a8a1d4d3b1d",
        "tracking_number": "PP-SD-GFR-20220218-Umtshv-a7",
        "label_url": "http://test"
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('deliveries.get_delivery_label', ['delivery_id' => '|delivery_id|', 'tracking_number' => '|tracking_number|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('deliveries.get_delivery_label', ['delivery_id' => '|delivery_id|', 'tracking_number' => '|tracking_number|'], false),
        'method' => 'get',
        'id' => 'get-delivery-label-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['delivery_id', 'tracking_number']
        ]
    )

    <h2 id='get-pods'>Get Proof of Deliveries</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "delivery_id": "a780ffd8-7925-4911-8844-8a8a1d4d3b1d",
        "pods": [
            {
                "created_at": "2022-06-14T06:36:52.000000Z",
                "delivery_status_code": "PICKUP_SUCCESS",
                "approver_name": "john smith",
                "url": "https://dummyimage.com/600x400/cccccc/000000.jpg&text=POD"
            },
            {
                "created_at": "2022-06-14T06:36:52.000000Z",
                "delivery_status_code": "PICKUP_SUCCESS",
                "approver_name": "john smith",
                "url": "https://dummyimage.com/600x400/cccccc/000000.jpg&text=POD"
            }
        ]
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('deliveries.list_pods', ['delivery_id' => '|delivery_id|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('deliveries.list_pods', ['delivery_id' => '|delivery_id|'], false),
        'method' => 'get',
        'id' => 'get-pods-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['delivery_id']]
    )

    <h2 id='get-delivery-updates'>Get Delivery Updates</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "statuses": [
            {
                "status": "DELIVERY_SUCCESS",
                "status_ui": "Delivery Success",
                "date": "2022-04-18 18:33:54",
                "pod": [
                    "https://dummyimage.com/600x400/cccccc/000000.jpg&text=POD",
                    "https://dummyimage.com/600x400/cccccc/000000.jpg&text=POD"
                ],
                "order_number": "WP23335297"
            },
            {
                "status": "ORDER_CONFIRMED",
                "status_ui": "Order Confirmed",
                "date": "2022-02-20 10:10:10",
                "pod": null,
                "order_number": "WP23335297"
            },
            {
                "status": "RVP_PICKUP_FAIL",
                "date": "2022-01-25 20:41:00",
                "pod": [
                    "http://test.com"
                ],
                "order_number": "WP23335297"
            }
        ]
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('deliveries.list_updates', ['delivery_id' => '|delivery_id|', 'tracking_number' => '|tracking_number|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('deliveries.list_updates', ['delivery_id' => '|delivery_id|', 'tracking_number' => '|tracking_number|'], false),
        'method' => 'get',
        'id' => 'get-delivery-updates-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['delivery_id', 'tracking_number']
        ]
    )

    <h2 id='get-delivery-status'>Get Delivery Status</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "order_number": "GFRAUT988",
        "tracking_number": "PPND80888101403931",
        "weight": "10.05",
        "weight_uom": "LBS",
        "status": {
            "delivery_status": "Item Picked",
            "delivery_status_codes": "ITEM_PICKED",
            "delivery_status_description": "Loading is completed for the Item and Driver marked Pickup Success",
            "delivery_status_received_at": "2022-06-09T14:07:25.000000Z",
            "expected_delivery_date": "2022-06-10T12:00:00.000000Z",
            "estimated_delivery_date": null
        },
        "history": [
            {
                "status": "ORDER_CONFIRMED",
                "status_ui": "Order Created",
                "date": "2022-07-13T12:43:24.000000Z"
            },
            {
                "status": "ORDER_ASSIGNED_TO_DRIVER",
                "status_ui": "Assigned",
                "date": "2022-06-09T14:05:53.000000Z"
            }
        ],
        "delivery": {
            "dropoff_address": {
                "city": "North York",
                "province_state_code": "CA-ON",
                "province_state_name": "Ontario"
            },
            "status": {
                "status": "Order Created",
                "status_code": "ORDER_CONFIRMED",
                "status_received_at": "2022-07-13T12:43:24.000000Z",
                "last_updated_at": "2022-07-13T12:43:24.000000Z",
                "created_at": "2022-07-13T17:43:24.000000Z",
                "updated_at": "2022-07-13T17:43:24.000000Z"
            }
        }
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('deliveries.get_delivery_status', ['tracking_number' => '|tracking_number|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('deliveries.get_delivery_status', ['tracking_number' => '|tracking_number|'], false),
        'method' => 'get',
        'id' => 'get-delivery-status-form',
        'form' => [
        ],
        'add_url_parameters' => ['tracking_number']
        ]
    )

    <h2 id='print-labels'>Print Labels</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
"Success"
        </code>
    </pre>

    <p><code class="prettyprint">POST {{ env('APP_URL').route('deliveries.print_labels', ['delivery_id' => '|delivery_id|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('deliveries.print_labels', ['delivery_id' => '|delivery_id|'], false),
        'method' => 'post',
        'id' => 'print-labels-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['delivery_id']]
    )

    <h2 id='check-if-editable'>Check if able to Edit/Cancel</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
"Success"
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('deliveries.check_if_editable', ['delivery_id' => '|delivery_id|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('deliveries.check_if_editable', ['delivery_id' => '|delivery_id|'], false),
        'method' => 'get',
        'id' => 'check-if-editable-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['delivery_id']]
    )
