<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApiKeyRequest;
use App\Models\ApiKey;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ApiKeyController extends Controller
{
    public function index()
    {
        $user = request()->user();
        $apiKeys = $user->apiKeys()->get();

        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $apiKeys,
            'newKey' => session('newKey'),
        ]);
    }

    public function create()
    {
        return Inertia::render('ApiKeys/Create');
    }

    public function store(ApiKeyRequest $request)
    {
        $key = Str::random(64);

        ApiKey::create([
            'uuid' => 'key-' . Str::uuid(),
            'user_id' => $request->user()->id,
            'name' => $request->name,
            'key' => hash('sha256', $key),
        ]);

        return redirect()->route('api-keys.index')->with('newKey', $key);
    }

    public function edit(ApiKey $apiKey)
    {
        if ($apiKey->user_id !== request()->user()->id) {
            abort(403);
        }

        return Inertia::render('ApiKeys/Edit', [
            'apiKey' => $apiKey,
        ]);
    }

    public function update(ApiKeyRequest $request, ApiKey $apiKey)
    {
        if ($apiKey->user_id !== $request->user()->id) {
            abort(403);
        }

        $apiKey->name = $request->name;
        $apiKey->save();

        return redirect()->route('api-keys.index');
    }

    public function destroy(ApiKey $apiKey)
    {
        if ($apiKey->user_id !== request()->user()->id) {
            abort(403);
        }

        $apiKey->delete();

        return redirect()->back();
    }
}