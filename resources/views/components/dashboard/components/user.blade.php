@extends('components.dashboard.layouts.master')
@section('title', 'users')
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
            <h3>All user</h3>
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
                    <th>USER NAME</th>
                    <th>EMAIL</th>
                    <th>PASSWORD</th>
                    <th>CREATED AT</th>
                    <th>UPDATED AT</th>
                </tr>
                @foreach ($user as $item)
                    <tr>
                        <td>
                            {{ $item->id }}
                        </td>
                        <td>
                        <img width="20" height="20" src="https://img.icons8.com/color/48/test-account.png" alt="test-account"/>
                        <span>{{ $item->name}}</span>
                        </td>
                        <td class="gap-2 ">
                           <img width="25" height="25" src="https://img.icons8.com/skeuomorphism/32/new-post.png" alt="new-post"/>

                            <span>{{ $item->email }}</span>

                        </td>
                        <td>
                            <img width="23" height="23" src="https://img.icons8.com/ultraviolet/40/private2.png" alt="private2"/>
                            <span>{{ $item->password }}</span>
                        </td>
                        <td>
                            <span>{{ $item->created_at }}</span>
                        </td>
                        <td>
                            <span>{{ $item->updated_at }}</span>
                        </td>
                       
                        {{-- <td class="d-flex gap-2">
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
                        </td> --}}
                    </tr>
                @endforeach
            </table>
        </div>
    </div>

@endsection