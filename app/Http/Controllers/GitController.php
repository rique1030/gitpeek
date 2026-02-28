<?php

namespace App\Http\Controllers;

use App\Services\GitService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class GitController extends Controller
{

    public function fetch(Request $request) {
        $validated = $request->validate([
            "repository" => "required|string|max:100"
        ]);
        $gitService = new GitService(env('GIT_TOKEN'));
        $data = $gitService->fetchData($validated['repository']);
        Cache::put('data', $data, now()->addMinutes(30));
        return redirect()->route('dates');
    }
}
