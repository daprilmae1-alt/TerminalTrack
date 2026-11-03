@extends('layouts.app')

@section('title', 'Roles & Permissions')

@section('content')
    <x-page-banner title="User Management" subtitle="View and manage user accounts and application access." image="bus-lake.jpg" />

    <x-user-tabs />

    <x-card title="Roles & Permissions" icon="bi-shield-lock">
        <div class="tt-table-wrap">
            <table class="tt-table">
                <thead>
                    <tr>
                        <th>Module</th>
                        @foreach ($roles as $role => $allowed)
                            <th style="text-align:center">{{ $role }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($modules as $module)
                        <tr>
                            <td>{{ $module }}</td>
                            @foreach ($roles as $role => $allowed)
                                <td style="text-align:center">
                                    <input type="checkbox" @checked(in_array($module, $allowed, true)) aria-label="{{ $role }} can access {{ $module }}">
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>
@endsection