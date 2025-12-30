@component('mail::message', ['name' => $customer->business_name ?? ''])
    <table style="border: 0" role="presentation">
        <tbody>
        <tr>
            <td style="padding: 20px 0">
                <div style="font-size: 16px; font-weight: 400; text-align: left;">
                    <p style="color: #151515; margin: 0; word-break: break-word;">
                        Hello {{ $customer->business_name ?? 'Customer' }},
                    </p>
                    <br>
                    <p style="color: #151515; margin: 0; word-break: break-word;">
                        Your credit account has been initiated. To proceed, please click the link below to access your
                        credit account details and complete any required actions.
                    </p>
                    <br>
                    <p style="color: #151515; margin: 0;">
                        You can access your credit account here:
                    </p>
                    <br>
                    <table role="presentation" style="border: 0">
                        <tbody>
                        <tr>
                            <td style="padding: 8px 0; margin: 0 auto;">
                                <a href="{{ $shortUrl }}"
                                   target="_blank"
                                   rel="noopener"
                                   style="display: inline-block;
                                   padding: 12px 24px;
                                   background-color: #04723B;
                                   color: #ffffff;
                                   text-decoration: none;
                                   border-radius: 6px;
                                   font-weight: bold;"
                                >
                                    Access Credit Account Link
                                </a>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    <br>
                    <p style="color: #151515; margin: 0;">
                        This link will remain active for 30 days from today.
                    </p>
                    <br>
                    <p style="color: #151515; margin: 0;">
                        If you have any questions or need assistance, please don’t hesitate to contact our Customer
                        Support Specialist,
                        <strong>Leah Stollznow</strong>, at <a href="tel:0459347693"
                                                               style="color: #04723B; text-decoration: underline;">0459
                            347 693</a> or
                        <a href="mailto:leah.stollznow@ditagtech.com.au"
                           style="color: #04723B; text-decoration: underline;">leah.stollznow@ditagtech.com.au</a>.
                    </p>
                    <br>
                    <p style="color: #151515; margin: 0;">
                        Thank you for choosing DIT AgTech – we’re here to support you every step of the way.
                    </p>
                </div>
            </td>
        </tr>
        </tbody>
    </table>
@endcomponent
