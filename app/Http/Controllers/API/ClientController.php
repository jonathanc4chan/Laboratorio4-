<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index() { return Client::all(); }

    public function store(Request $request)
    {
        $data = $this->readJson($request, [
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'nullable|string|max:20',
        ]);
        return response()->json(Client::create($data), 201);
    }

    public function show(Client $client)   { return $client; }
    public function update(Request $req, Client $client)
    {
        $data = $this->readJson($req, [
            'name'  => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:clients,email,' . $client->id,
            'phone' => 'nullable|string|max:20',
        ]);
        $client->update($data);
        return $client;
    }
    public function destroy(Client $client){ $client->delete(); return response()->noContent(); }

    private function readJson(Request $request, array $rules)
    {
        $merged = $request->all();
        if (empty($merged)) {
            $raw = $request->getContent();
            $decoded = json_decode($raw ?: '[]', true);
            if (json_last_error() === JSON_ERROR_NONE) { $merged = $decoded; }
        }
        return validator($merged, $rules)->validate();
    }
}
