@component('mail::message', ['name' => $user->first_name])
    <table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
        <tbody>
            <tr>
                <td style="padding: 10px 0;">
                    <div style="font-size: 16px; font-weight: 400; text-align: left;">
                        <p style="color: #151515; margin: 0; word-break: break-word;">
                            Thanks for getting in touch.&nbsp;
                        </p>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="padding: 10px 0;">
                    <div style="font-size: 16px; font-weight: 400; text-align: left;">
                        <p style="color: #151515; margin: 0; word-break: break-word;">
                            We have reset your password for you now, so please log in with the following details. &nbsp;
                        </p>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    <table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
        <tbody>
            <tr>
                <td style="padding: 10px 10px;">
                    <div align="center">
                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="80%">
                            <tbody>
                                <tr>
                                    <td style="font-size: 1px; line-height: 1px; border-top: 1px solid #dfe1e6;">
                                        <span style="word-break: break-word;">&hairsp;</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    <table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
        <tbody>
            <tr>
                <td style="width: 100%; padding: 8px 0;">
                    <h3 style="margin: 0; color: #6b778c; font-size: 14px; font-weight: 700; text-align: center;">
                        <span style="word-break: break-word;">
                            Account email:&nbsp;<strong style="color: #000;"><u>{{ $user->email }}</u></strong>&nbsp;
                        </span>
                    </h3>
                </td>
            </tr>
            <tr>
                <td style="width: 100%; padding: 8px 0;">
                    <h3 style="margin: 0; color: #6b778c; font-size: 14px; font-weight: 700; text-align: center;">
                        <span style="word-break: break-word;">Temporary Password:&nbsp;
                            <strong style="color: #000;">{{ $password }}</strong>&nbsp;
                        </span>
                    </h3>
                </td>
            </tr>
            <tr>
                <td align="center" style="width: 100%; padding: 8px 0;">
                    <a href="{{ config('app.frontend_url') .
                        '/auth/change-password?email=' .
                        urlencode($user->email) .
                        '&password=' .
                        urlencode($password) }}"
                        rel="noopener" target="_blank"
                        style="
                        background-color: #04723b;
                        color: #ffffff;
                        border-width: 1px;
                        border-style: solid;
                        border-color: transparent;
                        border-radius: 0;
                        display: inline-block;
                        font-size: 14px;
                        font-weight: 400;
                        padding: 8px 16px;
                        text-align: center;
                        text-decoration: none;
                    ">
                        <span style="font-size: 14px; display: inline-block; letter-spacing: normal;">
                            <span style="line-height: 28px;">CHANGE PASSWORD</span>
                        </span>
                    </a>
                </td>
            </tr>
        </tbody>
    </table>
    <table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
        <tbody>
            <tr>
                <td style="padding: 10px 0;">
                    <div style="font-size: 16px; font-weight: 400; text-align: left;">
                        <p style="color: #151515; margin: 0; word-break: break-word;">
                            Once you have logged in successfully, you can change your password from within your account. We
                            strongly recommend changing your password after you log in into your account. &nbsp;
                        </p>
                    </div>
                </td>
            </tr>
            <tr>
                <td style="padding: 10px 0;">
                    <div style="font-size: 16px; font-weight: 400; text-align: left;">
                        <p style="color: #151515; margin: 0; word-break: break-word;">
                            Let us know if there are any other queries. &nbsp;
                        </p>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    <table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
        <tbody>
            <tr>
                <td style="padding: 20px 0 5px; text-align: center;">
                    <p style="font-size: 11px; text-align: center; margin: 0;">
                        Download the uHUB app for access to your data and dashboard anytime, anywhere.
                        Everything you need, right at your fingertips!
                    </p>
                </td>
            </tr>
            <tr>
                <td style="padding: 10px 0 5px; text-align: center;">
                    <div align="center">
                        <table border="0" cellpadding="0" cellspacing="0" role="presentation"
                            style="mso-table-lspace: 0; mso-table-rspace: 0; display: inline-block;">
                            <tbody>
                                <tr>
                                    <td style="padding: 0 5px 0 5px;">
                                        <div
                                            style="
                                        padding: 12px;
                                        background: white;
                                        box-shadow: 0 8px 22px rgba(15, 71, 116, 0.1);
                                        border-radius: 50%;
                                        border: 1px solid #dfe1e6;">
                                            <a href="https://apps.apple.com/app/uhub/id1582954813" rel="noopener"
                                                target="_blank">
                                                <img src="{{ asset('assets/images/apple-store.png') }}" width="24"
                                                    height="auto" alt="Apple Store"
                                                    style="display: block; height: auto; border: 0;" />
                                            </a>
                                        </div>
                                    </td>
                                    <td style="padding: 0 5px 0 5px;">
                                        <div
                                            style="
                                        padding: 12px;
                                        background: white;
                                        box-shadow: 0 8px 22px rgba(15, 71, 116, 0.1);
                                        border-radius: 50%;
                                        border: 1px solid #dfe1e6;">
                                            <a href="https://play.google.com/store/apps/details?id=au.com.uhub"
                                                rel="noopener" target="_blank">
                                                <img src="{{ asset('assets/images/google-play-store.png') }}" width="24"
                                                    height="auto" alt="Google Play Store"
                                                    style="display: block; height: auto; border: 0;" />
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    <table width="100%" border="0" cellpadding="10" cellspacing="0" role="presentation">
        <tbody>
            <tr>
                <td>
                    <div align="center">
                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="90%">
                            <tbody>
                                <tr style="text-align: center;">
                                    <td width="40%">
                                        <hr style="border: 1px solid #dfe1e6;" />
                                    </td>
                                    <td style="font-size: 12px; color: #6b778c;" width="20%">and</td>
                                    <td width="40%">
                                        <hr style="border: 1px solid #dfe1e6;" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    <table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
        <tbody>
            <tr>
                <td style="padding: 20px 0 5px; text-align: center;">
                    <p style="font-size: 11px; text-align: center; margin: 0;">
                        Download the uHUB app for access to your data and dashboard anytime, anywhere.
                        Everything you need, right at your fingertips!
                    </p>
                </td>
            </tr>
            <tr>
                <td style="padding: 10px 0 5px; text-align: center;">
                    <div align="center">
                        <table border="0" cellpadding="0" cellspacing="0" role="presentation"
                            style="mso-table-lspace: 0; mso-table-rspace: 0; display: inline-block;">
                            <tbody>
                                <tr>
                                    <td style="padding: 0 5px 0 5px;">
                                        <div
                                            style="
                                        padding: 12px;
                                        background: white;
                                        box-shadow: 0 8px 22px rgba(15, 71, 116, 0.1);
                                        border-radius: 50%;
                                        border: 1px solid #dfe1e6;">
                                            <a href="https://apps.apple.com/app/udose-controller/id6443730076"
                                                rel="noopener" target="_blank">
                                                <img src="{{ asset('assets/images/apple-store.png') }}" width="24"
                                                    height="auto" alt="Apple Store"
                                                    style="display: block; height: auto; border: 0;" />
                                            </a>
                                        </div>
                                    </td>
                                    <td style="padding: 0 5px 0 5px;">
                                        <div
                                            style="
                                        padding: 12px;
                                        background: white;
                                        box-shadow: 0 8px 22px rgba(15, 71, 116, 0.1);
                                        border-radius: 50%;
                                        border: 1px solid #dfe1e6;">
                                            <a href="https://play.google.com/store/apps/details?id=au.com.ditagtech.screen"
                                                target="_blank" rel="noopener">
                                                <img src="{{ asset('assets/images/google-play-store.png') }}"
                                                    width="24" height="auto" alt="Google Play Store"
                                                    style="display: block; height: auto; border: 0;" />
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
@endcomponent
