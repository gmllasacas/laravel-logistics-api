<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
        <title>API Reference</title>
        <?php //echo View::forge("favicons");?>

        <link rel="stylesheet" href="https://use.typekit.net/quc3zny.css">
		<?php echo HTML::style('css/api_docs/css/fonts.css', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
		<?php echo HTML::style('css/api_docs/css/custom.css', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
		<?php echo HTML::script('js/jquery-1.11.2.min.js', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
    </head>

    <body class="docs-layout">
        <div class="menu-bar">
            <img src="https://dummyimage.com/180x40/101213/ffffff.png&text=LOGO" alt="" class="logo">

            <div class="menu-buttons">
                @if (session('docs_access'))
                <a href="{{ env('APP_URL').route('docs_api_logout', [], false) }}" class="signin">Logout</a>
                @endif
            </div>
        </div>
        <div class="main-wrapper">
            @if (session('docs_access'))
                <iframe src="{{ env('APP_URL').route('docs_content_version', ['version' => $version], false) }}" id="docs-iframe" class="docs-iframe" frameborder="0"></iframe>
            @else
                @include('docs/login')
            @endif
        </div>

        <script>
			@if (session('docs_access'))
            $(function () {
				$('#docs-iframe').bind('load', function(){
					var url = '{{ env('APP_URL').route('docs_content_version', ['version' => $version], false) }}' + window.location.hash;
					iframe = document.getElementById('docs-iframe');
					iframe.contentDocument.location.hash = window.location.hash;
				});
			})

			window.addEventListener("hashchange", function() {
				iframe = document.getElementById('docs-iframe');
				iframe.contentDocument.location.hash = window.location.hash;
            });

			var iframe = document.getElementById('docs-iframe');
			iframe.contentWindow.addEventListener('scroll', function(event) {
				if (window.location.hash != event.target.location.hash) {
					var hash = event.target.location.hash
					window.history.pushState({}, document.title, hash);
				}
			}, false);
			@endif
        </script>
    </body>
</html>
