<h1 id='authentication'>Authentication</h1>
	<h2 id='get-token'>Get Token</h2>
    <blockquote>
        <p>Request body:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "email": "test@test.com",
    "password": "Test123!",
}
        </code>
    </pre>

    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYXBpXC9sb2dpbiIsImlhdCI6MTY0ODUzNDMzOCwiZXhwIjoxNjQ4NTM3OTM4LCJuYmYiOjE2NDg1MzQzMzgsImp0aSI6IjdFeVFncDZIbGMza0JTY24iLCJzdWIiOjEsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.BjZyt2gLTRBJB641VvCfZIui4G-VD_9IUiQyr5IcZZE",
    "token_type": "bearer",
    "expires_in": 3600
}
        </code>
    </pre>

    <p>
        Authentication is simple and required for most requests step. To login, you need to send
        <code class="prettyprint">POST</code> request with few parameters. <br/>
        To use Bearer access token you should send <strong>Authorization</strong> header into request.
    </p>
    <p><code class="prettyprint">POST {{ env('APP_URL').route('api_login', [], false) }}</code></p>

    <h3 id="get-token-parameters">Query Parameters</h3>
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
                <td>email</td>
                <td>No</td>
                <td>This parameter have to be the email for account</td>
            </tr>
            <tr>
                <td>password</td>
                <td>No</td>
                <td>This parameter have to be the password for current user account</td>
            </tr>
        </tbody>
    </table>

    @include('docs/test_form', array(
        'action' => env('APP_URL').route('api_login', [], false),
        'method' => 'post',
        'id' => 'get-token-form',
        'form' => [
        	'email' => ['text'],
        	'password' => ['text'],
    	],
    ))

    <h2 id='forgot-password'>Forgot Password</h2>
    <blockquote>
        <p>Request body:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "email": "test@test.com",
}
        </code>
    </pre>

    <blockquote>
        <p>Successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "message": "FUi5b65i2RJeD2lnoN1IXogYuEfQlLSF69lIV8MwU9AAeoMbaNGP7s0U1ORQ"
}
        </code>
    </pre>

    <p><code class="prettyprint">POST {{ env('APP_URL').route('password.forgot', [], false) }}</code></p>

    <h3 id="forgot-password-parameters">Query Parameters</h3>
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
            <td>email</td>
            <td>No</td>
            <td>This parameter have to be the email for account</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', array(
        'action' => env('APP_URL').route('password.forgot', [], false),
        'method' => 'post',
        'id' => 'forgot-password-form',
        'form' => [
            'email' => ['text'],
        ],
    ))

    <h2 id='reset-password'>Set/Reset Password</h2>
    <blockquote>
        <p>Request body:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "token": "FUi5b65i2RJeD2lnoN1IXogYuEfQlLSF69lIV8MwU9AAeoMbaNGP7s0U1ORQ",
    "password": "Test123!",
}
        </code>
    </pre>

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

    <p><code class="prettyprint">POST {{ env('APP_URL').route('password.reset', [], false) }}</code></p>

    <h3 id="reset-password-parameters">Query Parameters</h3>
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
            <td>token</td>
            <td>No</td>
            <td>Reset token from email link</td>
        </tr>
        <tr>
            <td>password</td>
            <td>No</td>
            <td>New password</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', array(
        'action' => env('APP_URL').route('password.reset', [], false),
        'method' => 'post',
        'id' => 'reset-password-form',
        'form' => [
            'token' => ['text'],
            'password' => ['text'],
        ],
    ))
