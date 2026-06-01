const axios = require('axios');

async function getUserRole(role) {
    let userRole = "";
    if (role !== null && (role === "ENQUETEUR" || role === "enqueteur")) {
        userRole = role.toUpperCase();
        return userRole;
    } else return erreur('Role incorrect ou innexistant');
}
module.exports.getUserRole = getUserRole;

async function saveDataAfterMapping(dataToSave) {
    console.log("in function");
    console.log(dataToSave);
    if (dataToSave.createdAt !== null) return res.status(200).json({ status: true, data: dataToSave });
    else return res.status(200).json({ status: false, message: "Echec!" });
}
module.exports.saveDataAfterMapping = saveDataAfterMapping;

function makeRequest(data) {
    return axios.post(process.env.msecureencrypt, { data: data, })
        .then(data => {
            // console.log(`statusCode: ${res.status}`);
            //console.log(data.data);
            return data

        })
        .catch(error => {
            console.error(error);
        });
}
module.exports.makeRequest = makeRequest;



function decriptRequest(data) {
    return axios.post(process.env.msecuredecrypt, { data: data, })
        .then(data => {
            // console.log(`statusCode: ${res.status}`);
            console.log(data.data);
            return data

        })
        .catch(error => {
            console.error(error);
        });
}
module.exports.decriptRequest = decriptRequest;



async function respond(res, data, key = 'data') {
    return res.json({ status: true, data: data });
    
}
module.exports.respond = respond;

module.exports.erreurChampVide = (variable) => {
    return {
        status: false,
        message: `le champ ${variable} est vide`
    }
}

module.exports.success = (result) => {
    return {
        status: true,
        message: result
    }
}

module.exports.erreur = (message) => {
    return {
        status: false,
        message: message
    }
}


async function reject(res, message, key = 'data', errors = []) {
    return res.status(200).jsonp({ status: false, [key]: message });
    /*
        var secureData = { status: false, [key]: message, errors: errors }
        secureData = JSON.stringify(secureData)
        var secureResponse = await makeRequest(secureData)
        console.log(secureResponse.data)

        return res.jsonp(secureResponse.data);*/
}
module.exports.reject = reject;


function getRandomInt(max) {
    return Math.floor(Math.random() * Math.floor(max));
}