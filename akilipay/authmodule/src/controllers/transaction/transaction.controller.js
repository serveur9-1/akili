const mongoose = require("mongoose");
const passport = require("passport");
const bcrypt = require("bcrypt");
const axios = require('axios');

const { reject, respond } = require("../../helpers");
const { rq_createUsers, rq_getAllMarchantType,rq_createMNOTransaction ,rq_valideMNOTransaction} = require("../../helpers/request.controller");
const { validator } = require("../../helpers/validator");
const { decriptRequest, makeRequest } = require("../../helpers/index");
const { generateJwt, hashPassword, verifyPassword } = require("../../models/utils/function.utils");
const ConnexionAkiPay = mongoose.model("connexionAkiPay");

module.exports.createmnotransaction= async (req, res, next) => {

    try{

   
        const {
            reference,amount,callbackUrl,currency,motif,country,cancelUrl,language,paymentNumber,token,redirectionToken,idServiceMerchand,PaymentMean,PaymentMode,returnUrl } = req.body;
        
          if (reference === "" || reference == undefined || reference == null) return reject(res, "La reference de la transaction ne dois pas être vide");
          if (amount === "" || amount == undefined || amount == null) return reject(res, "Le montant de la transaction ne dois pas être vide");
          if ( paymentNumber === "" ||paymentNumber == undefined || paymentNumber == null)return reject(res, "Le numéro de la transaction ne dois pas être vide");
          if (idServiceMerchand === "" || idServiceMerchand == undefined ||idServiceMerchand == null )return reject(res, "Le service marchand ne dois pas être vide");
          if ( PaymentMean === "" ||PaymentMean == undefined ||PaymentMean == null)return reject(res, "Le moyen de paiement ne dois pas être vide");
          if ( PaymentMode === "" ||PaymentMode == undefined || PaymentMode == null)return reject(res, "Le mode de paiement ne dois pas être vide");


          var sendData = {
            "reference":reference,
            "amount":amount,
            "callbackUrl":callbackUrl,
            "currency":currency,
            "motif":motif,
            "country":country,
            "language":language,
            "paymentNumber":paymentNumber,
            "token":token,
            "redirectionToken":redirectionToken,
            "idServiceMerchand":idServiceMerchand,
            "PaymentMean":PaymentMean,
            "PaymentMode":PaymentMode,
            "returnUrl":returnUrl,
            "cancelUrl":cancelUrl

        }

          var data = await rq_createMNOTransaction(sendData)
          console.log(data.data.data)
          var returnData =data.data
          if(returnData.status ===false){
            return reject(res,"transaction existe deja")
          }else{
            req.transac = data.data.data
            next()
          }
         


    }catch(e){

    }
}


module.exports.validateMnoTransaction= async (req, res, next) => {
 

  console.log(req.body)
    const {
      _id,reference,amount,callbackUrl,currency,motif,country,cancelUrl,language,paymentNumber,token,redirectionToken,idServiceMerchand,PaymentMean,PaymentMode,returnUrl } = req.body;
    
        if (_id === "" || _id == undefined || _id == null) return reject(res, "La reference de la transaction ne dois pas être vide");
      if (reference === "" || reference == undefined || reference == null) return reject(res, "La reference de la transaction ne dois pas être vide");
      if (amount === "" || amount == undefined || amount == null) return reject(res, "Le montant de la transaction ne dois pas être vide");
      if ( paymentNumber === "" ||paymentNumber == undefined || paymentNumber == null)return reject(res, "Le numéro de la transaction ne dois pas être vide");
      if (idServiceMerchand === "" || idServiceMerchand == undefined ||idServiceMerchand == null )return reject(res, "Le service marchand ne dois pas être vide");
      if ( PaymentMean === "" ||PaymentMean == undefined ||PaymentMean == null)return reject(res, "Le moyen de paiement ne dois pas être vide");
      if ( PaymentMode === "" ||PaymentMode == undefined || PaymentMode == null)return reject(res, "Le mode de paiement ne dois pas être vide");


      var sendData = {
        "id":_id,
        "reference":reference,
        "amount":amount,
        "callbackUrl":callbackUrl,
        "currency":currency,
        "motif":motif,
        "country":country,
        "language":language,
        "paymentNumber":paymentNumber,
        "token":token,
        "redirectionToken":redirectionToken,
        "idServiceMerchand":idServiceMerchand,
        "PaymentMean":PaymentMean,
        "PaymentMode":PaymentMode,
        "returnUrl":returnUrl,
        "cancelUrl":cancelUrl

    }

      var data = await rq_valideMNOTransaction(sendData)
      console.log(data.data.data)
     // req.transac = data.data.data
  //    next()
  var requestTransacton=data.data
  console.log(requestTransacton)
  if (requestTransacton.status===true){
    var connInfo = await ConnexionAkiPay.findOne({idTransaction :requestTransacton.data._id})
    connInfo.status = false
    await connInfo.save()
  }
  if(requestTransacton.status===false)return reject(res,"transaction deja validé")
  else  return respond(res,"enregistrement effectué")
}