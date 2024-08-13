<x-admin-app-layout>
    <section>
        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.carousel.store') }}" enctype="multipart/form-data">
                        @csrf
                        @method('post')


                        <div class="card-header">
                            <h4>Create Carousel</h4>
                        </div>


                        <div>
                            <div class="row">
                                <div class="form-group col-md-6 col-6">
                                    <label for="title">Title<span class="text-danger">*</span></label>
                                    <input id="title" name="title" type="text" class="form-control"
                                        value="{{ old('title') }}">
                                    @error('title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror

                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6 col-6">
                                        <label for="image">Image<span class="text-danger">*</span></label>
                                        <input id="image" name="image" type="file" class="w-full rounded">
                                        @error('image')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>




                        </div>

                        <button class="btn btn-primary">Create</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-admin-app-layout>
