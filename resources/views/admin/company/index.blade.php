<x-admin-app-layout>
    <section>
        <div class="section-body">
            <div class="card">
                <div class="p-3 form-group">
                    <div class="card-header d-flex justify-content-between">
                        <h2>{{$company->name ?? "Null"}}</h2>
                        @if (empty($company))
                            <a href="{{ route('admin.company.create') }}" class="btn btn-primary">Create</a>
                        @endif
                    </div>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Logo</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Phone</th>
                                <th>Action</th>
                            </tr>

                        </thead>
                        <tbody>
                            @if (!empty($company))
                                <tr>
                                    <td>1</td>
                                    <td>
                                        <img width="50" src="{{ asset($company->logo) }}" alt="">
                                    </td>
                                    <td>{{ $company->name }}</td>
                                    <td>{{ $company->email }}</td>
                                    <td>{{ $company->location }}</td>
                                    <td>{{ $company->phone }}</td>
                                    <td>
                                        <a href="{{ route('admin.company.edit', $company->id) }}"><i
                                                data-feather="edit"></i></a>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-admin-app-layout>
