<div class="horizontal-line"></div>
<h1 id='webhook'>Webhook</h1>
    <h2 id='webhook-package-status'>Package Status</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "status": "Success",
    "statusReason": "Package status was saved successfully"
}
        </code>
    </pre>

    <p><code class="prettyprint">POST {{ env('APP_URL').route('webhook.package_status', [], false) }}</code></p>

    <h3 id="webhook-package-status-parameters">Query Parameters</h3>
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
            <td>order_no</td>
            <td>No</td>
            <td>Delivery id</td>
        </tr>
        <tr>
            <td>type</td>
            <td>No</td>
            <td>“tracking“</td>
        </tr>
        <tr>
            <td>value</td>
            <td>No</td>
            <td>Package tracking number</td>
        </tr>
        <tr>
            <td>fareye_status</td>
            <td>Yes</td>
            <td>
                Fareye delivery status. Available values:
                <ul>
                    @foreach(\App\Models\PackageStatus::WEBHOOK_STATUSES as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>status_received_at</td>
            <td>Yes</td>
            <td>Status received at. Date format: Y-m-d H:i:s</td>
        </tr>
        <tr>
            <td>last_updated_at</td>
            <td>Yes</td>
            <td>Package last updated. Date format: Y-m-d H:i:s</td>
        </tr>
        <tr>
            <td>expected_delivery_date</td>
            <td>Yes</td>
            <td>Expected delivery date</td>
        </tr>
        <tr>
            <td>customer_name</td>
            <td>Yes</td>
            <td>Customer name</td>
        </tr>
        <tr>
            <td>fareye_status_code</td>
            <td>No</td>
            <td>
                Fareye delivery status code. Available values:
                <ul>
                    @foreach(array_keys(\App\Models\PackageStatus::WEBHOOK_STATUSES) as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>fareye_status_description</td>
            <td>Yes</td>
            <td>Fareye status description</td>
        </tr>
        <tr>
            <td>comments</td>
            <td>Yes</td>
            <td>Delivery omments</td>
        </tr>
        <tr>
            <td>estimated_delivery_date</td>
            <td>Yes</td>
            <td>Estimated date of delivery</td>
        </tr>
        <tr>
            <td>received_by</td>
            <td>Yes</td>
            <td>Received by date of delivery</td>
        </tr>
        <tr>
            <td>relation</td>
            <td>Yes</td>
            <td>Relation of delivery recipient to consignee</td>
        </tr>
        <tr>
            <td>epod</td>
            <td>Yes</td>
            <td>Electronic Proof of Delivery URL</td>
        </tr>
        <tr>
            <td>signature</td>
            <td>Yes</td>
            <td>Signature of Delivery Recipient URL</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('webhook.package_status', [], false),
        'method' => 'post',
        'id' => 'webhook-package-status-form',
        'form' => [
            'order_no' => ['text'],
            'type' => ['text'],
            'value' => ['text'],
            'fareye_status' => ['text'],
            'status_received_at' => ['text'],
            'last_updated_at' => ['text'],
            'expected_delivery_date' => ['text'],
            'customer_name' => ['text'],
            'fareye_status_code' => ['text'],
            'fareye_status_description' => ['text'],
            'comments' => ['text'],
            'estimated_delivery_date' => ['text'],
            'received_by' => ['text'],
            'relation' => ['text'],
            'epod' => ['text'],
            'signature' => ['text'],
        ],
        'docs_flag' => true
        ]
    )

    <h2 id='webhook-delivery-labels'>Delivery Label</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "status": "Success",
    "statusReason": "Delivery label was saved successfully"
}
        </code>
    </pre>

    <p><code class="prettyprint">POST {{ env('APP_URL').route('webhook.delivery_labels', [], false) }}</code></p>

    <h3 id="webhook-delivery-labels-parameters">Query Parameters</h3>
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
            <td>tracking_number</td>
            <td>No</td>
            <td>Package tracking number</td>
        </tr>
        <tr>
            <td>LabelURL</td>
            <td>No</td>
            <td>Label URL</td>
        </tr>
        <tr>
            <td>order_number</td>
            <td>No</td>
            <td>Delivery id</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('webhook.delivery_labels', [], false),
        'method' => 'post',
        'id' => 'webhook-delivery-labels-form',
        'form' => [
            'tracking_number' => ['text'],
            'LabelURL' => ['text'],
            'order_number' => ['text'],
        ],
        'docs_flag' => true
        ]
    )

    <h2 id='webhook-pod'>Proof of Deliveries</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "status": "Success",
    "statusReason": "Proof of deliveries were saved successfully"
}
        </code>
    </pre>

    <p><code class="prettyprint">POST {{ env('APP_URL').route('webhook.pods', [], false) }}</code></p>

    <h3 id="webhook-pod-parameters">Query Parameters</h3>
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
            <td>order_number</td>
            <td>No</td>
            <td>Delivery id</td>
        </tr>
        <tr>
            <td>order_status</td>
            <td>No</td>
            <td>
                Delivery status code. Available values:
                <ul>
                    @foreach(\App\Models\PackageStatus::WEBHOOK_STATUSES as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>pod</td>
            <td>No</td>
            <td>List of proof of deliveries urls</td>
        </tr>
        <tr>
            <td>approver_name</td>
            <td>Yes</td>
            <td>Approver name</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('webhook.pods', [], false),
        'method' => 'post',
        'id' => 'webhook-pod-form',
        'form' => [
            'order_number' => ['text'],
            'order_status' => ['text'],
            'pod[0]' => ['text'],
            'pod[1]' => ['text'],
            'approver_name' => ['text'],
        ],
        'docs_flag' => true
        ]
    )
