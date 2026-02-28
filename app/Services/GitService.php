<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GitService {

    protected string $gitToken;
    protected array $urls = [
            "https://api.github.com/repos/%s",
            "https://api.github.com/repos/%s/releases",
            "https://api.github.com/repos/%s/pulls",
            "https://api.github.com/repos/%s/contributors",
            "https://api.github.com/repos/%s/commits",
            "https://api.github.com/repos/%s/actions/workflows",
            "https://api.github.com/repos/%s/languages",
        ];

    public function __construct(string $token) {
        $this->gitToken = $token;
    }


    public function fetchData(string $repository) {

        $headers = Http::withHeaders([
            'Accept' => 'application/vnd.github+json',
            'X-Github-Api-Version' => '2022-11-28',
            'Authorization' => "Bearer {$this->gitToken}"
        ]);

        $responses = [];
        $errors = [];
        foreach($this->urls as $url) {
            $res = $headers->get(sprintf($url, $repository));
            if ($res->failed()){
                $errors[] = $res->json();
                Log::info($res->body());
            } else {
                $responses[] = $res->json();

            }
        }
        if (!empty($errors)){
            Log::info($errors);
            return ['data' => [], 'errors' => $errors];
        }


        $basic = [
            'repo_name' => $responses[0]['name'],
            'user_name' => $responses[0]['owner']['login'],
            'description' => $responses[0]['description'],
            'topics' => $responses[0]['topics'],
        ];
        $dates = [
            'created_at' => $responses[0]['created_at'],
            'last_push' => $responses[0]['pushed_at'],
            'updated_at' => $responses[0]['updated_at'],
        ];
        $popularity = [
            'stars' => $responses[0]['stargazers_count'],
            'forks' => $responses[0]['forks_count'],
            'watchers' => $responses[0]['watchers'],
            'subscribers' => $responses[0]['subscribers_count'],
            'network' => $responses[0]['network_count'],
        ];
        $activity = [
            'open_issues' => $responses[0]['open_issues_count'],
            'pull_request_count' => count($responses[2]),
            'contributors_count' => count($responses[3]),
            'recent_commits' => array_slice($responses[4], 0, 5),
        ];
        Log::info($responses[0]['open_issues_count']);
        $technical = [
            /* 'languages' => [], */
            'languages' => $responses[6],
            'license' => $responses[0]['license'],
            'size' => ($responses[0]['size']/1000),
            'release_count' => count($responses[1]),
        ];

        $security = [
            'web_commit' => $responses[0]['web_commit_signoff_required'],
            'archived' => $responses[0]['archived'],
            'disabled' => $responses[0]['disabled'],
            'workflows' => $responses[5],
        ];
        $links = [
            'clone' => $responses[0]['clone_url'],
            'raw_data' => [
                'repo' => $responses[0],
                'languages' => $responses[6],
                'releases' => $responses[1],
                'pulls' => $responses[2],
                'contributors' => $responses[3],
                'commits' => $responses[4],
                'workflows' => $responses[5],
            ]

        ];
        $data = [
            'basic' => $basic,
            'dates' => $dates,
            'popularity' => $popularity,
            'activity' => $activity,
            'technical' => $technical,
            'security' => $security,
            'links' => $links
        ];

        return ['data' => $data, 'errors' => []];
    }
}
