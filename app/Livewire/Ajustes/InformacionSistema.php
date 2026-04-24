<?php

namespace App\Livewire\Ajustes;

use Livewire\Component;

class InformacionSistema extends Component
{
    public $app_name;
    public $app_version;
    public $laravel_version;
    public $php_version;
    public $environment;
    public $timezone;

    public function mount()
    {
        $this->app_name = config('app.name', 'IMDEBRUZ Web');
        $this->app_version = '1.0.0 (Build 2024)';
        $this->laravel_version = app()->version();
        $this->php_version = phpversion();
        $this->environment = config('app.env');
        $this->timezone = config('app.timezone');
    }

    public function render()
    {
        return view('livewire.ajustes.informacion-sistema')->layout('layouts.app');
    }
}
