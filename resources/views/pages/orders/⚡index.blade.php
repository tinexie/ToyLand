<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Мои заказы')] class extends Component
{
    public function with(): array
    {
        abort_unless(auth()->user()?->role === 'user', 403);

        $orders = auth()->user()
            ->orders()
            ->with(['status', 'product'])
            ->latest()
            ->get();

        return [
            'orders' => $orders,
            'sum' => $orders->where('status.title', '!=', 'отменён')->sum('total'),
        ];
    }
};
?>

<section class="mx-auto w-full max-w-4xl min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <flux:heading size="xl">
                Мои заказы
            </flux:heading>

            <flux:subheading>
                Ваши заказы в магазине ToyLand
            </flux:subheading>
        </div>

        <flux:button
            variant="primary"
            :href="route('orders.create')"
            wire:navigate
        >
            Оформить заказ
        </flux:button>
    </div>

    @if (session('success'))
        <div class="mt-6 rounded-xl border border-green-500/30 bg-green-500/10 p-4 text-green-700 dark:text-green-400">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 space-y-4">
        @forelse ($orders as $order)
            <x-order-card :order="$order" wire:key="order-{{ $order->id }}" />
        @empty
            <p>У вас пока нет заказов.</p>
        @endforelse
    </div>

    @if ($orders->isNotEmpty())
        <flux:text class="mt-6 text-end">
            Итого по заказам (без отменённых): <strong>{{ number_format($sum, 0, ',', ' ') }} ₽</strong>
        </flux:text>
    @endif
</section>
