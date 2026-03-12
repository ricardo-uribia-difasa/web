<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CampaignResource;
use App\Models\Campaign;

class CampaignController extends Controller
{
    public function index()
    {
        return CampaignResource::collection(Campaign::active()->get());
    }

    public function show(Campaign $campaign)
    {
        return new CampaignResource($campaign);
    }
}
