@extends("layouts.master")

@section('content')
    <div class="container shadow mt-5 py-4 rounded">
        <div class="d-flex">
            <h3 class="fs-5 pb-3 me-auto">All trashed products</h3>
            <div>
               
                <a href="{{ route("articles.index") }}" class="btn btn-dark btn-sm">Back</a>
            </div>
        </div>
       <table class="table table-bordered border-info table-stripe table-hove r  ">
        <tr class="bg-light">
            <th>#</th>
            <th>Name</th>
            <th>description</th>
            <th>Price</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
        @if (count($products) !=0)
                    @foreach ($products as $key=>$product )
            
        <tr>
            <td style="width: 3%;">
                {{ $key+1 }}
            </td>
            
            <td style="width: 20%;">
               
                {{ strlen($product->name) >20 ? substr($product->name,0,20)."...": $product->name}}
            </td>
            <td style="width: 50%;">
                {{ strlen($product->description) >100 ? substr($product->description,0,100)."...": $product->description}}
            </td>
            <td style="width: 10%;">
               {{ $product->price ." DH" }}
            </td>
            
            <td style="width: auto;">
               <img src='{{ asset("$product->image") }}' width="100">
            </td>
            
            <td style="width: 30%;" >
                
                <div class="btn-group">
                    <a href="{{ route("articles.restore",$product->id) }}" class="btn btn-success shadow-sm me-2   btn-sm ">restore</a>
               <form action="{{ route('articles.forceDelete',$product->id) }}" method="post">
                @csrf
                @method("DELETE")

                <button type="submit" class="btn btn-danger btn-sm">delete</button>
               </form>
                </div>
            </td>
        </tr>
        @endforeach
        @else
            <tr>
                <td colspan="6" class="text-warning fw-bold text-center ">No data founded!</td>
            </tr>
        @endif


       </table>
       <div>
       
       </div>
    </div>
@endsection
