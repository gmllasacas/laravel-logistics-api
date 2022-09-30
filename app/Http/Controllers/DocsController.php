<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use File;
use Session;

class DocsController extends Controller
{
	public function index(Request $request, $version = 10) {
		return view('docs.layout', array(
			'version' => $version,
		));
	}

    public function login(Request $request) {
	    if (md5($request->input('password')) == config('app.docs_access_pass')) {
            Session::put('docs_access', true);

            return redirect(config('app.url').route('docs_api_version', [], false));
        }

        Session::flash('invalid_pass', true);
        return redirect(config('app.url').route('docs_api_version', [], false));
    }

    public function logout(Request $request) {
        Session::forget('docs_access');

        return redirect(config('app.url').route('docs_api_version', [], false));
    }

	public function content(Request $request, $version = 10) {
		$version = str_replace(['v', '.'], '', $version);

		if (!File::exists(resource_path('views/docs/'.$version))) {
			abort(404);
		}

		$views = [];

		foreach (File::allFiles(resource_path('views/docs/'.$version)) as $file) {
			$file = str_replace('.blade.php', '', $file->getFileName());
			$views[] = $version.'.'.$file;
		}
		natsort($views);

		return view('docs.index', array(
			'views' => $views,
			'version' => $version,
		));
	}
}
