@component('mail::layout')
    {{-- Header --}}
    @slot('header')
        @component('mail::header', ['url' => config('app.url')])
            <tr>
                <td class="header">
                    <a href="{{ config('app.url') }}" style="display: inline-block;">
                            <img src="{{asset('assets/images/DIT-dinker.png')}}" class="logo" alt="DIT Agtech Logo">
                    </a>
                </td>
            </tr>
            <tr>
                <td>
                    <h1 style="text-align: center; font-size: 24px" >
                        <span style="font-weight: 400">
                            Good Day <strong>{{$name}} !</strong>
                        </span >
                    </h1>
                </td>
            </tr>
        @endcomponent
    @endslot

    {{-- Body --}}
    {{ $slot }}

    {{-- Subcopy --}}
    @isset($subcopy)
        @slot('subcopy')
            @component('mail::subcopy')
                {{ $subcopy }}
            @endcomponent
        @endslot
    @endisset

    {{-- Footer --}}
    @slot('footer')
        @component('mail::footer')
            <table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation"  >
                <tbody>
                <tr >
                    <td style=" width: 100%; " >
                        <div align="center" style="padding: 9px" >
                            <div style="max-width: 200px; ">
                                <img src="{{ asset('assets/images/DIT-Logo_use.png') }}" alt="DIT AgTech Logo" style="max-width: 200px;">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr align="center" >
                    <td style="padding: 9px 0;" >
                        <table  border="0" cellpadding="0" cellspacing="0" role="presentation" style=" display: inline-block; " >
                            <tbody>
                            <tr>
                                <td style="padding: 0 10px 0 10px">
                                    <a href="https://www.facebook.com/ditagtech" target="_blank" style="text-decoration: none;">
                                        <img src="{{ asset('assets/images/facebook.png') }}" alt="LinkedIn" style="width: 24px; height: 24px;">
                                    </a>
                                </td>
                                <td style="padding: 0 10px 0 10px">
                                    <a href="https://www.instagram.com/ditagtech/" target="_blank" style="text-decoration: none;">
                                        <img src="{{ asset('assets/images/instagram.png') }}" alt="LinkedIn" style="width: 24px; height: 24px;">
                                    </a>
                                </td>
                                <td style="padding: 0 10px 0 10px">
                                    <a href="https://www.linkedin.com/company/ditagtech/" target="_blank" style="text-decoration: none;">
                                        <img src="{{ asset('assets/images/linkedin.png') }}" alt="LinkedIn" style="width: 24px; height: 24px;">
                                    </a>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px 0;">
                            <p style="font-size: 11px; text-align: center; margin: 0; color: #174889; font-weight: 400 " > We acknowledge the Traditional Owners of the land on which we work and recognise their continued custodianship and connection to the land, waters and community.&nbsp; </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 5px 0; ">
                        <p style="font-size: 11px; text-align: center; margin: 0; color: #666666" > This correspondence is for the named persons only. It may contain confidential or privileged information or both. No confidentiality or DIT privilege is waived or lost by any mis-transmission. If you receive this correspondence in error, please delete it from your system immediately and notify the sender. You must not disclose, copy or relay on any part of this correspondence, if you are not the intended recipient. Please consider the environment before printing this email you will save 5g of paper, 250mL of water and at least 35gm of CO2. </p>
                    </td>
                </tr>
                </tbody>
            </table>
        @endcomponent
    @endslot
@endcomponent
