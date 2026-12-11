@props(['s'])
@php
    $map = ['On Time'=>'ok','Confirmed'=>'ok','Resolved'=>'ok','Found'=>'ok','Active'=>'ok','Enabled'=>'ok',
            'Delayed'=>'wa','Pending'=>'wa','Important'=>'wa','Ongoing'=>'pu','Completed'=>'in','Claimed'=>'in','In Progress'=>'in','General'=>'in',
            'Notice'=>'er','Unclaimed'=>'er','Cancelled'=>'er','Inactive'=>'er',
            'Departed'=>'ok','About to depart'=>'in','Standby'=>'wa','Scheduled'=>'pu','Driver'=>'ok','Conductor'=>'in','Suspended'=>'er'];
@endphp
<span class="pill {{ $map[$s] ?? 'in' }}">{{ $s }}</span>
