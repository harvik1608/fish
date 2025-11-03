<?php
    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Http;
    use Auth;

    class DashboardController extends Controller
    {
        public function index()
        {
            return view('dashboard');
        }
    }
