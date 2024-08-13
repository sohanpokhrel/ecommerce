<x-admin-app-layout>
    <section>
        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.carousel.update', $carousel->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('put')

                        <div class="card-header">
                            <h4>Edit Carousel</h4>
                        </div>


                        <div>
                            <div class="row">
                                <div class="form-group col-md-6 col-6">
                                    <label for="title">Title<span class="text-danger">*</span></label>
                                    <input id="title" name="title" type="text" class="form-control"
                                        value="{{ $carousel->title }}">
                                    @error('title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6 col-6">
                                    <label for="status">Status<span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="1" {{$carousel->status == 1 ? 'selected' : ''}}>True</option>
                                        <option value="0" {{$carousel->status == 0 ? 'selected' : ''}}>False</option>
                                    </select>
                                </div>

                            </div>
                                <div class="row">
                                    <div class="form-group col-md-6 col-6">
                                        <label for="image">Image<span class="text-danger">*</span></label>
                                        <input id="image" name="image" type="file" class="w-full rounded">
                                        <div>
                                            <img width="100" src="{{asset($carousel->image)}}" alt="">
                                        </div>
                                        @error('image')
                                            <div class="text-danger">{{ $message }}</div>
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
