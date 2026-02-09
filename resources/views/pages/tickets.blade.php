@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Tickets" />
    <div class="space-y-6">
        <x-common.component-card title="Tickets list">
            <x-tables.tickets-table :tickets="$tickets" :filters="$filters" />
        </x-common.component-card>
    </div>
@endsection

