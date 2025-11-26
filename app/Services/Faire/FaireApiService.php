<?php 

namespace App\Services\Amazon;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

class FaireApiService
{

    public function __construct()
    {     
        $this->clientId     = env('FAIRE_APP_ID');
        $this->clientSecret = env('FAIRE_APP_SECRET');
        $this->redirectUrl  = env('FAIRE_REDIRECT_URL');
    }
}