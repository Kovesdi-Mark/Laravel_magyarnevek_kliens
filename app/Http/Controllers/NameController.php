<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NameController extends Controller
{
    private function getNames($response){
        $body = json_decode($response->body(), false);
        return $body->data ?? [];
    }

    private function getNextPageToken($response){
        $body = json_decode($response->body(), false);
        return $body->nextPageToken ?? null;
    }

    public function index(){
        $response = Http::api()->get("/names");

        $names = $this->getNames($response);
        $nextPageToken = $this->getNextPageToken($response);

        return view('names.index', compact('names', 'nextPageToken'));
    }
}
