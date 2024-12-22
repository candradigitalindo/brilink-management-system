@extends('layouts.app')

@section('title', 'Petugas')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Data Petugas</h1>
                <div class="section-header-breadcrumb">

                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <a href="{{ route('admin.create') }}" class="btn btn-primary">Tambah Petugas</a>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table-striped table-md table">
                                        <thead>
                                            <th>Nama</th>
                                            <th>Username</th>
                                            <th>Kode Loket</th>
                                            <th>Reset Password</th>
                                            <th>Action</th>
                                        </thead>
                                        <tbody>
                                            @forelse ($admins as $admin)
                                                <tr>
                                                    <td>{{ $admin->name }}</td>
                                                    <td>{{ $admin->username }}</td>
                                                    <td>{{ $admin->kode_loket }}</td>

                                                    <td>
                                                        <a href="{{ route('admin.show', $admin->id) }}"
                                                            class="btn btn-primary mb-2">Reset Password</a>

                                                    </td>

                                                    <td>
                                                        <a href="{{ route('admin.edit', $admin->id) }}"
                                                            class="btn btn-primary">Edit</a>

                                                        <a href="{{ route('admin.destroy', $admin->id) }}"
                                                            class="btn btn-danger" data-confirm-delete="true">Hapus</a>
                                                    </td>

                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center">Data Kosong</td>
                                                </tr>
                                            @endforelse
                                        </tbody>


                                    </table>
                                </div>
                            </div>
                            <div class="text-xs-center">{{ $admins->links('pagination::bootstrap-4') }}</div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
    <script src="{{ asset('library/jquery-ui-dist/jquery-ui.min.js') }}"></script>

    <!-- Page Specific JS File -->
    <script src="{{ asset('js/page/components-table.js') }}"></script>
@endpush
