<table border="1">
    <thead>
        <tr>
            @foreach ($selected as $label)
                <th>{{ $label }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($rows as $row)
            <tr>
                @foreach ($selected as $key => $label)
                    <td>{{ $row[$key] }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>