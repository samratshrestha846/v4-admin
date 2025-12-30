@component('mail::message',['name' => $name])
Please find attached the lab report for the tests conducted on {{ $date->format('d/m/Y') }}. The report includes detailed results and analysis.

You can download the report using the following link: <a href="{{ $signedUrl }}">Download Lab Report</a>

Should you have any questions or require further clarification, Please don't hesitate to contact us.

Best regards,<br>
{{ config('app.name') }}
@endcomponent
