
const axios = require('axios');


//requette de creation des utilisateurs
function rq_createUsers(data) {
    return axios.post(process.env.mcoreBaseUrl+"/users/create-user", { data: data, })
        .then(data => {
            // console.log(`statusCode: ${res.status}`);
            //console.log(data.data);
            return data

        })
        .catch(error => {
            console.error(error);
        });
}
module.exports.rq_createUsers = rq_createUsers;


/**
 * get
 * @param {*} data 
 * @returns all merchan type
 */
function rq_getAllMarchantType() {
    return axios.get(process.env.mcoreBaseUrl+"/merchant-types/get-all-merchant-type")
        .then(data => {
            // console.log(`statusCode: ${res.status}`);
            //console.log(data.data);
            return data

        })
        .catch(error => {
            console.error(error);
        });
}

module.exports.rq_getAllMarchantType = rq_getAllMarchantType;


function rq_createMNOTransaction(data) {
    return axios.post(process.env.mcoreBaseUrl+"/transactions/create-transaction", { data: data, })
        .then(data => {
            // console.log(`statusCode: ${res.status}`);
            //console.log(data.data);
            return data

        })
        .catch(error => {
            console.error(error);
        });
}
module.exports.rq_createMNOTransaction = rq_createMNOTransaction;


function rq_valideMNOTransaction(data) {
    return axios.post(process.env.mcoreBaseUrl+"/transactions/update-transaction", { data: data, })
        .then(data => {
            // console.log(`statusCode: ${res.status}`);
            //console.log(data.data);
            return data

        })
        .catch(error => {
            console.error(error);
        });
}
module.exports.rq_valideMNOTransaction = rq_valideMNOTransaction;