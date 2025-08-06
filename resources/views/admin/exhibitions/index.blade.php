@extends('layouts.admin.main')

@section('title', 'Exhibitions')

@section('content')
    <main class="content">
        <div class="container-fluid p-0">

            <div class="row">
                <div class="col-6">
                    <h1 class="h3 mb-3">Exhibitions</h1>
                </div>
                <div class="col-6 text-end">
                    <a href="{{ route('admin.exhibitions.create') }}" class="btn btn-outline-primary">Create Exhibition</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            @include('partials.alerts')

                            @if ($exhibitions->count() > 0)
                                <table class="table table-bordered m-0">
                                    <thead>
                                        <tr>
                                            <th>Sr. No</th>
                                            <th>Title</th>
                                            <th>Start - End Dates</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($exhibitions as $exhibition)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $exhibition->title }}</td>
                                                <td>{{ $exhibition->start_date }} to {{ $exhibition->end_date }}</td>
                                                <td>
                                                    <span
                                                        class="badge
                                                        {{ $exhibition->live_status == 'upcoming'
                                                            ? 'bg-secondary'
                                                            : ($exhibition->live_status == 'ongoing'
                                                                ? 'bg-success'
                                                                : 'bg-danger') }}">
                                                        {{ ucfirst($exhibition->live_status) }}
                                                    </span>
                                                </td>

                                                <td>
                                                    {{-- <a href="{{ route('admin.exhibitions.show', $exhibition->id) }}"
                                                        class="btn btn-sm btn-info">
                                                        <i class="align-middle" data-feather="eye"></i>
                                                    </a> --}}
                                                    <a href="{{ route('admin.exhibitions.edit', $exhibition->id) }}"
                                                        class="btn btn-sm btn-primary">
                                                        <i class="align-middle" data-feather="edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.exhibitions.destroy', $exhibition->id) }}"
                                                        method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Are you sure you want to delete this exhibition?')">
                                                            <i class="align-middle" data-feather="trash-2"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="alert alert-info m-0">No exhibitions found.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection
