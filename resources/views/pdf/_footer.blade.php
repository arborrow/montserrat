<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Montserrat Jesuit Retreat House Database</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet">

    <style>
        {!! file_get_contents(
            public_path(
                'build/' .
                    json_decode(file_get_contents(public_path('build/manifest.json')), true)[
                        'resources/assets/sass/pdf-style.scss'
                    ]['file'],
            ),
        ) !!}
    </style>

</head>

<body>

    <div class='pdf_footer' style="font-size:11pt; font-family:montserrat">
        @include('snippets.eoy_acknowledgment.en_US.footer')
    </div>
    <br />
</body>

</html>
