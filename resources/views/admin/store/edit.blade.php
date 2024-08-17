<x-admin-app-layout>
    <section>
        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.stores.update', $stores->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('put')


                        <div class="card-header">
                            <h4>Edit Stores</h4>
                        </div>


                        <div>
                            <div class="row">
                                <div class="form-group col-md-6 col-6">
                                    <label for="name">Full Name<span class="text-danger">*</span></label>
                                    <input id="name" name="name" type="text" class="form-control"
                                        value="{{ $stores->name }}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror

                                </div>
                                <div class="form-group col-md-6 col-6">
                                    <label for="phone">Phone<span class="text-danger">*</span></label>
                                    <input id="phone" name="phone" type="tel" class="form-control"
                                        value="{{ $stores->phone }}">
                                    @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>


                        </div>



                        <div class="row">

                            <div class="form-group col-md-6 col-6">
                                <label for="address">Address<span class="text-danger">*</span></label>
                                <input id="address" name="address" type="text" class="form-control"
                                    value="{{ $stores->address }}">
                                @error('address')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-6 col-6">
                                <label for="email">Email<span class="text-danger">*</span></label>
                                <input id="email" name="email" type="email" class="form-control"
                                    value="{{ $stores->email }}">
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>



                        <div class="row">
                            <div class="form-group col-md-6 col-6">
                                <label for="status">Status<span class="text-danger">*</span></label>
                                <select class="form-control" name="status" id="status">
                                    <option value="pending" {{$stores->status == 'pending' ? 'selected' : ''}}>Pending</option>
                                    <option value="inactive" {{$stores->status == 'inactive' ? 'selected' : ''}}>Inactive</option>
                                    <option value="active" {{$stores->status == 'active' ? 'selected' : ''}}>Active</option>
                                </select>
                                @error('status')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-6 col-6">
                                <label for="image">Logo<span class="text-danger">*</span></label>
                                <input id="image" name="image" type="file" class="w-full rounded">
                                @error('image')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>  
                        </div>
                        <button class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-admin-app-layout>
