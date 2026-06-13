@extends('components.dashboard.layouts.master')
@section('title', 'Dashboard')
@section('content')
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>@yield('title')</title>
    </head>

    <body>
        <div class="contain">
            <div>
                <div class="text">
                    <h3>Beauty Bloom</h3>
                </div>
                <div class="account">

                </div>
            </div>
            <div class="row" style="gap: 90px;">
                {{-- col 1 --}}
                <div class="col-md-12 col-lg-4 col-12">
                    <div class="shadow dashboard-card p-3"
                        style="background-color: #3c7cf0; color: white; border-radius: 10px; width: 350px; height:170px;;">
                        <div class="wrap-icon d-flex gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.2em" viewBox="0 0 640 512">
                                <path fill="#fff"
                                    d="M144 0a80 80 0 1 1 0 160a80 80 0 1 1 0-160m368 0a80 80 0 1 1 0 160a80 80 0 1 1 0-160M0 298.7C0 239.8 47.8 192 106.7 192h42.7c15.9 0 31 3.5 44.6 9.7c-1.3 7.2-1.9 14.7-1.9 22.3c0 38.2 16.8 72.5 43.3 96H21.3C9.6 320 0 310.4 0 298.7M405.3 320h-.7c26.6-23.5 43.3-57.8 43.3-96c0-7.6-.7-15-1.9-22.3c13.6-6.3 28.7-9.7 44.6-9.7h42.7c58.9 0 106.7 47.8 106.7 106.7c0 11.8-9.6 21.3-21.3 21.3H405.4zM224 224a96 96 0 1 1 192 0a96 96 0 1 1-192 0m-96 261.3c0-73.6 59.7-133.3 133.3-133.3h117.3c73.7 0 133.4 59.7 133.4 133.3c0 14.7-11.9 26.7-26.7 26.7H154.6c-14.7 0-26.7-11.9-26.7-26.7z"
                                    strokeWidth={13} stroke="#fff"></path>
                            </svg>
                            <p> TOTAL USERS</p>
                        </div>
                        <h4>
                        </h4>
                    </div>
                </div>
                {{-- col 2 --}}
                <div class="col-md-12 col-lg-4 col-12">
                    <div class="shadow dashboard-card p-3"
                        style="background-color: #f9fafc; color: rgb(10, 10, 10); border-radius: 10px; width: 350px; height:170px;;">
                        <div class="wrap-icon d-flex gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.2em" viewBox="0 0 640 512">
                                <path fill="#fff"
                                    d="M144 0a80 80 0 1 1 0 160a80 80 0 1 1 0-160m368 0a80 80 0 1 1 0 160a80 80 0 1 1 0-160M0 298.7C0 239.8 47.8 192 106.7 192h42.7c15.9 0 31 3.5 44.6 9.7c-1.3 7.2-1.9 14.7-1.9 22.3c0 38.2 16.8 72.5 43.3 96H21.3C9.6 320 0 310.4 0 298.7M405.3 320h-.7c26.6-23.5 43.3-57.8 43.3-96c0-7.6-.7-15-1.9-22.3c13.6-6.3 28.7-9.7 44.6-9.7h42.7c58.9 0 106.7 47.8 106.7 106.7c0 11.8-9.6 21.3-21.3 21.3H405.4zM224 224a96 96 0 1 1 192 0a96 96 0 1 1-192 0m-96 261.3c0-73.6 59.7-133.3 133.3-133.3h117.3c73.7 0 133.4 59.7 133.4 133.3c0 14.7-11.9 26.7-26.7 26.7H154.6c-14.7 0-26.7-11.9-26.7-26.7z"
                                    strokeWidth={13} stroke="#fff"></path>
                            </svg>
                            <p> TOTAL USERS</p>
                        </div>
                        <h4>
                        </h4>
                    </div>
                </div>
                <div class="col-md-12 col-lg-4 col-12">
                    <div class="shadow dashboard-card p-3"
                        style="background-color: #f9fafc; color: rgb(10, 10, 10); border-radius: 10px; width: 350px; height:170px;;">
                        <div class="wrap-icon d-flex gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.2em" viewBox="0 0 640 512">
                                <path fill="#fff"
                                    d="M144 0a80 80 0 1 1 0 160a80 80 0 1 1 0-160m368 0a80 80 0 1 1 0 160a80 80 0 1 1 0-160M0 298.7C0 239.8 47.8 192 106.7 192h42.7c15.9 0 31 3.5 44.6 9.7c-1.3 7.2-1.9 14.7-1.9 22.3c0 38.2 16.8 72.5 43.3 96H21.3C9.6 320 0 310.4 0 298.7M405.3 320h-.7c26.6-23.5 43.3-57.8 43.3-96c0-7.6-.7-15-1.9-22.3c13.6-6.3 28.7-9.7 44.6-9.7h42.7c58.9 0 106.7 47.8 106.7 106.7c0 11.8-9.6 21.3-21.3 21.3H405.4zM224 224a96 96 0 1 1 192 0a96 96 0 1 1-192 0m-96 261.3c0-73.6 59.7-133.3 133.3-133.3h117.3c73.7 0 133.4 59.7 133.4 133.3c0 14.7-11.9 26.7-26.7 26.7H154.6c-14.7 0-26.7-11.9-26.7-26.7z"
                                    strokeWidth={13} stroke="#fff"></path>
                            </svg>
                            <p> TOTAL USERS</p>
                        </div>
                        <h4>
                        </h4>
                    </div>
                </div>
                <div class="col-md-12 col-lg-4 col-12">
                    <div class="shadow dashboard-card p-3"
                        style="background-color: #f9fafc; color: rgb(10, 10, 10); border-radius: 10px; width: 350px; height:170px;;">
                        <div class="wrap-icon d-flex gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.2em" viewBox="0 0 640 512">
                                <path fill="#fff"
                                    d="M144 0a80 80 0 1 1 0 160a80 80 0 1 1 0-160m368 0a80 80 0 1 1 0 160a80 80 0 1 1 0-160M0 298.7C0 239.8 47.8 192 106.7 192h42.7c15.9 0 31 3.5 44.6 9.7c-1.3 7.2-1.9 14.7-1.9 22.3c0 38.2 16.8 72.5 43.3 96H21.3C9.6 320 0 310.4 0 298.7M405.3 320h-.7c26.6-23.5 43.3-57.8 43.3-96c0-7.6-.7-15-1.9-22.3c13.6-6.3 28.7-9.7 44.6-9.7h42.7c58.9 0 106.7 47.8 106.7 106.7c0 11.8-9.6 21.3-21.3 21.3H405.4zM224 224a96 96 0 1 1 192 0a96 96 0 1 1-192 0m-96 261.3c0-73.6 59.7-133.3 133.3-133.3h117.3c73.7 0 133.4 59.7 133.4 133.3c0 14.7-11.9 26.7-26.7 26.7H154.6c-14.7 0-26.7-11.9-26.7-26.7z"
                                    strokeWidth={13} stroke="#fff"></path>
                            </svg>
                            <p> TOTAL USERS</p>
                        </div>
                        <h4>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </body>

    </html>
@endsection