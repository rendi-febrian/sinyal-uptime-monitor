<?php

namespace App\Livewire;

use App\Models\Monitor;
use Livewire\Component;
use Livewire\Attributes\On;

class MonitorDashboard extends Component
{
    public $monitors;

    public function mount()
    {
        $this->loadMonitors();
    }

    #[On('monitorUpdated')]
    public function loadMonitors()
    {
        $this->monitors = Monitor::with('latestLog')->get();
    }

    public function render()
    {
        return view('livewire.monitor-dashboard');
    }

    public function deleteMonitor(Monitor $monitor)
    {
        $monitor->delete();
        $this->dispatch('monitorUpdated');
    }

    public function addMonitor($name, $url)
    {
        Monitor::create([
            'name' => $name,
            'url' => $url,
        ]);
        $this->dispatch('monitorUpdated');
    }
}
