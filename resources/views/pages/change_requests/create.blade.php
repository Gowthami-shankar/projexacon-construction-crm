@extends('layout.app')

@section('title', 'Create Change Request - ProjexaCon')

@section('content')
@include('partials.page-header', [
    'title' => 'Create Change Request',
    'icon' => 'fa-plus-circle',
    'subtitle' => 'Add a new request and link it to a client and project.',
    'actions' => '<a href="' . route('change_requests.index') . '" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>',
])

<form action="{{ route('change_requests.store') }}" method="POST">
    @csrf
    @include('pages.change_requests._form', ['submitLabel' => 'Save Request'])
</form>
@endsection
