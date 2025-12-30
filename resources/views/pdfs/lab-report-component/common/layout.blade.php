<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>Lab Report</title>
    <meta content="text/html; charset=utf-8" http-equiv="Content-Type" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link href="https://fonts.googleapis.com/css2?family=DejaVu+Sans&display=swap" rel="stylesheet">
    <style>
        @page {
            margin: 0 0;
        }

        /** Define now the real margins of every page in the PDF **/
        body {
            margin: 3cm 2cm 2cm;
        }

        /** Define the header rules **/
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 3cm;
        }

        /** Define the footer rules **/
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2cm;
        }

        table {
            page-break-inside: avoid;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
    </style>
</head>

<body>
    <!-- Report Header -->
    <header style="padding: 1rem">
        @include('pdfs.lab-report-component.common.header')
    </header>
    <!-- Report Header -->
    <!-- Report Footer -->
    <footer>
        @include('pdfs.lab-report-component.common.footer')
    </footer>
    <!-- Report Footer -->
    <!-- Report Body -->
    <main>
        @yield('content')
    </main>
    <!-- Report Body -->
    <!-- End -->
</body>

</html>
