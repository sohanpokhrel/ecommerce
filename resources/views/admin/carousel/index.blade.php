<x-admin-app-layout>
    <section>
        <div class="section-body">
            <div class="card">
            @include('sweetalert::alert')
                <div class="form-group p-3">
                    <div class="card-header d-flex justify-content-between">
                        <h2>Carousels</h2>
                        <a href="{{ route('admin.carousel.create') }}" class="btn btn-primary">Create</a>
                    </div>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>

                        </thead>
                        <tbody>
                            @foreach ($carousels as $index => $carousel)
                                <tr>
                                    <td>{{ ++$index }}</td>
                                    <td>
                                        <img width="50" src="{{ asset($carousel->image) }}" alt="">
                                    </td>
                                    <td>{{ $carousel->title }}</td>
                                    <td>
                                        @if ($carousel->status == 1)
                                            <span class="badge badge-success">True</span>
                                        @else
                                            <span class="badge badge-danger">False</span>
                                        @endif

                                    </td>
                                    <td>
                                        <form action="{{ route('admin.carousel.destroy', $carousel->id) }}" method="POST">
                                            @csrf
                                            @method('delete')
                                            <a href="{{ route('admin.carousel.edit', $carousel->id) }}"><i
                                                    data-feather="edit"></i></a>
                                            <button class="text-decoration-none btn btn-danger mt-1">
                                                <i data-feather="minus-circle"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-admin-app-layout>
