const { default: axios } = require("axios");
const { logger } = require("./logger");

const getSenderId = (phoneNumber) => {

    const services = {
        mtn: 'MGc7bd7a8d2b90dc1fcc307fa848180108M',
        int: 'MGc7bd7a8d2b90dc1fcc307fa848180108'
    }

    if(phoneNumber.length == 10) return services.mtn;
    return services.int;
}


const transformToIvorianNumber = (number) => {

    const sNumber = number + '';
    const ivoirianRegex = new RegExp(/^(225|00225|\+225|\+00225)?([0-9]{10})$/, 'g');

    const foo = ivoirianRegex.test(sNumber);
    if(foo == false) return null;

    const ivoirianNumberLength = 10;
    const start = sNumber.length - ivoirianNumberLength;
    const ivoirian = sNumber.substr(start, ivoirianNumberLength);
    return ivoirian;
}

const editPhoneNumber = (phoneNumber) => {
    let result = phoneNumber;
    const regex = new RegExp(/^(\+00225|00225|\+225|225)?[0-9]{10}$/, 'g');
    const foo = regex.test(phoneNumber);
    if(foo == true) result = transformToIvorianNumber(phoneNumber);
    return result;
}

/**
 * 
 * @param {String} text 
 * 
 * @description
 * - remove inappropriate chars in text
 * - encode text
 */
const editMessage = (text) => {
    const textWithoutChars = text.replace(/\n/g,'');
    const textEncoded = encodeURI(textWithoutChars);

    return textEncoded;
}


/** 
 * @param phoneNumber
 * @param text
 * 
 * @description
 * some chars in text cause issues: '\n', 
 * 
*/
const sendSMS = async (phoneNumber, text) => {
    try {
        const uri = 'http://161.97.96.87:3377/sendSMSwithParams';
        const message = editMessage(text);
        const tPhoneNumber = editPhoneNumber(phoneNumber);
        const senderId = getSenderId(tPhoneNumber);

        const requestURI = `${uri}/${message}/${tPhoneNumber}/${senderId}/`;

        // axios
       const response = await axios.post(requestURI);
       if(response.status != 200) return null;
       return response.data;
    }
    catch (e) {
        logger(e);
        return null;
    }
}

exports.sendSMS = sendSMS;
