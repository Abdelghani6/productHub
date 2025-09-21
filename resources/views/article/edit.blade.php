@extends("layouts.master")

@section('content')
    <div class="container shadow mt-5  py-4 rounded" style="width: 40%">
       
         <div class="d-flex">
            <h3 class="fs-5 pb-3 me-auto">Add product</h3>
            <div>
                <a href="{{ route('articles.index') }}" class="btn btn-dark btn-sm">Back</a>
            </div>
        </div>

        <div >
            <form action="{{ route("articles.update",$product->id) }}" method="POST" enctype="multipart/form-data" >
                @csrf
                @method("PUT")
                <div class="mb-4">
                    <input type="text" name="name" class="form-control" placeholder="Name" value="{{ $product->name }}">
                    @error("designiation")
                         <span class="text-danger fs-6">{{ $errors->first() }}</span>
                    @enderror
                </div>
                <div class="mb-4">
                    <textarea name="description" class="form-control" rows="3" placeholder="description">{{ $product->description }}</textarea>
                      @error("description")
                        <span class="text-danger fs-6">{{ $errors->first("description") }}</span>
                    @enderror
                </div>
                 <div class="mb-4">
                    <input type="file" name="image" class="form-control" >
                    @error("image")
                        <span class="text-danger fs-6">{{ $errors->first("image") }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <input type="text" name="price" class="form-control" placeholder="price" value="{{ $product->price }}">
                      @error("price")
                        <span class="text-danger fs-6">{{ $errors->first("price") }}</span>
                    @enderror
                </div>

                <div class="">
                    <input type="submit" class="form-control btn btn-dark" value="<< Update >>">
                </div>
            </form>
        </div>
    </div>
@endsection
