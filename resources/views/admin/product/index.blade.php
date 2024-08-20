<x-admin-app-layout>
    <section>
        <div class="section-body">
            <div class="card">
            @include('sweetalert::alert')
                <div class="form-group p-3">
                    <div class="card-header d-flex justify-content-between">
                        <h2>Products</h2>
                        <a href="{{ route('admin.product.create') }}" class="btn btn-primary">Create</a>
                    </div>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Selling Price</th>
                                <th>Discount Percent</th>
                                <th>Action</th>
                            </tr>

                        </thead>
                        <tbody>
                            @foreach ($products as $index => $product)
                                <tr>
                                    <td>{{ ++$index }}</td>
                                    <td>
                                        <img width="50" src="{{ asset($product->image) }}" alt="">
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td>Rs. {{ $product->selling_price }} /-</td>
                                    <td>{{ $product->discount_percent ? $product->discount_percent : 0 }} %</td>
                                    <td>
                                        <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST">
                                            @csrf
                                            @method('delete')
                                            <a href="{{ route('admin.product.edit', $product->id) }}"><i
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
