<?php

namespace App\Livewire\Cctv;

use App\Models\Cctv;
use Livewire\Component;

class Dashboard extends Component
{
    public $search = '';
    public $activeCctv = null;

    public function viewStream($cctvId)
    {
        $this->activeCctv = Cctv::find($cctvId);
    }

    public function closeStream()
    {
        $this->activeCctv = null;
    }

    public function render()
    {
        $cctvs = Cctv::where('is_active', true)
            ->where(function($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('location', 'like', '%' . $this->search . '%');
            })
            ->get();

        return view('livewire.cctv.dashboard', [
            'cctvs' => $cctvs,
        ]);
    }
}
