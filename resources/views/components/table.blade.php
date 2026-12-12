@props(['headers' => []])

<div class="table-responsive text-nowrap">
    <table {{ $attributes->class(['table', 'table-hover']) }}>
        <thead>
            <tr>
                @foreach ($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>