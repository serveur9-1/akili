module.exports.roles = [
    "admin",
    "banker",
    "audit"
];


module.exports.userState = {
    valid: 'Validate',
    invalid: 'Invalidate',
    pending: 'Pending'
}

module.exports.usernameKeys = {
    "admin": "horeb",
    "enqueteur": "eqt"
}


module.exports.messages = {
    "400": "Bad Request.",
    "500": "An unexpected error occured.",
    "unexpectedErrorOccur": "unexpectedErrorOccur",
    "recordNotFound": "recordNotFound",
    "transferPaid": "transferPaid",
    "transferNotPaid": "transferNotPaid",
    "transferExpired": "transferExpired",
    "transferOnComplaint": "transferOnComplaint",
    "transferOnCancellation": "transferOnCancellation",
    "transferCanceled": "transferCanceled",
    "transferDeactivate": "transferDeactivate",
    "transferNotFound": "transferNotFound",
    "transactionNotFound": "transactionNotFound",
    "clientNotFound": "clientNotFound",
    "amlNotOK": "amlNotOK",
    "insufficientFunds": "insufficientFunds",
    "unauthorized": "unauthorized",
    "usernameRequired": "usernameRequired",
    "passwordRequired": "passwordRequired",
    "codeOtpSent": "codeOtpSent",
    "userNotFound": "userNotFound",
    "accessDeniedForUserNotActive": "accessDeniedForUserNotActive",
    "fileImportSucceed": "fileImportSucceed",
    "pdvNotExist": "pdvNotExist",
    "pdvUpdateFailed": "pdvUpdateFailed",
    "pdvNotActive": "pdvNotActive",
    "operateurNotExist": "operateurNotExist",
    "operateurUpdateFailed": "operateurUpdateFailed",
    "errorFileEmpty": "errorFileEmpty",
    "errorParamsInvalid": "errorParamsInvalid",
    "forbiddenActionForUser": "forbiddenActionForUser",
    "transferReceptionForbidden": "transferReceptionForbidden",
    "transferNotAvailableInCountry": "transferNotAvailableInCountry",
    "transferDestinationChangeForbidden": "transferDestinationChangeForbidden",
    "complaintAlreadyResolved": "complaintAlreadyResolved",
    "operationSucceedWithMinorErrors": "operationSucceedWithMinorErrors",
    "sousdisNotExist": "sousdisNotExist",
    "sousdisUpdateFailed": "sousdisUpdateFailed",
    "sousdisNotActive": "sousdisNotActive",
}