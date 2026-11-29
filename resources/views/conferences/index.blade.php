@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="m-0">{{ __('messages.conferences.title') }}</h1>

        @auth
            <a href="{{ route('conferences.create') }}" class="btn btn-success">
                {{ __('messages.conferences.create') }}
            </a>
        @endauth
    </div>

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
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('conferences.show', $conference) }}" class="btn btn-sm btn-outline-primary">
                                        {{ __('messages.conferences.actions.view') }}
                                    </a>

                                    @auth
                                        <a href="{{ route('conferences.edit', $conference) }}" class="btn btn-sm btn-outline-secondary">
                                            {{ __('messages.conferences.actions.edit') }}
                                        </a>

                                        <form method="POST" action="{{ route('conferences.destroy', $conference) }}"
                                              class="d-inline delete-form"
                                              data-title="{{ __('messages.conferences.confirm_delete.title') }}"
                                              data-text="{{ __('messages.conferences.confirm_delete.text') }}"
                                              data-confirm="{{ __('messages.conferences.confirm_delete.confirm') }}"
                                              data-cancel="{{ __('messages.conferences.confirm_delete.cancel') }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                {{ __('messages.conferences.actions.delete') }}
                                            </button>
                                        </form>
                                    @endauth
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection