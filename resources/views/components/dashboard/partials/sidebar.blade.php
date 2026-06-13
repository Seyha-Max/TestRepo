<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<style>
    ul li {
        list-style: none;
    }

    ul li a {
        text-decoration: none;
        font-size: 19px;
        color: rgb(241, 237, 237);
    }

    li {
        padding: 0px 10px;
    }

    li:hover {
        background-color: #73bbf1;
        border-radius: 7px;
    }

    .logout a {
        text-decoration: none;
        color: rgb(250, 244, 244);
        /* text-align: center; */
    }

    .logout h5 {
        padding: 10px 10px;
    }

    .logout h5:hover {
        background-color: #f87b7b;
        border-radius: 7px;
    }

    div svg {
        color: white;
    }

    svg.mt-3 {
        min-width: 1.3em;
        max-width: 1.3em;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dashboard svg {
        width: 1.7em !important;
        height: 1.7em !important;
    }
</style>

<body>
    <div>
        <div class="shadow p-3"
            style="width: 350px; height: calc(100vh - 70px); display: flex; flex-direction: column; background-color: rgb(77, 94, 243);">
            <div class="dashboard d-flex gap-3">
            </div>
            <ul class="line-height-5  mt-2" style="line-height: 50px">
                <li class="d-flex gap-3">
                    <svg class="mt-3" xmlns="http://www.w3.org/2000/svg" width="1.3em" height="1.3em"
                        viewBox="0 0 24 24">
                        <path fill="#fff"
                            d="M13 8V4q0-.425.288-.712T14 3h6q.425 0 .713.288T21 4v4q0 .425-.288.713T20 9h-6q-.425 0-.712-.288T13 8M3 12V4q0-.425.288-.712T4 3h6q.425 0 .713.288T11 4v8q0 .425-.288.713T10 13H4q-.425 0-.712-.288T3 12m10 8v-8q0-.425.288-.712T14 11h6q.425 0 .713.288T21 12v8q0 .425-.288.713T20 21h-6q-.425 0-.712-.288T13 20M3 20v-4q0-.425.288-.71２T4 １５h6q.４２５ ０ .７１３.２８８T１１ １６v４q０ .４２５-.２８８.７１３T１０ ２１H４q-.４２５ ０-.７１２-.２８８T３ ２０m２-９h４V５H５zm１０ ８h４v-６h-４zm０-１２h４V５h-４zM５ １９h４v-２H５zm４-２   " />
                    </svg>
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="d-flex gap-3">
                    <svg class="mt-3" xmlns="http://www.w3.org/2000/svg" width="1.3em" height="1.3em"
                        viewBox="0 0 16 16">
                        <path fill="#fff" d="M11 7c0 1.66-1.34 3-3 3S5 8.66 5 7s1.34-3 3-3s3 1.34 3 3" />
                        <path fill="#fff" fill-rule="evenodd"
                            d="M16 8c0 4.42-3.58 8-8 8s-8-3.58-8-8s3.58-8 8-8s8 3.58 8 8M4 13.75C4.16 13.484 5.71 11 7.99 11c2.27 0 3.83 2.49 3.99 2.75A6.98 6.98 0 0 0 14.99 8c0-3.87-3.13-7-7-7s-7 3.13-7 7c0 2.38 1.19 4.49 3.01 5.75"
                            clip-rule="evenodd" />
                    </svg>
                    <a href={{ route('user') }}>User</a>
                </li>
                <li class="d-flex gap-3">
                    <svg class="mt-3" xmlns="http://www.w3.org/2000/svg" width="1.3em" height="1.3em"
                        viewBox="0 0 32 32">
                        <path fill="#fff"
                            d="m6.76 6l.45.89L7.76 8H12v5H4V6zm.62-2H3a1 1 0 0 0-1 1v9a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H9l-.72-1.45a1 1 0 0 0-.9-.55m15.38 2l.45.89l.55 1.11H28v5h-8V6zm.62-2H19a1 1 0 0 0-1 1v9a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1h-4l-.72-1.45a1 1 0 0 0-.9-.55M6.76 19l.45.89l.55 1.11H12v5H4v-7zm.62-2H3a1 1 0 0 0-1 1v9a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1v-7a1 1 0 0 0-1-1H9l-.72-1.45a1 1 0 0 0-.9-.55m15.38 2l.45.89l.55 1.11H28v5h-8v-7zm.62-2H19a1 1 0 0 0-1 1v9a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1v-7a1 1 0 0 0-1-1h-4l-.72-1.45a1 1 0 0 0-.9-.55"
                            stroke-width="0.4" stroke="#fff" />
                    </svg>
                    <a href="{{ route('category') }}">Categories</a>
                </li>
                <li class="d-flex gap-3">
                    <svg class="mt-3" xmlns="http://www.w3.org/2000/svg" width="1.3em" height="1.3em"
                        viewBox="0 0 2048 2048">
                        <path fill="#fff"
                            d="M1024 1000v959l-64 32l-832-415V536l832-416l832 416v744h-128V680zm-64-736L719 384l621 314l245-122zm-64 1552v-816L256 680v816zM335 576l625 312l238-118l-622-314zm1073 1216v-128h640v128zm0-384h640v128h-640zm-256 640v-128h128v128zm0-512v-128h128v128zm0 256v-128h128v128zm-128 24h1zm384 232v-128h640v128z"
                            stroke-width="51" stroke="#fff" />
                    </svg>
                    <a href="{{ route('productlist') }}">Product list</a>
                </li>
                <li class="d-flex gap-3">
                    <svg class="mt-3" xmlns="http://www.w3.org/2000/svg" width="1.3em" height="1.3em"
                        viewBox="0 0 20 20">
                        <path fill="#fff"
                            d="M8.7 2.48a3.5 3.5 0 0 1 2.6 0l5.757 2.304c.57.227.943.779.943 1.392v4.08A5.48 5.48 0 0 0 14.5 9a5.48 5.48 0 0 0-4 1.725v-1.9l4.203-1.868a.5.5 0 1 0-.406-.914L10 7.952l-4.297-1.91a.5.5 0 1 0-.406.914L9.5 8.824v3.381A5.5 5.5 0 0 0 9 14.5c0 1.224.4 2.355 1.076 3.268a3.5 3.5 0 0 1-1.376-.25l-5.757-2.302A1.5 1.5 0 0 1 2 13.822V6.176a1.5 1.5 0 0 1 .943-1.392zM17 18.24a4.5 4.5 0 1 1-5-7.483a4.5 4.5 0 0 1 5 7.484m-2.146-6.094A.5.5 0 0 0 14 12.5V14h-1.5a.5.5 0 0 0 0 1H14v1.5a.5.5 0 0 0 1 0V15h1.5a.5.5 0 0 0 0-1H15v-1.5a.5.5 0 0 0-.146-.354" />
                    </svg>
                    <a href="{{ route('formInsert_product') }}">Add product</a>
                </li>
                <li class="d-flex gap-3">
                    <svg class="mt-3" xmlns="http://www.w3.org/2000/svg" width="1.3em" height="1.3em"
                        viewBox="0 0 24 24">
                        <path fill="#fff"
                            d="m21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.42l9 9c.36.36.86.58 1.41.58s1.05-.22 1.41-.59l7-7c.37-.36.59-.86.59-1.41s-.23-1.06-.59-1.42M5.5 7C4.67 7 4 6.33 4 5.5S4.67 4 5.5 4S7 4.67 7 5.5S6.33 7 5.5 7" />
                    </svg>
                    <a href="">Offer</a>
                </li>

            </ul>
            <div class="logout" style="margin-top: auto;">
                <h5 class="ms-3 d-flex gap-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1.3em" height="1.3em" viewBox="0 0 24 24">
                        <path fill="#fff"
                            d="M12 18.25a.75.75 0 0 0 0 1.5h6A1.75 1.75 0 0 0 19.75 18V6A1.75 1.75 0 0 0 18 4.25h-6a.75.75 0 0 0 0 1.5h6a.25.25 0 0 1 .25.25v12a.25.25 0 0 1-.25.25z" />
                        <path fill="#fff" fill-rule="evenodd"
                            d="M14.503 14.365c.69 0 1.25-.56 1.25-1.25v-2.24c0-.69-.56-1.25-1.25-1.25H9.89l-.02-.22l-.054-.556a1.227 1.227 0 0 0-1.751-.988a15 15 0 0 0-4.368 3.164l-.099.103a1.253 1.253 0 0 0 0 1.734l.1.103a15 15 0 0 0 4.367 3.164a1.227 1.227 0 0 0 1.751-.988l.054-.556l.02-.22zm-5.308-1.5a.75.75 0 0 0-.748.704q-.028.435-.07.871l-.016.162a13.6 13.6 0 0 1-3.516-2.607a13.6 13.6 0 0 1 3.516-2.607l.016.162q.042.435.07.871a.75.75 0 0 0 .748.704h5.058v1.74z"
                            clip-rule="evenodd" />
                    </svg>
                    <a href="{{ route('logout') }}">Logout</a>
                </h5>
            </div>
        </div>
    </div>

</body>

</html>