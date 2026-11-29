@extends('layouts.app')

@section('content')
    <h1 class="mb-4">{{ __('messages.conferences.create') }}</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('conferences.store') }}">
                @csrf

                @include('conferences.partials.form')

                <button type="submit" class="btn btn-success">{{ __('messages.conferences.actions.add') }}</button>
                <a href="{{ route('conferences.index') }}" class="btn btn-secondary">{{ __('messages.conferences.actions.back') }}</a>
            </form>
        </div>
    </div>
@endsection