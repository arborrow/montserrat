<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Gift Certificate for Montserrat Jesuit Retreat House</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://fonts.googleapis.com/css?family=Montserrat' rel="stylesheet" type="text/css" media="all" />
    <style>
        {!! file_get_contents(
            public_path(
                'build/' .
                    json_decode(file_get_contents(public_path('build/manifest.json')), true)[
                        'resources/assets/sass/pdf-certificate.scss'
                    ]['file'],
            ),
        ) !!}
    </style>

</head>

<body>
    @yield('content')
</body>

</html>
