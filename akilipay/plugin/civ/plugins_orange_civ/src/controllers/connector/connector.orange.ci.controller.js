const axios = require('axios').default;
const { reject, respond } = require('../../helpers');
var request = require('request');


async function generateOrderID(length) {
    var result = '';
    var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    var charactersLength = characters.length;
    for (var i = 0; i < length; i++) {
        result += characters.charAt(Math.floor(Math.random() * charactersLength));
    }
    return result;
}

module.exports.getAuthorization = async(req, res, next) => {

try {
   
   var uriAuth ='https://api.orange.com/oauth/v3/token'
   const config = {
    method: 'post',
    url: uriAuth,
    headers: {Authorization : `Basic NzZFVExHZjU2c05BdGN0cVVEYnFWNmdHUG5tb1FZNkI6aEd3RW9vR3FWc1FrV0EwdA==`},
    data:"grant_type=client_credentials"
   }

var result = await axios(config)

console.log(result.data);
req.required=result.data
next()
} catch (error) {
    console.log(error)
}

}

module.exports.transactionInitialization = async(req, res, next) => {

  try {
    var tokenAuth =req.required
    var transaction =req.body
    var uriInit ='https://api.orange.com/orange-money-webpay/dev/v1/webpayment'
    const config = {
     method: 'post',
     url: uriInit,
     headers: {
      'Authorization' : `${tokenAuth.token_type} ${tokenAuth.access_token}`,
      'Accept': 'application/json',
      'Content-Type': 'application/json'
    },
     data:{
      "merchant_key": "e2f9fb4f",
      "currency": transaction.currency,
      "order_id": transaction.order_id,
      "amount": transaction.amount,
      "return_url": transaction.return_url,
      "cancel_url": transaction.cancel_url,
      "notif_url": transaction.notif_url,
      "lang": transaction.lang,
      "reference": transaction.reference
    }
    }
 
 var result = await axios(config)
 
  console.log(result.data);
    return respond(res,result.data)

  } catch (error) {
    console.log(error)
}
}

module.exports.callbackValidation = async(req, res, next) => {

  try {
     
     
  console.log(req.body);
 
  } catch (error) {
      console.log(error)
  }
  
  }