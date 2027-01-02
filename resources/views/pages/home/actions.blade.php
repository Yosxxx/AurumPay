{{-- A big screen has room for five tiles. A phone keeps Receive and Withdraw behind More. --}}
<ul
    class="-mx-5 mt-8 flex gap-1.5 overflow-x-auto px-5 [scrollbar-width:none] lg:mx-0 lg:mt-4 lg:grid lg:w-182 lg:max-w-[calc(100%-336px)] lg:grid-cols-5 lg:gap-3 lg:px-0">
    <li>
        <x-money.action-tile label="Add" icon="plus" :href="route('funds.add', $here)" data-window="deposit" />
    </li>
    <li>
        <x-money.action-tile label="Send" icon="arrow-up" main :href="route('transfer.view', $here)" />
    </li>
    <li>
        <x-money.action-tile label="Convert" icon="arrows-up-down" :href="route('convert.view', $here)" />
    </li>
    <li class="max-lg:hidden">
        <x-money.action-tile label="Receive" icon="qr-code" :href="route('dashboard.card') . '#code'" />
    </li>
    <li class="max-lg:hidden">
        <x-money.action-tile label="Withdraw" icon="arrow-down" :href="route('funds.withdraw', $here)" data-window="withdraw" />
    </li>
    <li class="lg:hidden">
        <x-money.action-tile label="More" icon="ellipsis-horizontal" data-open="more" />
    </li>
</ul>
