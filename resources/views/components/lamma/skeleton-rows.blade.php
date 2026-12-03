{{-- The loading state of a table or a list, in the shape of the rows it will hold: paper bars that pulse slowly (static under reduced motion). `table` (default) draws <tr><td> rows for
     <x-lamma.table>; table="false" draws plain bars. Decorative: the region says "Loading…" in a status line of its own. --}}
@props(['rows' => 3, 'cols' => 5, 'table' => true])
@foreach (range(1, $rows) as $row)
    @if ($table)
        <tr class="lamma-skeleton" aria-hidden="true">
            @foreach (range(1, $cols) as $col)
                <td><i></i></td>
            @endforeach
        </tr>
    @else
        <div class="lamma-skeleton grid gap-2 py-3" aria-hidden="true"><i></i><i class="w-2/3"></i></div>
    @endif
@endforeach
