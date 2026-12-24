<?php
namespace App\Traits;

trait AutoUpdateTrait{
    public function isUpdateAvailable()
    {
        return [];
    }

    public function versionUpgradeFileUrl()
    {
        return null;
    }
}
