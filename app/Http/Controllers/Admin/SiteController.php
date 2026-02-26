<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\SiteRequest;
use App\Http\Resources\SiteResource;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\SiteService;
use Exception;
use App\Traits\ApiRequestTrait;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class SiteController extends AdminController
{
    use ApiRequestTrait;
//    protected $apiRequest;
    public SiteService $siteService;

    public function __construct(SiteService $siteService)
    {
        parent::__construct();
        $this->siteService = $siteService;
        $this->middleware(['permission:settings'])->only('update');
    }

    public function index(): SiteResource| Response| Application| ResponseFactory
    {
        try {
            return new SiteResource($this->siteService->list());
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function update(SiteRequest $request): SiteResource| Response| Application| ResponseFactory
    {
        try {
            ActivityLog::create([
                'user_id'   => Auth::user()->id ,
                'user_type' => User::class ,
                'action'    => "Updated Site Settings" ,
            ]);
            return new SiteResource($this->siteService->update($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
