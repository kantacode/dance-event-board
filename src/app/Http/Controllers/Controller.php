<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    // $this->authorize() で Policy を呼べるようにする（Laravel 11 以降は自分で追加が必要）
    use AuthorizesRequests;
}
