<?php

use App\Models\Order;
use App\Models\Status;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Мои записи')] class extends Component
{
    public function with(): array
    {
        return [
            'orders' => auth()->user()->orders()->with('status')->latest()->get(),
        ];
    }

    public function cancel(int $orderId): void
    {
        $order = Order::findOrFail($orderId);

        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status->title !== Status::NEW) {
            abort(403);
        }

        $order->update([
            'status_id' => Status::where('title', 'отменена')->value('id'),
        ]);
    }
};
?>

<section class="mx-auto w-full max-w-4xl">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <flux:heading size="xl" level="1">Мои записи</flux:heading>
        <flux:button variant="primary" icon="plus" :href="route('orders.create')" wire:navigate>Записаться к врачу</flux:button>
    </div>

    @if (session('success'))
    <flux:callout variant="success" icon="check-circle" class="mb-6" :heading="session('success')" />
    @endif

    <div class="grid gap-4">
        @forelse ($orders as $order)
        <x-order-card :order="$order" wire:key="order-{{ $order->id }}" />
        @empty
        <flux:text>У вас пока нет записей на приём.</flux:text>
        @endforelse
    </div>
</section>