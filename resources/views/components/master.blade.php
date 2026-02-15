<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('css/app.css')}}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .no-padding-margin {
            padding-left: 0 ;
            padding-right: 0 ;
            margin-left: 0 ;
            margin-right: 0 ;
        }
    </style>
</head>
<body >
    @include('includepart.nav')
    <title>{{$title}}</title>
    <main>
       <div class="row">
        <div class="col-12 mx-auto my-4">
            @include('includepart.messages')
        </div>
       </div>
        {{-- ya3ni rani bch n7ot lhné section esmha mai --}}
        <div class="m-3">
        {{$slot}}
    </div>
    </main>

    @include('includepart.footer')
   
</body>
</html>