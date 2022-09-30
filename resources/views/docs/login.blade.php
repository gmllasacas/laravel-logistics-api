<div class="login-wrapper">
    <form action="{{ env('APP_URL').route('docs_api_login', [], false) }}" method="POST">
        <h1>Please enter API docs access password</h1>

        @if(Session::has('invalid_pass'))
            <p class="error-msg">Wrong password!</p>
        @endif

        <input type="password" class="input" placeholder="Password" name="password"/>

        <input type="submit" class="submit-btn" value="Login" />
    </form>
</div>
