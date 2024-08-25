<x-admin-app-layout>
    <section>
        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.product.update', $product->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('put')


                        <div class="card-header">
                            <h4>Edit Product</h4>
                        </div>


                        <div>
                            <div class="row">
                                <div class="form-group col-md-6 col-6">
                                    <label for="name">Name<span class="text-danger">*</span></label>
                                    <input id="name" name="name" type="text" class="form-control"
                                        value="{{ $product->name }}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror

                                </div>
                                <div class="form-group col-md-6 col-6">
                                    <label for="selling_price">Selling Price<span class="text-danger">*</span></label>
                                    <input id="selling_price" name="selling_price" type="number" class="form-control"
                                        value="{{ $product->selling_price }}">
                                    @error('selling_price')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror

                                </div>
                            </div>


                            <div class="row">
                                <div class="form-group col-md-6 col-6">
                                    <label for="discount_percent">Discount Percent<span
                                            class="text-danger">*</span></label>
                                    <input id="discount_percent" name="discount_percent" type="number"
                                        class="form-control" value="{{ $product->discount_percent }}">
                                    @error('discount_percent')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror

                                </div>

                                <div class="form-group col-md-6 col-6">
                                    <label for="image">Image<span class="text-danger">*</span></label>
                                    <input id="image" name="image" type="file" class="w-full rounded">
                                    <img width="60" src="{{ asset($product->image) }}" alt="">
                                    @error('image')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>


                            <div class="row">
                                <div class="form-group col-md-6 col-6">
                                    <label for="description">Description<span class="text-danger">*</span></label>
                                    <textarea id="description" name="description" type="number" class="form-control">{{ $product->description }}</textarea>
                                    @error('description')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror

                                </div>
                            </div>
                        </div>

                        <button class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-admin-app-layout>
