<?php

namespace App\Livewire\Admin;

use App\Models\ExchangeRate;
use App\Models\ActivityLog;
use Livewire\Component;

class ExchangeRateManager extends Component
{
    public $rates = [];

    protected $rules = [
        'rates.*.currency_code' => 'required|string|max:3',
        'rates.*.symbol' => 'required|string|max:10',
        'rates.*.rate_to_pyg' => 'required|numeric|min:0',
    ];

    public function mount()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $this->loadRates();
    }

    public function loadRates()
    {
        $this->rates = ExchangeRate::orderBy('currency_code')->get()->toArray();
    }

    public function save()
    {
        $this->validate();

        foreach ($this->rates as $rateData) {
            $data = [
                'currency_code' => strtoupper($rateData['currency_code']),
                'symbol' => $rateData['symbol'],
                'rate_to_pyg' => $rateData['rate_to_pyg'],
            ];

            if (!empty($rateData['id'])) {
                ExchangeRate::where('id', $rateData['id'])->update($data);
            } else {
                ExchangeRate::create($data);
            }
        }

        ActivityLog::log("Actualizó las tasas de cambio de monedas", 'info');
        $this->loadRates();
        session()->flash('message', 'Tasas de cambio actualizadas correctamente.');
    }

    public function addRate()
    {
        $this->rates[] = [
            'currency_code' => '',
            'symbol' => '',
            'rate_to_pyg' => 0,
        ];
    }

    public function deleteRate($id)
    {
        ExchangeRate::find($id)->delete();
        $this->loadRates();
        session()->flash('message', 'Moneda eliminada.');
    }

    public function render()
    {
        return view('livewire.admin.exchange-rate-manager')->layout('layouts.app');
    }
}
