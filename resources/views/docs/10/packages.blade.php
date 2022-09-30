<div class="horizontal-line"></div>
<h1 id='package'>Package</h1>
    <h2 id='get-package-sample'>Get Package Sample</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "id": 3,
        "customer_id": 2,
        "name": "Spirit II E-92",
        "description": "Propane Grill",
        "value": "100.00",
        "value_currency": "USD",
        "weight": "10.10",
        "weight_uom": "KG",
        "length": "0.00",
        "height": "0.00",
        "width": "0.00",
        "dimension_uoms": null,
        "special_instructions": [
            "HAZARDOUS",
            "FRAGILE"
        ]
    }
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('packages.get_sample', ['package_id' => '|package_id|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('packages.get_sample', ['package_id' => '|package_id|'], false),
        'method' => 'get',
        'id' => 'get-package-sample-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['package_id']]
    )

    <h2 id='list-package-samples'>List Package Samples</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": [
        "{List of Package Samples}"
    ]
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('packages.list_samples', [], false) }}</code></p>

    <h3 id="list-package-samples-parameters">Query Parameters</h3>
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
            <td>Search by package name</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('packages.list_samples', [], false),
        'method' => 'get',
        'id' => 'list-package-samples-form',
        'form' => [
            'access_token' => ['text'],
            'search' => ['text'],
        ]]
    )

    <h2 id='create-package-sample'>Create Package Sample</h2>
    <blockquote>
        <p>Successful response is the same as <a href="#get-package-sample">Get Package Sample</a></p>
    </blockquote>

    <p><code class="prettyprint">POST {{ env('APP_URL').route('packages.create_sample', [], false) }}</code></p>

    <h3 id="create-package-sample-parameters">Query Parameters</h3>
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
            <td>name</td>
            <td>No</td>
            <td>Packages name</td>
        </tr>
        <tr>
            <td>description</td>
            <td>Yes</td>
            <td>Packages description</td>
        </tr>
        <tr>
            <td>value</td>
            <td>Yes</td>
            <td>Packages price</td>
        </tr>
        <tr>
            <td>value_currency</td>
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
            <td>weight</td>
            <td>Yes</td>
            <td>Packages weight</td>
        </tr>
        <tr>
            <td>weight_uom</td>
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
            <td>length</td>
            <td>No</td>
            <td>Packages length</td>
        </tr>
        <tr>
            <td>width</td>
            <td>No</td>
            <td>Packages width</td>
        </tr>
        <tr>
            <td>height</td>
            <td>No</td>
            <td>Packages height</td>
        </tr>
        <tr>
            <td>dimension_uoms</td>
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
            <td>special_instructions</td>
            <td>Yes</td>
            <td>
                Packages special instruction list. Available values:
                <ul>
                    @foreach(\App\Models\PackageSpecialInstruction::INSTRUCTION as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('packages.create_sample', [], false),
        'method' => 'post',
        'id' => 'create-package-sample-form',
        'form' => [
            'access_token' => ['text'],
            'name' => ['text'],
            'description' => ['text'],
            'value' => ['text'],
            'value_currency' => ['text'],
            'weight' => ['text'],
            'weight_uom' => ['text'],
            'length' => ['text'],
            'width' => ['text'],
            'height' => ['text'],
            'dimension_uoms' => ['text'],
            'special_instructions[0]' => ['text'],
            'special_instructions[1]' => ['text'],
        ]]
    )

    <h2 id='update-package-sample'>Update Package Sample</h2>
    <blockquote>
        <p>Successful response is the same as <a href="#get-package-sample">Get Package Sample</a></p>
    </blockquote>

    <p><code class="prettyprint">POST {{ env('APP_URL').route('packages.update_sample', ['package_id' => '|package_id|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('packages.update_sample', ['package_id' => '|package_id|'], false),
        'method' => 'post',
        'id' => 'update-package-sample-form',
        'form' => [
            'access_token' => ['text'],
            'name' => ['text'],
            'description' => ['text'],
            'value' => ['text'],
            'value_currency' => ['text'],
            'weight' => ['text'],
            'weight_uom' => ['text'],
            'length' => ['text'],
            'width' => ['text'],
            'height' => ['text'],
            'dimension_uoms' => ['text'],
            'special_instructions[0]' => ['text'],
            'special_instructions[1]' => ['text'],
        ],
        'add_url_parameters' => ['package_id']]
    )

    <h2 id='delete-package-sample'>Delete Package Sample</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
"Success"
        </code>
    </pre>

    <p><code class="prettyprint">DELETE {{ env('APP_URL').route('packages.delete_sample', ['package_id' => '|package_id|'], false) }}</code></p>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('packages.delete_sample', ['package_id' => '|package_id|'], false),
        'method' => 'delete',
        'id' => 'delete-package-sample-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['package_id']]
    )

    <h2 id='get-package-size'>Get Package Size</h2>
    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": "extra_large"
}
        </code>
    </pre>

    <p><code class="prettyprint">GET {{ env('APP_URL').route('packages.get_package_size', null, false) }}</code></p>

    <h3 id="get-package-size-parameters">Query Parameters</h3>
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
            <td>weight</td>
            <td>Yes</td>
            <td>Packages weight</td>
        </tr>
        <tr>
            <td>weight_uom</td>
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
            <td>dimensions => length</td>
            <td>No</td>
            <td>Packages length</td>
        </tr>
        <tr>
            <td>dimensions => width</td>
            <td>No</td>
            <td>Packages width</td>
        </tr>
        <tr>
            <td>dimensions => height</td>
            <td>No</td>
            <td>Packages height</td>
        </tr>
        <tr>
            <td>dimensions => uoms</td>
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
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => env('APP_URL').route('packages.get_package_size', null, false),
        'method' => 'get',
        'id' => 'get-package-size-form',
        'form' => [
            'access_token' => ['text'],
            'weight' => ['text'],
            'weight_uom' => ['text'],
            'dimensions[length]' => ['text'],
            'dimensions[width]' => ['text'],
            'dimensions[height]' => ['text'],
            'dimensions[uom]' => ['text'],
        ]]
    )
