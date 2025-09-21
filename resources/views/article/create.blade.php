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
            <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" >
                @csrf
                <div class="mb-4">
                    <input type="text" name="name" class="form-control" placeholder="Name">
                    @error("name")
                         <span class="text-danger fs-6">{{ $errors->first() }}</span>
                    @enderror
                </div>
                <div class="mb-4">
                    <textarea name="description" class="form-control" rows="3" placeholder="description"></textarea>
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
                    <input type="text" name="price" class="form-control" placeholder="price">
                      @error("price")
                        <span class="text-danger fs-6">{{ $errors->first("price") }}</span>
                    @enderror
                </div>

                <div class="">
                    <input type="submit" class="form-control btn btn-dark" value="Add">
                </div>
            </form>
        </div>
    </div>
@endsection
