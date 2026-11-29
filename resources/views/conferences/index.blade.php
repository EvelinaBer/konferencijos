@extends('layouts.app')

@section('content')
    <h1 class="mb-4">{{ __('messages.conferences.title') }}</h1>

    @if ($conferences->isEmpty())
        <div class="alert alert-info">{{ __('messages.conferences.empty') }}</div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('messages.conferences.fields.title') }}</th>
                            <th>{{ __('messages.conferences.fields.date') }}</th>
                            <th>{{ __('messages.conferences.fields.address') }}</th>
                            <th class="text-end">{{ __('messages.conferences.actions.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($conferences as $conference)
                            <tr>
                                <td>{{ $conference->title }}</td>
                                <td>{{ $conference->date->format('Y-m-d') }}</td>
                                <td>{{ $conference->address }}</td>
                                <td class="text-end">
                                    <a href="{{ route('conferences.show', $conference) }}" class="btn btn-sm btn-outline-primary">
                                        {{ __('messages.conferences.actions.view') }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection