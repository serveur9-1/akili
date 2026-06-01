const mongoose = require("mongoose");
const passport = require("passport");
const bcrypt = require("bcrypt");
const axios = require('axios');

const { reject, respond } = require("../../helpers");
const { rq_createUsers, rq_getAllMarchantType, rq_createMNOTransaction } = require("../../helpers/request.controller");
const { validator } = require("../../helpers/validator");
const { decriptRequest, makeRequest } = require("../../helpers/index");
const { generateJwt, hashPassword, verifyPassword } = require("../../models/utils/function.utils");

const ConnexionAkiPay = mongoose.model("connexionAkiPay");
const TransactionModel = mongoose.model("Transaction");

const {
    v1: uuidv1,
    v4: uuidv4,
} = require('uuid');
const { nextDay } = require("mongo-date-query");

module.exports.createConnexion = async (req, res, next) => {
    const { merchandId, callbackUrl, returnUrl } = req.body


    if (merchandId === "" || merchandId == undefined || merchandId == null) return reject(res, "L'id  du  marchand ne dois pas être vide");
    if (callbackUrl === "" || callbackUrl == undefined || callbackUrl == null) return reject(res, "Le callbackUrl ne dois pas être vide");
    if (returnUrl === "" || returnUrl == undefined || returnUrl == null) return reject(res, "Le returnUrl ne dois pas être vide");

    // try {
    console.log(req.transac)
    let conn = new ConnexionAkiPay();
    //    merchant.code = code;
    //  merchant.name = name;
    conn.idUser = merchandId;
    conn.idConnexion = uuidv4();
    conn.callbackUrl = callbackUrl
    conn.returnUrl = returnUrl
    conn.idTransaction=req.transac._id
    await conn.save();
    //next()
    var returnData ={
        responseCode:200,
        paymentUrl:process.env.paiementInterface+"/"+ conn.idConnexion 

    }
    return respond(res, returnData, "validate")

    // req.merchant=merchant
    // next()
    /*} catch (error) {
        console.log(error.message);
        return reject(res, "Une erreur est survenue pendant l'enregistrement du marchand");
    }*/
}

module.exports.getTransactionForPaymentPlateforme = async (req, res, next) => {
    var id = req.params.id
    console.log(id)
    var connexion= await ConnexionAkiPay.findOne({idConnexion:id})
    console.log(id)
    if(!connexion){
        return reject(res,"connexion non autorisée")
    }else if(connexion.status ===false){
        return reject(res,"connexion expirée")
    }else{
        var transaction = await TransactionModel.findOne({_id:connexion.idTransaction})
        if(!transaction){
            return reject(res,"transaction inexistante")
        }else{
            return respond(res,transaction)
        }
       
    }
}


