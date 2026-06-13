@extends('components.dashboard.layouts.master')
@section('title', 'category')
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
        <div class="input-group mb-3 w-25">
            <span class="input-group-text" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="1.3em"
                    height="1.3em" viewBox="0 0 24 24">
                    <path fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m20 20l-4.05-4.05m0 0a7 7 0 1 0-9.9-9.9a7 7 0 0 0 9.9 9.9" />
                </svg></span>
            <input type="text" class="form-control p-2" placeholder="Username" aria-label="Username"
                aria-describedby="basic-addon1">
        </div>
    </div>
    <div class="product-list mt-3 shadow p-3 w-100 me-5" style="background-color: white; border-radius: 10px; ">
        <div class="table-header justify-content-between d-flex align-items-center mb-3">
            <h3>All Category</h3>
            <div class="button">
                <a href="{{ route('formInsert_product') }}" class="btn btn-primary"> 
                <span>
                <svg xmlns="http://www.w3.org/2000/svg" width="1.3em" height="1.3em" viewBox="0 0 20 20">
	            <path fill="#fff" d="M11 9V4H9v5H4v2h5v5h2v-5h5V9z" />
                </svg></span>    Add Category</a>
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
                    <th>CATEGORY NAME</th>
                    <th>DESCRIPTION</th>
                    <th>ACTION</th>
                </tr>
                @foreach ($data as $item)
                    <tr>
                        <td><span>{{ $item->id }}</span></td>
                        <td class="gap-2 d-flex"><svg class="mt-1" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 32 32">
	                    <path d="M0 0h32v32H0z" fill="none" />
	                    <path fill="#4c92df" d="m6.76 6l.45.89L7.76 8H12v5H4V6zm.62-2H3a1 1 0 0 0-1 1v9a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H9l-.72-1.45a1 1 0 0 0-.9-.55m15.38 2l.45.89l.55 1.11H28v5h-8V6zm.62-2H19a1 1 0 0 0-1 1v9a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1h-4l-.72-1.45a1 1 0 0 0-.9-.55M6.76 19l.45.89l.55 1.11H12v5H4v-7zm.62-2H3a1 1 0 0 0-1 1v9a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1v-7a1 1 0 0 0-1-1H9l-.72-1.45a1 1 0 0 0-.9-.55m15.38 2l.45.89l.55 1.11H28v5h-8v-7zm.62-2H19a1 1 0 0 0-1 1v9a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1v-7a1 1 0 0 0-1-1h-4l-.72-1.45a1 1 0 0 0-.9-.55" />
                        </svg>

                        <span>{{ $item->category_name }}</span>
                        </td>
                        <td class="gap-2 ">
                           <svg class="" xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 24 24">
	                        <path d="M0 0h24v24H0z" fill="none" />
	                        <path fill="#4c92df" d="M9 17.5h6q.214 0 .357-.143T15.5 17t-.143-.357T15 16.5H9q-.213 0-.357.143T8.5 17t.143.357T9 17.5m0-4h6q.214 0 .357-.143T15.5 13t-.143-.357T15 12.5H9q-.213 0-.357.143T8.5 13t.143.357T9 13.5M6.616 21q-.691 0-1.153-.462T5 19.385V4.615q0-.69.463-1.152T6.616 3h7.213q.323 0 .628.13t.522.349L18.52 7.02q.217.218.348.522t.131.628v11.214q0 .69-.463 1.153T17.385 21zM14 7.192V4H6.616q-.231 0-.424.192T6 4.615v14.77q0 .23.192.423t.423.192h10.77q.23 0 .423-.192t.192-.424V8h-3.192q-.349 0-.578-.23T14 7.192M6 4v4zv16z" />
                            </svg>

                            <span>{{ $item->description }}</span>

                        </td>
                       
                        <td class="d-flex gap-2">
                            <a href="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" viewBox="0 0 16 16">
                                	<path d="M0 0h16v16H0z" fill="none" />
                                	<path fill="none" stroke="#4addf1" d="M2 13.5h12M3.775 8.217L9.992 2l2.122 2.121l-6.217 6.217l-2.567.556z" />
                                </svg>
                            </a>
                            <form action={{ route('delete' , $item->id) }} method="post">
                                @csrf
                                @method('DELETE')
                            <button type="submit" onclick="return confirm('are you sure to delete this category ?')"><svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" viewBox="0 0 24 24">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path fill="#f42d33" d="M7.616 20q-.667 0-1.141-.475T6 18.386V6h-.5q-.213 0-.356-.144T5 5.499t.144-.356T5.5 5H9q0-.31.23-.54t.54-.23h4.46q.31 0 .54.23T15 5h3.5q.213 0 .356.144t.144.357t-.144.356T18.5 6H18v12.385q0 .666-.475 1.14t-1.14.475zM17 6H7v12.385q0 .269.173.442t.443.173h8.769q.269 0 .442-.173t.173-.442zm-6.335 10.856q.143-.144.143-.356v-8q0-.213-.144-.356T10.307 8t-.356.144t-.143.356v8q0 .213.144.356q.144.144.356.144q.213 0 .357-.144m3.384 0q.143-.144.143-.356v-8q0-.213-.144-.356Q13.904 8 13.692 8q-.213 0-.357.144t-.143.356v8q0 .213.144.356t.357.144t.356-.144M7 6v13z" />
                            </svg>

                            </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>

@endsection