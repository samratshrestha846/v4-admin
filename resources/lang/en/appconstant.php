<?php

use App\AppConstants;

return [
    AppConstants::NOT_FOUND => "The requested resource can't be found",
    AppConstants::BAD_REQUEST => 'That was a bad request',
    AppConstants::UNAUTHORZED => "The request can't be authorized",
    AppConstants::ERR_RUNTIME_ERROR => 'There was some error while processing your request!',
    AppConstants::FORM_VALIDATION_ERROR => 'Failed validation rule!',
    AppConstants::SERVER_ERROR => 'There was some error while processing your request!',
    AppConstants::OK => 'Success',
    AppConstants::ROUTE_NOT_DEFINED => 'There is no route defined for the path',
    AppConstants::RESET_TOKEN_EXPIRED => 'The token is expired.',
    AppConstants::UNAUTHORIZED_ACCESS => 'The user doesn\'t have right roles to perform the action',
    AppConstants::INVALID_OTP => 'The OTP is invalid',
    AppConstants::OTP_EXPIRED => 'The OTP is expired',
];
