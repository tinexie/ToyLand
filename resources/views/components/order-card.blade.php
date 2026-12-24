@props(['order'])

@php
    $color = match ($order->status->title) {
        'собран' => 'blue',
        'доставлен' => 'green',
        'отменён' => 'red',
        default => 'zinc',
    };
@endphp

<article {{ $attributes->class(['min-w-0 rounded-xl border border-zinc-300 p-4 dark:border-zinc-700']) }}>

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <flux:heading size="lg">
                {{ $order->product->title }}
            </flux:heading>

            <flux:subheading>
                {{ $order->product->category }} · {{ $order->quantity }} шт. × {{ $order->product->priceLabel() }}
            </flux:subheading>
        </div>

        @isset($status)
            <div class="min-w-0 w-full sm:w-44">
                {{ $status }}
            </div>
        @else
            <flux:badge :color="$color">
                {{ $order->status->title }}
            </flux:badge>
        @endisset
    </div>

    <div class="mt-3 flex flex-wrap items-center gap-4 text-sm">
        <div class="flex items-center gap-2">
            <flux:icon.calendar class="size-4" />
            <p>{{ $order->date->format('d.m.Y') }}</p>
        </div>

        <div class="flex items-center gap-2">
            <flux:icon.banknotes class="size-4" />
            <p>Сумма заказа: <strong>{{ $order->totalLabel() }}</strong></p>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-1 gap-4 border-t border-zinc-300 pt-4 sm:grid-cols-2 dark:border-zinc-700">
        <div class="min-w-0">
            <flux:subheading>
                Адрес доставки
            </flux:subheading>
            <p class="[overflow-wrap:anywhere]">{{ $order->address }}</p>
        </div>

        <div class="min-w-0">
            <flux:subheading>
                Способ оплаты
            </flux:subheading>
            <p class="break-words">{{ $order->payment }}</p>
        </div>
    </div>

    @if ($slot->isNotEmpty())
        <div class="mt-4 border-t border-zinc-300 pt-4 dark:border-zinc-700">
            {{ $slot }}
        </div>
    @endif
</article>
