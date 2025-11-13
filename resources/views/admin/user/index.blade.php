
@extends('admin.layouts.app')
@section('content')
    <div class="card">
        <div class="card-header">
            <h5>{{ $title ?? '' }}</h5>
        </div>

        <div class="card-body">
            <div class="mb-3" align="right">
                <a href="{{ route('user.create') }}" class="btn btn-primary">Create User</a>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($datas as $key => $data)
                        <tr>
                            <th>{{ $key + 1 }}</th>
                            <th>{{ $data->name }}</th>
                            <th>{{ $data->email }}</th>
                            <th>
                                {{-- Tombol edit --}}
                                <a href="{{ route('user.edit',$data->id) }}"
                                    class="btn btn-sm btn-success btn-icon">
                                    <span class="tf-icons bx bx-pencil bx-22px"></span>
                                </a>

                                {{-- Tombol delete, menggunakan form karena ingin pake @method dan function nya destroy. Bisa pake a, tapi harus bikin function delete baru --}}
                                <form action="{{ route('user.destroy', $data->id) }}" method="post" class="d-inline">
                                    @method('delete')
                                    @csrf
                                    <button onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm btn-icon">
                                        <span class="tf-icons bx bx-trash bx-22px"></span>
                                    </button>
                                </form>
                            </th>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
