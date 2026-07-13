@extends('layout.app')

@section('title', 'Edit Change Request - ProjexaCon')

@section('content')
@include('partials.page-header', [
    'title' => 'Edit Change Request',
    'icon' => 'fa-pencil',
    'subtitle' => 'Update request details, status, and notes.',
    'actions' => '<a href="' . route('change_requests.index') . '" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>',
])

<form action="{{ route('change_requests.update', $changeRequest) }}" method="POST">
    @csrf
    @method('PUT')
    @include('pages.change_requests._form', ['submitLabel' => 'Update Request'])
</form>
@endsection
