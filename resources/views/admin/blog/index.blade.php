
@extends('admin.layouts.app')
@section('content')
    <div class="card">
        <div class="card-header">
            <h5>{{ $title ?? '' }}</h5>
        </div>

        <div class="card-body">
            <div class="mb-3" align="right">
                <a href="{{ route('blog.create') }}" class="btn btn-primary">Create Blog</a>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Photo</th>
                        <th>Category</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($datas as $key => $data)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $data->photo ) }}" alt="" width="100">
                            </td>
                            <td>{{ $data->category->name }}</td>
                            <td>{{ $data->title }}</td>
                            <td>{{ $data->content }}</td>
                            <td>
                                {{-- Tombol edit --}}
                                <a href="{{ route('blog.edit',$data->id) }}"
                                    class="btn btn-sm btn-success btn-icon">
                                    <span class="tf-icons bx bx-pencil bx-22px"></span>
                                </a>

                                {{-- Tombol delete, menggunakan form karena ingin pake @method dan function nya destroy. Bisa pake a, tapi harus bikin function delete baru --}}
                                <form action="{{ route('blog.destroy', $data->id) }}" method="post" class="d-inline">
                                    @method('delete')
                                    @csrf
                                    <button onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm btn-icon">
                                        <span class="tf-icons bx bx-trash bx-22px"></span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
