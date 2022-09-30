<div class="horizontal-line"></div>
<h1 id='reports'>Reports</h1>
    <h2 id='p2-finance'>Piano Piano Finance</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "file_path": "http://127.0.0.1:8000/storage/p2_finance_report_1655967857.csv"
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('report.p2_finance', [], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('report.p2_finance', [], false),
        'method' => 'get',
        'id' => 'p2-finance-form',
        'form' => [
            'access_token' => ['text'],
            'date_start' => ['text'],
            'date_end' => ['text'],
        ]]
    )

    <h2 id='customer-charge-driver-pay-report'>Customer Charge and Driver Pay Billing Report</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "file_path": "http://127.0.0.1:8000/storage/customer_charge_driver_pay_report_1658991399.csv"
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('report.customer_charge_and_driver_pay', [], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('report.customer_charge_and_driver_pay', [], false),
        'method' => 'get',
        'id' => 'customer-charge-driver-pay-report-form',
        'form' => [
            'access_token' => ['text'],
            'date_start' => ['text'],
            'date_end' => ['text'],
        ]]
    )

    <h2 id='driver-pay-based-on-job-planned-and-completed-report'>Driver pay report based on Job planned and completed</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "file_path": "http://127.0.0.1:8000/storage/driver_pay_based_on_job_planned_and_completed_1659074482.csv"
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('report.driver_pay_based_on_job_planned_and_completed', [], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('report.driver_pay_based_on_job_planned_and_completed', [], false),
        'method' => 'get',
        'id' => 'driver-pay-based-on-job-planned-and-completed-report-form',
        'form' => [
            'access_token' => ['text'],
        ]]
    )

    <h2 id='customer-price-report-package-level-report'>Customer price report package level</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "file_path": "http://127.0.0.1:8000/storage/customer_price_report_package_level_1659074482.csv"
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('report.customer_price_report_package_level', [], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('report.customer_price_report_package_level', [], false),
        'method' => 'get',
        'id' => 'customer-price-report-package-level-report-form',
        'form' => [
            'access_token' => ['text'],
        ]]
    )

    <h2 id='route-summary-report'>Route Summary</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "file_path": "http://127.0.0.1:8000/storage/route_summary_1659418714.csv"
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('report.route_summary', [], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('report.route_summary', [], false),
        'method' => 'get',
        'id' => 'route-summary-report-form',
        'form' => [
            'access_token' => ['text'],
            'route_id' => ['text'],
        ]]
    )
