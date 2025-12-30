@php
    use Carbon\Carbon;
@endphp
    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <link rel="shortcut icon" href=""/>
    <link rel="icon" type="image/x-icon" href="https://uhub.ditagtech.com/favicon.ico"/>
    <title>uDOSE</title>
</head>
<body style="background-color: #e3e8ef; margin: 0; padding: 0; text-align: center;">
<table aria-hidden="true"
       style="border: none;height: 100%; width: 100%; border-collapse: collapse; background-color: #e3e8ef;">
    <tbody>
    <tr>
        <td align="center" valign="top">
            <table style="border: none; width: 100%; border-collapse: collapse; max-width: 660px" aria-hidden="true">
                <tbody>
                <tr>
                    <td style="background-color: #e3e8ef; vertical-align: top;">
                        <!-- Header Section -->
                        <table style="text-align: center; border: none;  border-collapse: collapse;" aria-hidden="true">
                            <tbody>
                            <tr>
                                <td style="padding: 20px 20px 12px 20px; vertical-align: top; width:100%">
                                    <img width="50" height="auto"
                                         style="width: 50px; height: auto; max-width: 50px !important;
                                             display: block; margin: 0 auto;"
                                         alt="" src="https://uhub.ditagtech.com/favicon.ico" role="presentation"/>
                                    <p style="
                                        font-family: 'Intel', 'Helvetica Neue', Helvetica, Arial, sans-serif;
                                        text-align: center; font-size: 16px; margin: 10px 0;">
                                        Good Day <strong>{{ $name }}</strong>.
                                    </p>
                                </td>
                            </tr>
                            </tbody>
                        </table>

                        <!-- Main Content Section -->
                        <table style="border: none; width: 100%; border-collapse: collapse;" aria-hidden="true">
                            <tbody>
                            <tr>
                                <td style="padding: 10px 20px; vertical-align: top;">
                                    <div
                                        style="width: 80%;
                                            margin: 10px auto; background: #fff; border-top: 3px solid #005b49;
                                            padding: 50px; font-size: 16px; border-radius: 8px;
                                            box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                        <p
                                            style="
                                                font-family: 'Nunito', 'Helvetica Neue', Helvetica, Arial, sans-serif;
                                                font-weight: 600; margin-bottom: 20px;">
                                            Please be advised a Ceres Tag Alert has been detected by our system.
                                        </p>

                                        <!-- Alert Info Box -->
                                        <div
                                            style="background-color: #00a4c7; padding: 20px; border-radius: 8px;
                                                margin: 20px 0;">
                                            <p style="
                                                font-family: 'Nunito', 'Helvetica Neue', Helvetica, Arial, sans-serif;
                                                font-weight: 600; color: #fff; margin: 5px 0;">
                                                VID: <span
                                                    style="margin-left: 4px;">{{ $alert->ceresTag->vid }}</span>
                                            </p>
                                            <p style="
                                                font-family: 'Nunito', 'Helvetica Neue', Helvetica, Arial, sans-serif;
                                                font-weight: 600; color: #fff; margin: 5px 0;">
                                                Alert Type: <span
                                                    style="margin-left: 4px;">{{ $alert->alert_type }}</span>
                                            </p>
                                            <p style="
                                                font-family: 'Nunito', 'Helvetica Neue', Helvetica, Arial, sans-serif;
                                                font-weight: 600; color: #fff; margin: 5px 0;">
                                                Alert Time: <span
                                                    style="margin-left: 4px;">
                                                        {{
                                                        Carbon::parse($alert->alert_timestamp)
                                                        ->setTimezone('Australia/Brisbane')
                                                        ->format("jS M Y H:i:s ")
                                                        }}
                                                    </span>
                                            </p>
                                            <p
                                                style="
                                                    font-family: 'Nunito', 'Helvetica Neue', Helvetica, Arial,
                                                    sans-serif;
                                                    font-weight: 600; color: #fff; margin: 5px 0;">
                                                Property:
                                                <span
                                                    style="margin-left: 4px;">{{ $alert->customerProperty?->name }}
                                                    </span>
                                            </p>
                                        </div>

                                        <p style="
                                            font-family: 'Nunito', 'Helvetica Neue', Helvetica, Arial, sans-serif;
                                            font-weight: 600; margin: 20px 0;">
                                            We advise you to review the alert message and take any required actions
                                            as soon as possible.
                                        </p>

                                        <p style="
                                            font-family: 'Nunito', 'Helvetica Neue', Helvetica, Arial, sans-serif;
                                            font-weight: 600; margin: 20px 0;">
                                            If further instruction is required, please contact
                                            <a href="https://uhub.ditagtech.com" target="_blank"
                                               rel="noopener"
                                               style="
                                                   font-family: 'Nunito','Helvetica Neue', Helvetica, Arial, sans-serif;
                                                   color: #174889; font-weight: 600; text-decoration: none;"
                                               onMouseOver="this.style.color='#04723B'"
                                               onMouseOut="this.style.color='#174889'">DITAgTech</a>.
                                        </p>

                                        <p style="
                                            font-family: 'Nunito', 'Helvetica Neue', Helvetica, Arial, sans-serif;
                                            color: #666666; margin: 20px 0 5px 0;">
                                            Thank you,</p>
                                        <p style="
                                            font-family: 'Nunito', 'Helvetica Neue', Helvetica, Arial, sans-serif;
                                            color: #666666; margin: 0;">
                                            uHUB Dashboard - DIT AgTech</p>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </table>

                        <!-- Logo Section -->
                        <table style="border: none; width: 100%; border-collapse: collapse;" aria-hidden="true">
                            <tbody>
                            <tr>
                                <td style="padding: 10px 20px; vertical-align: top;">
                                    <div style="width: 100%; text-align: center;">
                                        <img width="300" height="auto"
                                             style="width: 300px; height: auto; max-width: 300px !important;
                                                 display: block; margin: 0 auto;"
                                             alt=""
                                             src="https://ditagtech.com.au/wp-content/uploads/2021/01/
                                                 DIT-AgTECH-Logo-Head-2.png"
                                             role="presentation"/>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </table>

                        <!-- Social Media Icons -->
                        <table style="border: none; width: 100%; border-collapse: collapse;" aria-hidden="true">
                            <tbody>
                            <tr>
                                <td style="padding: 10px 20px;">
                                    <div
                                        style="display: flex; gap: 6px; justify-content: center;
                                            align-items: center;">
                                            <span><img src="facebook.png" alt="" target="_blank"
                                                       style="width: 32px; height: 32px; display: block;"/></span>
                                        <span><img src="instagram.png" alt="" target="_blank"
                                                   style="width: 32px; height: 32px; display: block;"/></span>
                                        <span><img src="twiter.png" alt="" target="_blank"
                                                   style="width: 32px; height: 32px; display: block;"/></span>
                                        <span><img src="linkedin.png" alt="" target="_blank"
                                                   style="width: 32px; height: 32px; display: block;"/></span>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </table>

                        <!-- Footer Section -->
                        <table aria-hidden="true" style="border: none; width: 100%; border-collapse: collapse;">
                            <tbody>
                            <tr>
                                <td style="padding: 10px 20px;">
                                    <p style="font-family: 'Nunito', 'Helvetica Neue', Helvetica, Arial, sans-serif;
                                        text-align: center; color: #174889; font-size: 14px; margin: 10px 0;">
                                        We acknowledge the Traditional Owners of the land on which we work and
                                        recognise their continued custodianship and connection to the land, waters
                                        and community.
                                    </p>
                                    <p style="font-family: 'Nunito', 'Helvetica Neue', Helvetica, Arial, sans-serif;
                                        text-align: center; font-size: 14px; color: #666666;
                                        margin: 10px 0; line-height: 1.4;">
                                        This correspondence is for the named persons only. It may contain
                                        confidential or privileged information or both. No confidentiality or DIT
                                        privilege is waived or lost by any mis-transmission. If you receive this
                                        correspondence in error, please delete it from your system immediately and
                                        notify the sender. You must not disclose, copy or relay on any part of this
                                        correspondence, if you are not the intended recipient. Any opinions
                                        expressed in this message are those of the individual sender except where
                                        the sender expressly, and with the authority, states them to be the opinions
                                        of the writer. Please consider the environment before printing this email
                                        you will save 5g of paper, 250mL of water and at least 35gm of CO2
                                    </p>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>
    </tbody>
</table>
</body>
</html>
