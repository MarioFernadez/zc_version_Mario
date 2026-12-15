<?php

namespace App\Livewire\Admin;

use App\Models\Zone;
use Livewire\Component;

class ZoneManager extends Component
{
    public $zones;
    public $name, $city, $zone_id;
    public $isEditing = false;

    public function mount()
    {
        $this->loadZones();
    }

    public function loadZones()
    {
        $this->zones = Zone::latest()->get();
    }

    public function resetFields()
    {
        $this->name = '';
        $this->city = 'Encarnación';
        $this->zone_id = null;
        $this->isEditing = false;
    }

    public function save()
    {
        $this->validate(['name' => 'required']);

        $data = [
            'name' => $this->name,
            'city' => $this->city,
        ];

        if ($this->isEditing) {
            Zone::find($this->zone_id)->update($data);
            session()->flash('message', 'Zona actualizada.');
        } else {
            Zone::create($data);
            session()->flash('message', 'Zona creada.');
        }

        $this->resetFields();
        $this->loadZones();
    }

    public function edit($id)
    {
        $zone = Zone::find($id);
        $this->zone_id = $zone->id;
        $this->name = $zone->name;
        $this->city = $zone->city;
        $this->isEditing = true;
    }

    public function delete($id)
    {
        Zone::find($id)->delete();
        $this->loadZones();
    }

    public function render()
    {
        return view('livewire.admin.zone-manager')->layout('layouts.app');
    }
}
