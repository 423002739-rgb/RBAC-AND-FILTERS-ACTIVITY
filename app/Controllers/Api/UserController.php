<?php

namespace App\Controllers\Api;

class UserController extends BaseApiController
{
    public function index()
    {
        return $this->respond([
            'status' => 'success',
            'message' => 'API configuration'
        ], 200);
    }
}