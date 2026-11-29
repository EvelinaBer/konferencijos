@extends('layouts.app')

@section('content')
    <h1 class="mb-4">{{ __('messages.conferences.edit') }}</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('conferences.update', $conference) }}">
                @csrf
                @method('PUT')

                @include('conferences.partials.form')

                <button type="submit" class="btn btn-primary">{{ __('messages.conferences.actions.update') }}</button>
                <a href="{{ route('conferences.index') }}" class="btn btn-secondary">{{ __('messages.conferences.actions.back') }}</a>
            </form>
        </div>
    </div>
@endsection