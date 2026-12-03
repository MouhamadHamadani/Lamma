{{-- A data table the Hum way: horizontal rules only, sentence-case heads in the body face, no zebra. Under 40rem each row restacks into a labelled block (see `.lamma-table` in app.css),
     so every <td> in the slot carries data-label="the column head". `columns` are the heads in order; `actions` is the visually hidden head of a last column of buttons (give the cell class="act").
     Put the rows (or <x-lamma.skeleton-rows>) in the slot. --}}
@props(['columns', 'actions' => null, 'caption' => null])
<table {{ $attributes->class('lamma-table') }}>
    @if ($caption)
        <caption class="sr-only">{{ $caption }}</caption>
    @endif
    <thead>
        <tr>
            @foreach ($columns as $label)
                <th scope="col">{{ $label }}</th>
            @endforeach
            @if ($actions)
                <th scope="col" class="act"><span class="sr-only">{{ $actions }}</span></th>
            @endif
        </tr>
    </thead>
    <tbody>
        {{ $slot }}
    </tbody>
</table>
