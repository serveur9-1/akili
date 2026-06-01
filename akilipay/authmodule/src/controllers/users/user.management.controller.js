
const mongoose = require("mongoose");
const passport = require("passport");
const bcrypt = require("bcrypt");
const axios = require('axios');

const { reject, respond } = require("../../helpers");
const { rq_createUsers, rq_getAllMarchantType } = require("../../helpers/request.controller");
const { validator } = require("../../helpers/validator");
const { decriptRequest, makeRequest } = require("../../helpers/index");
const { generateJwt, hashPassword, verifyPassword } = require("../../models/utils/function.utils");




module.exports.createUsers = async (req, res) => {

    try {


        const { email, societe, description, type, password, firstname, lastname, idMerchantType } = req.body
        var sendData = {
            "email":email,
            "societe":societe,
            "description":description,
            "type":type,
            "password":password,
            "firstname":firstname,
            "lastname":lastname,
            "idMerchantType":idMerchantType
        }
        console.log(sendData)
        var data = await rq_createUsers(sendData)
        return respond(res,data.data)



    } catch (error) {
        return reject(res,error)

    }
};


module.exports.getMerchandType = async (req, res) => {

    try {

        var data = await rq_getAllMarchantType()
       // console.log(data)
        return respond(res, data.data)
    } catch (error) {

        return reject(res, error)
    }
};
