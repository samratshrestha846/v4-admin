@component('mail::message', ['name' => $user->first_name])
    <table aria-hidden="true" style="border:0;">
        <tbody>
            <tr>
                <td style="padding-bottom: 20px; text-align: center;">
                    <h2 style="font-size: 22px; font-weight: bold; color: #333333; margin: 0;">Your One-Time Code</h2>
                </td>
            </tr>
            <tr>
                <td style="padding-bottom: 20px; text-align: left;">
                    <p style="font-size: 16px; color: #555555; margin: 0; line-height: 1.6;">
                        We received a request to verify your identity. Use the following code to complete the process:
                    </p>
                </td>
            </tr>
            <tr>
                <td style="text-align: center; padding: 20px 0;">
                    <div
                        style="font-size: 28px; font-weight: bold; color: #04723B;
                        background: #e6f7ed; border-radius: 6px; padding: 15px; display: inline-block;">
                        {{ $otp }}
                    </div>
                </td>
            </tr>
            <tr>
                <td style="padding-bottom: 20px; text-align: center;">
                    <p style="font-size: 14px; color: #777777; margin: 0;">
                        Please use this code within the next <strong>15 minutes</strong>.
                    </p>
                </td>
            </tr>
            <tr>
                <td style="padding-top: 20px; text-align: left;">
                    <p style="font-size: 14px; color: #888888; margin: 0; line-height: 1.6;">
                        If you did not request this verification, please ignore this email.
                    </p>
                    <p style="font-size: 14px; color: #888888; margin: 0; line-height: 1.6;">
                        For additional help, contact us directly.
                    </p>
                </td>
            </tr>
        </tbody>
    </table>
@endcomponent
