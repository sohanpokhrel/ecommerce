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
                            <h4>Edit Your Store</h4>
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
                        <button class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-admin-app-layout>
