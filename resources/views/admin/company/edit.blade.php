<x-admin-app-layout>
    <section>
        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.company.update', $company->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('put')


                        <div class="card-header">
                            <h4>Create Company Profile</h4>
                        </div>


                        <div>
                            <div class="row">
                                <div class="form-group col-md-6 col-6">
                                    <label for="name">Full Name<span class="text-danger">*</span></label>
                                    <input id="name" name="name" type="text" class="form-control"
                                        value="{{ $company->name }}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror

                                </div>
                                <div class="form-group col-md-6 col-6">
                                    <label for="phone">Phone<span class="text-danger">*</span></label>
                                    <input id="phone" name="phone" type="tel" class="form-control"
                                        value="{{ $company->phone }}">
                                    @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>


                        </div>



                        <div class="row">

                            <div class="form-group col-md-6 col-6">
                                <label for="location">Location<span class="text-danger">*</span></label>
                                <input id="location" name="location" type="text" class="form-control"
                                    value="{{ $company->location }}">
                                @error('location')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-6 col-6">
                                <label for="email">Email<span class="text-danger">*</span></label>
                                <input id="email" name="email" type="email" class="form-control"
                                    value="{{ $company->email }}">
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>



                        <div class="row">



                            <div class="form-group col-md-6 col-6">
                                <label for="facebook">Facebook</label>
                                <input id="facebook" name="facebook" type="text" class="form-control"
                                    value="{{ $company->facebook ?? ''}}">
                                @error('facebook')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-md-6 col-6">
                                <label for="youtube">Youtube</label>
                                <input id="youtube" name="youtube" type="text" class="form-control"
                                    value="{{ $company->youtube  ?? ''}}">
                                @error('youtube')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>


                        <div class="row">
                            <div class="form-group col-md-6 col-6">
                                <label for="x">X account</label>
                                <input id="x" name="x" type="text" class="form-control"
                                    value="{{ $company->x  ?? ''}}">
                                @error('x')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-md-6 col-6">
                                <label for="instagram">Instagram</label>
                                <input id="instagram" name="instagram" type="text" class="form-control"
                                    value="{{ $company->instagram  ?? ''}}">
                                @error('instagram')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6 col-6">
                                <label for="pan_num">Pan Number</label>
                                <input id="pan_num" name="pan_num" type="text" class="form-control"
                                    value="{{ $company->pan_num  ?? ''}}">
                                @error('pan_num')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-md-6 col-6">
                                <label for="reg_num">Reg. Number</label>
                                <input id="reg_num" name="reg_num" type="text" class="form-control"
                                    value="{{ $company->reg_num  ?? ''}}">
                                @error('reg_num')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6 col-6">
                                <label for="play_store_link">Play store</label>
                                <input id="play_store_link" name="play_store_link" type="play_store_link"
                                    class="form-control" value="{{ $company->play_store_link  ?? ''}}">
                                @error('play_store_link')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-md-6 col-6">
                                <label for="app_store_link">App store</label>
                                <input id="app_store_link" name="app_store_link" type="text" class="form-control"
                                    value="{{ $company->app_store_link  ?? ''}}">
                                @error('app_store_link')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>


                        <div class="row">
                            <div class="form-group col-md-6 col-6">
                                <label for="logo">Logo<span class="text-danger">*</span></label>
                                <input id="logo" name="logo" type="file" class="w-full rounded">
                                @error('logo')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                        <div class="">
                            <div class="form-group">
                                <label class="fs-6" for="terms">Terms<span class="text-danger">*</span></label>
                                <textarea id="terms" name="terms" class="form-control summernote" style="height: 100px">{{ $company->terms  ?? ''}}</textarea>
                            </div>
                            @error('terms')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>


                        <div class="">
                            <div class="form-group">
                                <label for="policy">Policy<span class="text-danger">*</span></label>
                                <textarea id="policy" name="policy" class="form-control summernote" style="height: 100px">{{ $company->policy  ?? ''}}</textarea>
                            </div>
                            @error('policy')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <button class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-admin-app-layout>
