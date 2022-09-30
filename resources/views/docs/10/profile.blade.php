<div class="horizontal-line"></div>
<h1 id='profile'>Profile</h1>
    <h2 id='get-profile'>Get Profile</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "id": 1,
        "account_id": 1,
        "first_name": "Test User",
        "last_name": null,
        "email": "test@test.com",
        "phone_number": null,
        "preferred_uom": "imperial",
        "preferred_currency": "CAD",
        "preferred_language": "en",
        "created_at": "2022-05-30T16:51:50.000000Z",
        "updated_at": "2022-06-01T12:26:18.000000Z"
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('profile.get', [], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('profile.get', [], false),
        'method' => 'get',
        'id' => 'get-profile-form',
        'form' => [
            'access_token' => ['text'],
        ]]
    )

    <h2 id='update-password'>Update Password</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "message": "Success"
}
        </code>
    </pre>

    <p><code class="prettyprint">PUT {{ env('APP_URL').route('password.update', [], false) }}</code></p>

    <h3 id="update-password-parameters">Query Parameters</h3>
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
            <td>current_password</td>
            <td>No</td>
            <td>Current password</td>
        </tr>
        <tr>
            <td>new_password</td>
            <td>No</td>
            <td>New password</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('password.update', [], false),
        'method' => 'put',
        'id' => 'update-password-form',
        'form' => [
            'access_token' => ['text'],
            'current_password' => ['text'],
            'new_password' => ['text'],
        ]]
    )

    <h2 id='get-notification-preferences'>Get Notification Preferences</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "customer_email": 1,
        "customer_sms": 1,
        "customer_voice": 0,
        "customer_account": 0,
        "customer_marketing": 0,
        "consignee_email": 1,
        "consignee_sms": 1,
        "consignee_voice": 0,
        "created_at": "2022-06-01T16:30:52.000000Z",
        "updated_at": "2022-06-01T16:30:52.000000Z"
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('profile.get_notification_preferences', [], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('profile.get_notification_preferences', [], false),
        'method' => 'get',
        'id' => 'get-notification-preferences-form',
        'form' => [
            'access_token' => ['text'],
        ]]
    )

    <h2 id='update-notification-preferences'>Update Notification Preferences</h2>
    <blockquote>
        <p>Successful response is the same as <a href="#gget-notification-preferences">Get Notification Preferences</a></p>
    </blockquote>

    <p><code class="prettyprint">PUT {{ env('APP_URL').route('profile.update_notification_preferences', [], false) }}</code></p>

    <h3 id="update-notification-preferences-parameters">Query Parameters</h3>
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
            <td>customer_email</td>
            <td>Yes</td>
            <td>The customer’s email notification preferences</td>
        </tr>
        <tr>
            <td>customer_sms</td>
            <td>Yes</td>
            <td>The customer’s SMS notification preferences</td>
        </tr>
        <tr>
            <td>customer_voice</td>
            <td>Yes</td>
            <td>The customer’s voice notification preferences</td>
        </tr>
        <tr>
            <td>customer_account</td>
            <td>Yes</td>
            <td>The customer’s account update notification preferences</td>
        </tr>
        <tr>
            <td>customer_marketing</td>
            <td>Yes</td>
            <td>The customer’s marketing notification preferences</td>
        </tr>
        <tr>
            <td>consignee_email</td>
            <td>Yes</td>
            <td>The consignee’s email notification preferences</td>
        </tr>
        <tr>
            <td>consignee_sms</td>
            <td>Yes</td>
            <td>The consignee’s SMS notification preferences</td>
        </tr>
        <tr>
            <td>consignee_voice</td>
            <td>Yes</td>
            <td>The consignee’s voice notification preferences</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('profile.update_notification_preferences', [], false),
        'method' => 'put',
        'id' => 'update-notification-preferences-form',
        'form' => [
            'access_token' => ['text'],
            'customer_email' => ['text'],
            'customer_sms' => ['text'],
            'customer_voice' => ['text'],
            'customer_account' => ['text'],
            'customer_marketing' => ['text'],
            'consignee_email' => ['text'],
            'consignee_sms' => ['text'],
            'consignee_voice' => ['text'],
        ]]
    )

    <h2 id='list-speed-services'>List Speed Services</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": [
        {
            "delivery_speed": "EXPRESS",
            "hours": 3,
            "p2p_cut_off": null,
            "consolidated_cut_off": null
        },
        {
            "delivery_speed": "SAME_DAY",
            "hours": 12,
            "p2p_cut_off": null,
            "consolidated_cut_off": "16:00:00"
        },
        {
            "delivery_speed": "NEXT_DAY",
            "hours": 24,
            "p2p_cut_off": "23:00:00",
            "consolidated_cut_off": "23:00:00"
        },
        {
            "delivery_speed": "TWO_DAYS",
            "hours": 72,
            "p2p_cut_off": null,
            "consolidated_cut_off": null
        },
        {
            "delivery_speed": "SCHEDULED",
            "hours": null,
            "p2p_cut_off": null,
            "consolidated_cut_off": null
        }
    ]
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('profile.list_speed_services', [], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('profile.list_speed_services', [], false),
        'method' => 'get',
        'id' => 'profile-list-speed-services-form',
        'form' => [
            'access_token' => ['text'],
        ]]
    )

    <h2 id='get-enterprise-settings'>Get Enterprise Settings</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "no_of_reattempts": 2,
        "same_day_reattempts": 1,
        "next_day_reattempts": 1,
        "reattempts_interval": 3,
        "esign": 1,
        "auto_ready_for_pickup": 1,
        "created_at": "2022-07-18T13:01:08.000000Z",
        "updated_at": "2022-07-18T13:10:42.000000Z"
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('profile.get_enterprise_settings', [], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('profile.get_enterprise_settings', [], false),
        'method' => 'get',
        'id' => 'get-enterprise-settings-form',
        'form' => [
            'access_token' => ['text'],
        ]]
    )

    <h2 id='update-enterprise-settings'>Update Enterprise Settings</h2>
    <blockquote>
        <p>Successful response is the same as <a href="#get-enterprise-settings">Get Enterprise Settings</a></p>
    </blockquote>

    <p><code class="prettyprint">PUT {{ env('APP_URL').route('profile.update_enterprise_settings', [], false) }}</code></p>

    <h3 id="update-enterprise-settings-parameters">Query Parameters</h3>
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
            <td>no_of_reattempts</td>
            <td>Yes</td>
            <td>No.of re-attempts allowed</td>
        </tr>
        <tr>
            <td>same_day_reattempts</td>
            <td>Yes</td>
            <td>Same day re-attempts allowed. 1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>next_day_reattempts</td>
            <td>Yes</td>
            <td>Next day re-attempts allowed. 1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>reattempts_interval</td>
            <td>Yes</td>
            <td>Time after which the re-attempt can be allowed. Amount in minutes</td>
        </tr>
        <tr>
            <td>esign</td>
            <td>Yes</td>
            <td>If esignature is allowed. 1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>auto_ready_for_pickup</td>
            <td>Yes</td>
            <td>If automated ready for pickup status is allowed. 1 - Yes, 0 - No</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('profile.update_enterprise_settings', [], false),
        'method' => 'put',
        'id' => 'update-enterprise-settings-form',
        'form' => [
            'access_token' => ['text'],
            'no_of_reattempts' => ['text'],
            'same_day_reattempts' => ['text'],
            'next_day_reattempts' => ['text'],
            'reattempts_interval' => ['text'],
            'esign' => ['text'],
            'auto_ready_for_pickup' => ['text'],
        ]]
    )

    <h2 id='get-order-type-settings'>Get Order Type Settings</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": [
        {
            "type": "PP",
            "created_at": "2022-08-29T14:53:36.000000Z",
            "updated_at": "2022-08-29T14:53:36.000000Z"
        },
        {
            "type": "CD",
            "created_at": "2022-08-29T14:53:36.000000Z",
            "updated_at": "2022-08-29T14:53:36.000000Z"
        }
    ]
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('profile.get_order_type_settings', [], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('profile.get_order_type_settings', [], false),
        'method' => 'get',
        'id' => 'get-order-type-settings-form',
        'form' => [
            'access_token' => ['text'],
        ]]
    )

    <h2 id='create-order-type-settings'>Create Order Type Settings</h2>
    <blockquote>
        <p>Successful response is the same as <a href="#create-order-type-settings">Create Order Type Settings</a></p>
    </blockquote>

    <p><code class="prettyprint">POST {{ env('APP_URL').route('profile.create_order_type_settings', [], false) }}</code></p>

    <h3 id="create-order-type-settings-parameters">Query Parameters</h3>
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
                <td>types</td>
                <td>No</td>
                <td>Order type object</td>
            </tr>
            <tr>
                <td>types =></td>
                <td>No</td>
                <td>Order types. Available values:
                    <ul>
                        @foreach(\App\Models\Delivery::TYPE as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </td>
            </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('profile.create_order_type_settings', [], false),
        'method' => 'post',
        'id' => 'create-order-type-settings-form',
        'form' => [
            'access_token' => ['text'],
            'types[0]' => ['text'],
        ]]
    )

    <h2 id='update-order-type-settings'>Update Order Type Settings</h2>
    <blockquote>
        <p>Successful response is the same as <a href="#get-order-type-settings">Get Order Type Settings</a></p>
    </blockquote>

    <p><code class="prettyprint">PUT {{ env('APP_URL').route('profile.update_order_type_settings', [], false) }}</code></p>

    <h3 id="update-order-type-settings-parameters">Query Parameters</h3>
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
                <td>types</td>
                <td>No</td>
                <td>Order type object</td>
            </tr>
            <tr>
                <td>types =></td>
                <td>No</td>
                <td>Order types. Available values:
                    <ul>
                        @foreach(\App\Models\Delivery::TYPE as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </td>
            </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('profile.update_order_type_settings', [], false),
        'method' => 'put',
        'id' => 'update-order-type-settings-form',
        'form' => [
            'access_token' => ['text'],
            'types[0]' => ['text'],
        ]]
    )
