@extends("layouts.master")

@section('content')
    <div class="container shadow mt-5 py-4 rounded">
        <div class="d-flex">
            <h3 class="fs-5 pb-3 me-auto">show details </h3>
            <div>
               
                <a href="{{ route("articles.index") }}" class="btn btn-dark btn-sm">Back</a>
            </div>
        </div>
       <table class="table table-bordered border-info table-stripe table-hove r  ">
        <tr class="bg-light">


        <tr>
            <td>ID</td>
            <td>{{ $product->id }}</td>
        </tr>

        <tr>
            <td>designiation</td>
            <td>{{ $product->name }}</td>
        </tr>


        <tr>
            <td>description</td>
            <td>{{ $product->description }}</td>
        </tr>
        <tr>
            <td>prix</td>
            <td>{{ $product->price }}</td>
        </tr>

        <tr>
            <td>image</td>
            <td><img src="{{ asset($product->image) }}" width="200"></td>
        </tr>
     
       </table>
    </div>
@endsection

