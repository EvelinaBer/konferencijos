@extends('layouts.app')

@section('content')
    <h1 class="mb-4">{{ __('messages.conferences.show') }}</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h4 card-title">{{ $conference->title }}</h2>

            <dl class="row mb-0 mt-3">
                <dt class="col-sm-3">{{ __('messages.conferences.fields.date') }}</dt>
                <dd class="col-sm-9">{{ $conference->date->format('Y-m-d') }}</dd>

                <dt class="col-sm-3">{{ __('messages.conferences.fields.address') }}</dt>
                <dd class="col-sm-9">{{ $conference->address }}</dd>

                <dt class="col-sm-3">{{ __('messages.conferences.fields.description') }}</dt>
                <dd class="col-sm-9">{!! nl2br(e($conference->description)) !!}</dd>
            </dl>
        </div>
    </div>

    <a href="{{ route('conferences.index') }}" class="btn btn-secondary mt-3">
        {{ __('messages.conferences.actions.back') }}
    </a>
@endsection