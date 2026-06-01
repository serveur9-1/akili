const crypto = require ("crypto");
const { reject, respond } = require("../helpers");

const algorithm = "aes-256-cbc"; 
const initVector = crypto.randomBytes(16);
const Securitykey = crypto.randomBytes(32);

module.exports.encryptdata = async (req, res, next) => {

    var message = req.body.data
    console.log(message)
const cipher = crypto.createCipheriv(algorithm, Securitykey, initVector);
let encryptedData = cipher.update(message, "utf-8", "hex");
encryptedData += cipher.final("hex");

return respond(res,encryptedData)
}

module.exports.decryptdata = async (req, res, next) => {
    var encryptedData = req.body.data
    const decipher = crypto.createDecipheriv(algorithm, Securitykey, initVector);
    let decryptedData = decipher.update(encryptedData, "hex", "utf-8");
    decryptedData += decipher.final("utf8");
    
    return respond(res,decryptedData)
    }