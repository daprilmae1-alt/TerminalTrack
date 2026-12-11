<div class="co-table-wrap" style="overflow-x:auto;">
  <table class="tt-table" style="width:100%;">
    <thead>
      <tr>
        <th>#</th>
        <th>
          @switch($period ?? 'daily')
            @case('weekly')  Week  @break
            @case('monthly') Month @break
            @case('yearly')  Year  @break
            @default         Date
          @endswitch
        </th>
        <th>Trips</th>
        <th>Passengers</th>
        <th>Terminal Fees</th>
        <th>Total Sales</th>
      </tr>
    </thead>

    <tbody>
      @forelse($rows as $i => $r)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td>{{ $r['label'] ?? $r['date']->format('M j, Y') }}</td>
          <td>{{ number_format($r['trips']) }}</td>
          <td>{{ number_format($r['passengers']) }}</td>
          <td>₱{{ number_format($r['fees'], 2) }}</td>
          <td>₱{{ number_format($r['sales'], 2) }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="tt-empty">No records found for this period.</td>
        </tr>
      @endforelse
    </tbody>

    <tfoot>
      <tr>
        <td></td>
        <td><strong>Total</strong></td>
        <td><strong>{{ number_format($totals['trips']) }}</strong></td>
        <td><strong>{{ number_format($totals['passengers']) }}</strong></td>
        <td><strong>₱{{ number_format($totals['fees'], 2) }}</strong></td>
        <td><strong>₱{{ number_format($totals['sales'], 2) }}</strong></td>
      </tr>
    </tfoot>
  </table>
</div>