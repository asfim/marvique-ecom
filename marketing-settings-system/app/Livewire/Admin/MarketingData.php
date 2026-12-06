<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;

class MarketingData extends Component
{
    use WithPagination;

    public $search = '';

    public function render()
    {
        $orders = Order::whereNotNull('utm_campaign')
            ->orWhereNotNull('utm_source')
            ->when($this->search, function($q) {
                $q->where('order_number', 'like', "%{$this->search}%")
                  ->orWhere('customer_phone', 'like', "%{$this->search}%")
                  ->orWhere('utm_campaign', 'like', "%{$this->search}%");
            })
            ->latest()
            ->paginate(20);

        return view('livewire.admin.marketing-data', compact('orders'))->layout('layouts.admin');
    }
}