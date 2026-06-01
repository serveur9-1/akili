const bcrypt = require('bcrypt');
const jwt = require('jsonwebtoken');
const crypto = require('crypto');
const { uuidv4 } = require('uuid');





const generateJwt = (self, type) => {

    const options = {
        expiresIn: process.env.JWT_EXP
    };
    const xsrfToken = crypto.randomBytes(64).toString('hex');
    const payload = {
        _id: self._id,
        nom: self.nom,
        prenom: self.prenom,
        email: self.email,
        xsrfToken: xsrfToken,
        type: type
    };

    return jwt.sign(payload, process.env.JWT_SECRET, options);
}


const hashPassword = (password) => {

    const saltRounds = 12;
    const salt = bcrypt.genSaltSync(saltRounds);
    const hash = bcrypt.hashSync(password, salt);
    return hash;
}


const verifyPassword = function(password, newPassword) { // change to this signature to get bound context
    return bcrypt.compareSync(password, newPassword);
};

const generateSlug = function( ){
    return uuid();
};

const generateRefenceOrCode = function(code){
    const format = code + "_" + new Date().getTime();
    return format;
};

module.exports.verifyPassword = verifyPassword;
module.exports.generateJwt = generateJwt;
module.exports.hashPassword = hashPassword;
module.exports.generateSlug = generateSlug;
module.exports.generateRefenceOrCode = generateRefenceOrCode;


// module.exports.GenerateSalt = async() => {
//     return await bcrypt.genSalt()    
// },

// module.exports.GeneratePassword = async (password, salt) => {
//     return await bcrypt.hash(password, salt);
// };


// module.exports.ValidatePassword = async (enteredPassword, savedPassword, salt) => {
//     return await this.GeneratePassword(enteredPassword, salt) === savedPassword;
// };

// module.exports.GenerateSignature = async (payload) => {
//     return await jwt.sign(payload, APP_SECRET, { expiresIn: '1d'} )
// }, 

// module.exports.ValidateSignature  = async(req) => {

//     const signature = req.get('Authorization');

//     console.log(signature);
    
//     if(signature){
//         const payload = await jwt.verify(signature.split(' ')[1], APP_SECRET);
//         req.user = payload;
//         return true;
//     }

//     return false
// };