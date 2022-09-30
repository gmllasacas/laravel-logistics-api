<div class="horizontal-line"></div>
<h1 id='misc'>Miscellaneous</h1>
    <h2 id='list-states-provinces'>List States/Provinces</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": [
        {
            "code": "CA-AB",
            "name": "Alberta"
        },
        {
            "code": "CA-BC",
            "name": "British Columbia"
        }
    ]
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('misc.state_provinces', [], false) }}</code></p>

    <h3 id="list-states-provinces-parameters">Query Parameters</h3>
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
            <td>country_code</td>
            <td>No</td>
            <td>
                Country code. Available values:
                <ul>
                    <li>US</li>
                    <li>CA</li>
                </ul>
            </td>
        </tr>
        <tr>
            <td>search</td>
            <td>Yes</td>
            <td>Search by state/province name</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('misc.state_provinces', [], false),
        'method' => 'get',
        'id' => 'list-states-provinces-form',
        'form' => [
            'access_token' => ['text'],
            'country_code' => ['text'],
            'search' => ['text'],
        ]]
    )
