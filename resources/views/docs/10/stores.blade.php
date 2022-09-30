<div class="horizontal-line"></div>
<h1 id='store'>Store</h1>
    <h2 id='get-store'>Get Store</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "type": "pickup",
        "name": "Test Store",
        "store_id": "TSR898",
        "cut_off": "21:00:00",
        "loading_time": 40,
        "max_vehicles": 3,
        "created_at": "2022-07-19T07:14:03.000000Z",
        "updated_at": "2022-07-19T07:15:10.000000Z",
        "address": {
            "id": 858,
            "type": "BUSINESS",
            "name": "Test Store",
            "line1": "123 Main Street",
            "line2": null,
            "unit_number": null,
            "buzzer_code": "123",
            "location": null,
            "landmark": null,
            "city": "Los Angeles",
            "postal_code": "90132",
            "created_at": "2022-07-19T07:14:03.000000Z",
            "updated_at": "2022-07-19T07:14:03.000000Z",
            "province_state": {
                "id": 5,
                "code": "US-CA",
                "name": "California",
                "country_id": 1
            },
            "country": {
                "id": 1,
                "code": "US",
                "name": "USA"
            }
        },
        "contact": {
            "id": 63,
            "first_name": "Test",
            "last_name": "Test",
            "email": "test@test.com",
            "phone_number": "+11234567890",
            "email_enabled": 0,
            "sms_enabled": 0
        },
        "open_hours": [
            [
                {
                    "id": 241,
                    "start_time": "08:00:00",
                    "end_time": "16:00:00",
                    "pickup_start": null,
                    "pickup_end": null,
                    "day_of_week": "Sun"
                },
                {
                    "id": 242,
                    "start_time": "08:00:00",
                    "end_time": "16:00:00",
                    "pickup_start": null,
                    "pickup_end": null,
                    "day_of_week": "Mon"
                },
                {
                    "id": 243,
                    "start_time": "08:00:00",
                    "end_time": "16:00:00",
                    "pickup_start": null,
                    "pickup_end": null,
                    "day_of_week": "Tue"
                },
                {
                    "id": 244,
                    "start_time": "08:00:00",
                    "end_time": "16:00:00",
                    "pickup_start": null,
                    "pickup_end": null,
                    "day_of_week": "Wed"
                },
                {
                    "id": 245,
                    "start_time": "08:00:00",
                    "end_time": "16:00:00",
                    "pickup_start": null,
                    "pickup_end": null,
                    "day_of_week": "Thu"
                },
                {
                    "id": 246,
                    "start_time": "08:00:00",
                    "end_time": "16:00:00",
                    "pickup_start": null,
                    "pickup_end": null,
                    "day_of_week": "Fri"
                },
                {
                    "id": 247,
                    "start_time": "08:00:00",
                    "end_time": "16:00:00",
                    "pickup_start": null,
                    "pickup_end": null,
                    "day_of_week": "Sat"
                }
            ]
        ]
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('stores.get', ['store_id' => '|store_id|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('stores.get', ['store_id' => '|store_id|'], false),
        'method' => 'get',
        'id' => 'get-store-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['store_id']]
    )

    <h2 id='list-stores'>List Stores</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": [
        "{List if Stores objects}"
    ]
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('stores.list', [], false) }}</code></p>

    <h3 id="list-stores-parameters">Query Parameters</h3>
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
            <td>type</td>
            <td>No</td>
            <td>
                Store type. Available values:
                <ul>
                    @foreach(\App\Models\Store::TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>search</td>
            <td>Yes</td>
            <td>Search term</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('stores.list', [], false),
        'method' => 'get',
        'id' => 'list-stores-form',
        'form' => [
            'access_token' => ['text'],
            'type' => ['text'],
            'search' => ['text'],
        ]]
    )

    <h2 id='create-store'>Add Store</h2>
    <blockquote>
        <p>Successful response is the same as <a href="#get-store">Get Store</a></p>
    </blockquote>

    <p><code class="prettyprint">POST {{ env('APP_URL').route('stores.add', [], false) }}</code></p>

    <h3 id="create-store-parameters">Query Parameters</h3>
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
            <td>type</td>
            <td>No</td>
            <td>
                Store type. Available values:
                <ul>
                    @foreach(\App\Models\Store::TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>store_id</td>
            <td>Yes</td>
            <td>Store id.</td>
        </tr>
        <tr>
            <td>name</td>
            <td>No</td>
            <td>Store name</td>
        </tr>
        <tr>
            <td>cut_off</td>
            <td>Yes</td>
            <td>UTC Cut Off time in 24h format. Example: 21:00</td>
        </tr>
        <tr>
            <td>loading_time</td>
            <td>Yes</td>
            <td>Loading time, amount of minutes</td>
        </tr>
        <tr>
            <td>max_vehicles</td>
            <td>Yes</td>
            <td>Maximum vehicles that can be accommodated at loading area at a time</td>
        </tr>
        <tr>
            <td>open_hours</td>
            <td>No</td>
            <td>List of open hours</td>
        </tr>
        <tr>
            <td>open_hours => start_time</td>
            <td>No</td>
            <td>UTC Start time in 24h format. Example: 12:00</td>
        </tr>
        <tr>
            <td>open_hours => end_time</td>
            <td>No</td>
            <td>UTC End time in 24h format. Example: 12:00</td>
        </tr>
        <tr>
            <td>open_hours => pickup_start</td>
            <td>Yes</td>
            <td>UTC Pickup Start time in 24h format. Example: 12:00</td>
        </tr>
        <tr>
            <td>open_hours => pickup_end</td>
            <td>Yes</td>
            <td>UTC Pickup End time in 24h format. Example: 12:00</td>
        </tr>
        <tr>
            <td>open_hours => day_of_week</td>
            <td>No</td>
            <td>Day of week. Example: Mon, Tue, Wed...</td>
        </tr>
        <tr>
            <td>contact => first_name</td>
            <td>No</td>
            <td>Contact first name</td>
        </tr>
        <tr>
            <td>contact => last_name</td>
            <td>No</td>
            <td>Contact last name</td>
        </tr>
        <tr>
            <td>contact => email</td>
            <td>No</td>
            <td>Contact email address</td>
        </tr>
        <tr>
            <td>contact => phone_number</td>
            <td>No</td>
            <td>Contact phone number</td>
        </tr>
        <tr>
            <td>contact => email_enabled</td>
            <td>No</td>
            <td>Is email notification enabled? 1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>contact => sms_enabled</td>
            <td>No</td>
            <td>Is SMS notification enabled? 1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>address => type</td>
            <td>No</td>
            <td>
                Address type. Available values:
                <ul>
                    @foreach(\App\Models\Address::TYPE as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>address => line1</td>
            <td>No</td>
            <td>Address line 1</td>
        </tr>
        <tr>
            <td>address => line2</td>
            <td>Yes</td>
            <td>Address line 2</td>
        </tr>
        <tr>
            <td>address => unit_number</td>
            <td>Yes</td>
            <td>Address unit number</td>
        </tr>
        <tr>
            <td>address => buzzer_code</td>
            <td>Yes</td>
            <td>Address buzzer code</td>
        </tr>
        <tr>
            <td>address => location</td>
            <td>Yes</td>
            <td>Address location</td>
        </tr>
        <tr>
            <td>address => landmark</td>
            <td>Yes</td>
            <td>Address landmark</td>
        </tr>
        <tr>
            <td>address => city</td>
            <td>No</td>
            <td>Address city</td>
        </tr>
        <tr>
            <td>address => city</td>
            <td>No</td>
            <td>Address city</td>
        </tr>
        <tr>
            <td>address => postal_zip_code</td>
            <td>No</td>
            <td>Address postal code</td>
        </tr>
        <tr>
            <td>address => state_province</td>
            <td>No</td>
            <td>Address state/province ISO code</td>
        </tr>
        <tr>
            <td>address => country</td>
            <td>No</td>
            <td>Address country ISO code</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('stores.add', [], false),
        'method' => 'post',
        'id' => 'create-store-form',
        'form' => [
            'access_token' => ['text'],
            'type' => ['text'],
            'store_id' => ['text'],
            'name' => ['text'],
            'cut_off' => ['text'],
            'loading_time' => ['text'],
            'max_vehicles' => ['text'],
            'open_hours[0][start_time]' => ['text'],
            'open_hours[0][end_time]' => ['text'],
            'open_hours[0][pickup_start]' => ['text'],
            'open_hours[0][pickup_end]' => ['text'],
            'open_hours[0][day_of_week]' => ['text'],
            'open_hours[1][start_time]' => ['text'],
            'open_hours[1][end_time]' => ['text'],
            'open_hours[1][pickup_start]' => ['text'],
            'open_hours[1][pickup_end]' => ['text'],
            'open_hours[1][day_of_week]' => ['text'],
            'contact[first_name]' => ['text'],
            'contact[last_name]' => ['text'],
            'contact[email]' => ['text'],
            'contact[phone_number]' => ['text'],
            'contact[email_enabled]' => ['text'],
            'contact[sms_enabled]' => ['text'],
            'address[type]' => ['text'],
            'address[line1]' => ['text'],
            'address[line2]' => ['text'],
            'address[unit_number]' => ['text'],
            'address[buzzer_code]' => ['text'],
            'address[location]' => ['text'],
            'address[landmark]' => ['text'],
            'address[city]' => ['text'],
            'address[postal_zip_code]' => ['text'],
            'address[state_province]' => ['text'],
            'address[country]' => ['text'],
        ]]
    )

    <h2 id='edit-store'>Edit Store</h2>
    <blockquote>
        <p>Successful response is the same as <a href="#get-store">Get Store</a></p>
    </blockquote>

    <p><code class="prettyprint">PUT {{ env('APP_URL').route('stores.edit', ['store_id' => '|store_id|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('stores.edit', ['store_id' => '|store_id|'], false),
        'method' => 'put',
        'id' => 'edit-store-form',
        'form' => [
            'access_token' => ['text'],
            'type' => ['text'],
            'name' => ['text'],
            'cut_off' => ['text'],
            'loading_time' => ['text'],
            'max_vehicles' => ['text'],
            'open_hours[0][start_time]' => ['text'],
            'open_hours[0][end_time]' => ['text'],
            'open_hours[0][pickup_start]' => ['text'],
            'open_hours[0][pickup_end]' => ['text'],
            'open_hours[0][day_of_week]' => ['text'],
            'open_hours[1][start_time]' => ['text'],
            'open_hours[1][end_time]' => ['text'],
            'open_hours[1][pickup_start]' => ['text'],
            'open_hours[1][pickup_end]' => ['text'],
            'open_hours[1][day_of_week]' => ['text'],
            'contact[first_name]' => ['text'],
            'contact[last_name]' => ['text'],
            'contact[email]' => ['text'],
            'contact[phone_number]' => ['text'],
            'contact[email_enabled]' => ['text'],
            'contact[sms_enabled]' => ['text'],
            'address[type]' => ['text'],
            'address[line1]' => ['text'],
            'address[line2]' => ['text'],
            'address[unit_number]' => ['text'],
            'address[buzzer_code]' => ['text'],
            'address[location]' => ['text'],
            'address[landmark]' => ['text'],
            'address[city]' => ['text'],
            'address[postal_zip_code]' => ['text'],
            'address[state_province]' => ['text'],
            'address[country]' => ['text'],
        ],
        'add_url_parameters' => ['store_id']]
    )

    <h2 id='delete-store'>Delete Store</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
"Success"
        </code>
    </pre>

    <p><code class="prettyprint">DELETE {{ env('APP_URL').route('stores.delete', ['store_id' => '|store_id|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('stores.delete', ['store_id' => '|store_id|'], false),
        'method' => 'delete',
        'id' => 'delete-store-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['store_id']]
    )
