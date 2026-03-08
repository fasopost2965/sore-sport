@extends('layouts.dashboard')

@section('content')
  @include('dashboard.views.dashboard')
  @include('dashboard.views.kanban')
  @include('dashboard.views.users')
  @include('dashboard.views.pipeline')
  @include('dashboard.views.billing')
  @include('dashboard.views.contracts')
  @include('dashboard.views.transfers')
  @include('dashboard.views.image')
  @include('dashboard.views.medical')
  @include('dashboard.views.messages')
  @include('dashboard.views.reporting')
  @include('dashboard.views.signature')

  <x-dashboard.modals.invoice />
  <x-dashboard.modals.convert-prospect />
  <x-dashboard.modals.add-user />
  <x-dashboard.modals.contract-detail />
  <x-dashboard.modals.transfer />
  <x-dashboard.modals.sponsor />
  <x-dashboard.modals.medical-event />
  <x-dashboard.modals.send-signature />
  <x-dashboard.modals.signature-pad />
@endsection
