<x-admin-app-layout>
    <section>
        <div class="section-body">
            <div class="card">
                <div class="form-group p-3">
                    <div class="card-header d-flex justify-content-between">
                        <h2>Stores</h2>
                        @if (empty($stores))
                            <a href="{{ route('admin.stores.index') }}" class="btn btn-primary">Create</a>
                        @endif
                    </div>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Phone</th>
                                <th>Action</th>
                            </tr>

                        </thead>
                        <tbody>
                                @foreach ($stores as $store)
                                <tr>
                                    <td>1</td>
                                    <td>
                                        <img width="50" src="{{ asset($store->image) }}" alt="">
                                    </td>
                                    <td>{{ $store->name }}</td>
                                    <td>{{ $store->email }}</td>
                                    <td>
                                        @if ($store->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif ($store->status == 'active')
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $store->phone }}</td>
                                    <td>
                                        <a href="{{ route('admin.stores.edit', $store->id) }}"><i
                                                data-feather="edit"></i></a>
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
