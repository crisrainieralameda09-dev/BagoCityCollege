<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TechnopalService
{
    public function fetchUsers(): array
    {
        $url = config('services.technopal.url');
        abort_unless($url, 422, 'Technopal API URL is not configured.');

        $method = strtoupper(config('services.technopal.method', 'GET'));
        $payload = config('services.technopal.payload', []);

        try {
            $request = Http::timeout(15)->connectTimeout(10)->acceptJson();
            if (app()->environment('local')) {
                $request = $request->withoutVerifying();
            }
            if ($token = config('services.technopal.token')) {
                $request = $request->withToken($token);
            }

            $response = $method === 'POST'
                ? $request->post($url, $payload)
                : $request->get($url, $payload);
        } catch (\Throwable $e) {
            Log::warning('Technopal API connection error', ['error' => $e->getMessage()]);
            return ['success' => false, 'status' => null, 'error' => $e->getMessage(), 'users' => []];
        }

        if ($response->failed()) {
            Log::warning('Technopal API error', ['status' => $response->status(), 'body' => $response->body()]);
            return ['success' => false, 'status' => $response->status(), 'error' => $response->body(), 'users' => []];
        }

        $data = $response->json() ?? [];
        $users = $this->extractUsers($data);

        return ['success' => true, 'status' => $response->status(), 'raw' => $data, 'users' => $users];
    }

    private function extractUsers($data): array
    {
        // Accept common response shapes: {users:[...]}, {data:[...]}, or a plain array.
        $list = $data['users'] ?? $data['data'] ?? (is_array($data) && array_is_list($data) ? $data : []);

        return collect($list)->map(function ($u) {
            $u = (array) $u;
            $id = $u['id'] ?? $u['user_id'] ?? $u['student_id'] ?? $u['employee_id'] ?? $u['username'] ?? null;
            if ($id === null) {
                return null;
            }
            return [
                'api_id' => (string) $id,
                'name' => $u['name'] ?? $u['full_name'] ?? $u['username'] ?? null,
                'email' => $u['email'] ?? null,
                'role' => $u['role'] ?? $u['type'] ?? null,
                'payload' => $u,
            ];
        })->filter()->values()->all();
    }

    public function validateLogin(string $username, string $password): array
    {
        $url = config('services.technopal.url');
        abort_unless($url, 422, 'Technopal API URL is not configured.');

        $userField = config('services.technopal.user_field', 'txtUserName');
        $passField = config('services.technopal.pass_field', 'txtPassword');

        try {
            $http = Http::timeout(15)->connectTimeout(10)->acceptJson()->asForm();
            if (app()->environment('local')) {
                $http = $http->withoutVerifying();
            }
            $response = $http->post($url, array_merge(config('services.technopal.payload', []), [
                    $userField => $username,
                    $passField => $password,
                ]));
        } catch (\Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'user' => null];
        }

        $data = $response->json() ?? [];

        // TechnoPal response: single user object with is_valid / err_msg / user_group.
        $ok = $response->successful() && is_array($data) && (
            ($data['is_valid'] ?? null) === true
            || ($data['err_msg'] ?? null) === 'TYPE_SUCCESS'
            || ($data['login'] ?? null) === true
        );

        $user = null;
        if ($ok) {
            $name = trim(implode(' ', array_filter([
                $data['first_name'] ?? null,
                $data['middle_name'] ?? null,
                $data['last_name'] ?? null,
            ])));
            $user = [
                'api_id' => (string) ($data['user_code'] ?? $username),
                'name' => $name !== '' ? $name : (string) ($data['user_code'] ?? $username),
                'email' => $data['email_address'] ?? null,
                'role' => $data['user_group'] ?? null,
                'payload' => $data,
            ];
        }

        return ['success' => (bool) $ok, 'status' => $response->status(), 'user' => $user, 'raw' => $data];
    }

    public function syncUsers(): array
    {
        $result = $this->fetchUsers();
        if (! ($result['success'] ?? false)) {
            return $result;
        }

        $count = 0;
        foreach ($result['users'] as $u) {
            \App\Models\TpUser::updateOrCreate(['api_id' => $u['api_id']], $u);
            $count++;
        }

        return ['success' => true, 'count' => $count, 'raw' => $result['raw'] ?? null];
    }
}
