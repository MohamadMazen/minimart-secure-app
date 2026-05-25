<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    // AuthorizesRequests: Allows the use of Policy/Gate helpers like '$this->authorize()' to check user roles
    // ValidatesRequests: Provides validation traits to easily inspect incoming HTTP input fields
    use AuthorizesRequests, ValidatesRequests;
}