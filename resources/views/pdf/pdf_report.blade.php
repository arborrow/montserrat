<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Montserrat Jesuit Retreat House Database</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link  href='https://fonts.googleapis.com/css?family=Montserrat' rel="stylesheet" href="{{ asset('dist/pdf-style.css') }}" type="text/css" media="all" />
<style>
    @page {
        margin: 35px 35px 85px 35px;
    }

    .eoy-footer {
        position: fixed;
        bottom: -55px;
        left: 0;
        right: 0;
        font-size: 9pt;
        text-align: center;
    }

    .eoy-footer table {
        width: 100%;
        border-collapse: collapse;
    }
</style>
    </head>

    <body>
        @yield('content')
    </body>
</html>
