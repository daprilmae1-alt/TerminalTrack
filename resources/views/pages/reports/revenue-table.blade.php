<table border="1">
    <thead>
        <tr>
            <th>Ticket No.</th>
            <th>Route</th>
            <th>Passenger Name</th>
            <th>Amount</th>
            <th>Method</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($rows as $r)
            <tr>
                <td>{{ $r['ticket_no'] }}</td>
                <td>{{ $r['route'] }}</td>
                <td>{{ $r['passenger'] }}</td>
                <td>₱{{ number_format($r['amount'], 2) }}</td>
                <td>{{ $r['method'] }}</td>
                <td>{{ $r['date'] }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="3"><strong>Total Revenue</strong></td>
            <td><strong>₱{{ number_format(array_sum(array_column($rows, 'amount')), 2) }}</strong></td>
            <td colspan="2"></td>
        </tr>
    </tbody>
</table>