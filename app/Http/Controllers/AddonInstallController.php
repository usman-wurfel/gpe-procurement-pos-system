<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AddonInstallController extends Controller
{
    public function saasInstall(Request $request)
    {
        return $this->addonUnavailable();
    }

    public function ecommerceInstall(Request $request)
    {
        return $this->addonUnavailable();
    }

    public function woocommerceInstall(Request $request)
    {
        return $this->addonUnavailable();
    }

    public function apiInstall(Request $request)
    {
        return $this->addonUnavailable();
    }

    protected function addonUnavailable()
    {
        $db_str = config('database.connections.GPEsaas_landlord') ? '' : 'db.';

        return redirect()->back()->with('not_permitted', __($db_str.'Please install this add-on from the local package files.'));
    }
}
