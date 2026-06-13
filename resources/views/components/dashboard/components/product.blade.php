@extends('components.dashboard.layouts.master')
@section('title', 'Products')
@section('content')
<style>
    table .descount{
        background: rgb(199, 252, 199);
        padding: 5px;
        border-radius: 10px;
        color: green;
        font-weight: 500;
    }
    .table button{
    background: none;
    border: none;
    padding: 0;
    margin: 0;
    font: inherit;
    color: inherit;
    cursor: pointer;
    }
</style>
    <div class="search">
        <form>
        <div class="input-group mb-3 w-25">
            <span class="input-group-text" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="1.3em"
                    height="1.3em" viewBox="0 0 24 24">
                    <path fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m20 20l-4.05-4.05m0 0a7 7 0 1 0-9.9-9.9a7 7 0 0 0 9.9 9.9" />
                </svg></span>
            <input type="search" class="form-control p-2" placeholder="Username" name="search" aria-label="Username"
                aria-describedby="basic-addon1">
        </div>
        </form>
    </div>
    <div class="product-list mt-3 shadow p-3 w-100 me-5" style="background-color: white; border-radius: 10px; ">
        <div class="table-header justify-content-between d-flex align-items-center mb-3">
            <h3>All Products</h3>
            <div class="button">
                <a href="{{ route('formInsert_product') }}" class="btn btn-primary"> 
                <span>
                <svg xmlns="http://www.w3.org/2000/svg" width="1.3em" height="1.3em" viewBox="0 0 20 20">
	            <path fill="#fff" d="M11 9V4H9v5H4v2h5v5h2v-5h5V9z" />
                </svg></span>    Add product</a>
            </div>
        </div>
        <div class="mb-2">
              @if (session('success'))
              <div class="alert alert-success">
                  {{ session('success') }}
              </div>
              @endif
      </div>
        <div class="table">
            <table class="table">
                <tr>
                    <th>ID</th>
                    <th>PRODUCT NAME</th>
                    <th>DESCRIPTION</th>
                    <th>QUANTITY IN STOCK</th>
                    <th>PRICE</th>
                    <th>DISCOUNT</th>
                    <th>STOCK</th>
                    <th>IMAGE</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
                @foreach ($data as $item)
                    <tr>
                        <td><span>{{ $item->id }}</span></td>
                        <td class="">
                            <img width="20" height="20" src="https://img.icons8.com/ultraviolet/40/open-box.png" alt="open-box"/>
                            <span>{{ $item->product_name }}</span>
                        </td>
                        <td>
                            <img width="19" height="19" src="https://img.icons8.com/ios-filled/50/table-of-content.png" alt="table-of-content"/>
                            <span>{{ $item->description }}</span>
                            
                        </td>
                        <td  class="">
                            <img width="20" height="20" src="https://img.icons8.com/color/48/how-many-quest.png" alt="how-many-quest"/>
                            <span>{{ $item->quantity }}</span>
                        </td>
                        <td class="gap-2">
                            $
                            <span>{{ $item->price }}</span>
                        </td>
                        <td><span class="descount">{{ $item->discount }} %</span></td>
                        <td>
                            <img width="20" height="20" src="https://img.icons8.com/ultraviolet/40/bullish.png" alt="bullish"/>
                            <span>{{ $item->stock }}</span>
                        </td>
                        <td>{{ $item->image }}</td>
                        <td>{{ $item->status }}</td>
                        <td class="d-flex gap-2">
                            <a href="">
                                <img width="25" height="25" src="https://img.icons8.com/external-kiranshastry-gradient-kiranshastry/64/external-edit-interface-kiranshastry-gradient-kiranshastry-2.png" alt="external-edit-interface-kiranshastry-gradient-kiranshastry-2"/>
                            </a>
                            <form action={{ route('delete' , $item->id) }} method="post">
                                @csrf
                                @method('DELETE')
                            <button type="submit" onclick="return confirm('are you sure to delete this product ?')">
                                <img width="25" height="25" src="https://img.icons8.com/pulsar-gradient/48/delete-trash.png" alt="delete-trash"/>

                            </button>
                            </form>
                        </td>
                        <td>{{ $item->created_at }}</td>
                        <td>{{ $item->updated_at }}</td>
                    </tr>
                @endforeach
            </table>
            <div class="">{{ $data->links() }}</div>
        </div>
    </div>

@endsection