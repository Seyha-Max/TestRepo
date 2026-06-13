@extends('components.dashboard.layouts.master')
@section('title', 'Dashboard')
@section("content")
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
        <style>
            .form .input {
                flex-direction: column;
                display: flex;
                border: none;


            }

            .form .input input {
                padding: 10px;
                border: none;
                border: 1px solid rgb(196, 193, 193);
                border-radius: 10px 10px;
            }

            .form .input-group label {
                font-size: 18px;
                font-weight: 400;
            }
        </style>
    </head>

    <body>
        <div class="main d-flex gap-2">
            <div class="form p-4 shadow w-50">
                <div class="header">
                    <h3>add product shipping</h3>
                </div>
                <form class="form" action="{{ route('addproduct') }}" method="post">
                    @csrf
                    <div class="input">
                        <label class="label" for="">product name</label>
                        <input type="text" placeholder="product name" name="product_name">
                    </div>
                    <div class="input">
                        <label for="">Description</label>
                        <input type="text" placeholder="description" name="description">
                    </div>
                    <div class="input">
                        <label for="">Quantity</label>
                        <input type="number" placeholder="quantity" name="quantity">
                    </div>
                    <div class="input">
                        <label for="">product price</label>
                        <input type="number" placeholder="product price" name="price">
                    </div>
                    <div class="input">
                        <label for="">descount</label>
                        <input type="number" placeholder="product descount" name="discount">
                    </div>
                    <div class="input">
                        <label for="">stock</label>
                        <input type="number" placeholder="stock" name="stock">
                    </div>
                    <div class="input">
                        <label for="">product image</label>
                        <input type="file" placeholder="image" name="image">
                    </div><br>

                    <button class="btn btn-primary" type="submit">submit</button>
                </form>
            </div>
            <div class="leftside shadow w-50">
                <h3>text content</h3>
            </div>
        </div>
    </body>

    </html>
@endsection