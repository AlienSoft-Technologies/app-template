<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ProfileResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileController extends Controller
{
    /**
     * Return the account authenticated by the API token.
     */
    public function show(Request $request): JsonResource
    {
        return ProfileResource::make($request->user());
    }
}
