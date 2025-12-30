@component('mail::message', ['name' => $user->first_name])
    <table aria-hidden="true" style="border:0;">
        <tbody>
            <tr>
                <td style="padding: 20px 0">
                    <div style="font-size: 16px; font-weight: 400; text-align: left;">
                        <p style="color: #151515; margin: 0; word-break: break-word;">
                            Your uDOSE unit will be installed soon, and we’re looking forward to getting you started.
                            To ensure a smooth setup, please download the Bluetooth Controller App on your mobile device
                            ahead of time.
                        </p>
                        <br>
                        <p style="color: #151515; margin: 0;">
                            For Apple devices:
                            <a href="https://apps.apple.com/us/app/udose-controller/id6443730076" rel="noopener"
                                target="_blank" style="color: #04723B; text-decoration: underline;">
                                Download the app here
                            </a>
                            <br>
                            For Android devices:
                            <a href="https://play.google.com/store/apps/details?id=au.com.ditagtech.screen" target="_blank"
                                rel="noopener"
                                style="color: #04723B;
                                text-decoration: underline;">
                                Download the app here
                            </a>
                        </p>
                        <br>
                        <p style="color: #151515; margin: 0;">
                            Once installed, you’ll need to log in using the credentials provided below.
                        </p>
                        <br>
                        <table aria-hidden="true" style="border:0;">
                            <tbody>
                                <tr>
                                    <td style="width: 100%; padding:8px 0; ">
                                        <h3
                                            style=" margin: 0;
                                        color: #6B778C;
                                        font-size: 14px;
                                        font-weight: 700;
                                        text-align: center; ">
                                            <span style="word-break: break-word">
                                                Account email:&nbsp;
                                                <strong style="color: #000">
                                                    <u>{{ $user->email }}</u>
                                                </strong>&nbsp;
                                            </span>
                                        </h3>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 100%; padding:8px 0; ">
                                        <h3
                                            style=" margin: 0;
                                        color: #6B778C;
                                        font-size: 14px;
                                        font-weight: 700;
                                        text-align: center; ">
                                            <span style="word-break: break-word">
                                                Temporary Password:&nbsp;
                                                <strong style="color: #000">{{ $password }}</strong>&nbsp;
                                            </span>
                                        </h3>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <br>
                        <p style="color: #151515; margin: 0;">
                            After installation, our field technicians will guide you through how to operate your uDOSE
                            unit using the app.
                        </p>
                        <br>
                        <p style="color: #151515; margin: 0;">
                            If you have any questions or need assistance, please don’t hesitate to contact our Customer
                            Support Specialist,
                            <strong>Leah Stollznow</strong>, at
                            <a href="tel:0459347693" style="color: #04723B; text-decoration: underline;">0459 347 693
                            </a> or
                            <a href="mailto:leah.stollznow@ditagtech.com.au"
                                style="color: #04723B;
                                text-decoration: underline;">leah.stollznow@ditagtech.com.au
                            </a>.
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
