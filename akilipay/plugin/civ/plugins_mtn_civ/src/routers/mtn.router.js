const express = require("express");
const router = express.Router();

const {generateuuid4, base64encoded} = require('../helpers/generator'); 

router.post('/apiuser', (req, res, next) => {
    console.log("**********************************************************************************");
    console.log("******************** API USER BOBY FROM MOMO DEVELOPER SANDBOX *******************");
    console.log("**********************************************************************************");
    console.log(req.body);
    console.log("**********************************************************************************");
    console.log("****************** END API USER BOBY FROM MOMO DEVELOPER SANDBOX *****************");
    console.log("**********************************************************************************");

    return res.json({status: true});
});

router.post('/requesttopaycallback', (req, res, next) => {
    console.log("****************************************************************************************");
    console.log("******************** REQUEST TO PAY BOBY FROM MOMO DEVELOPER SANDBOX *******************");
    console.log("****************************************************************************************");
    console.log(req.body);
    console.log("****************************************************************************************");
    console.log("****************** END REQUEST TO PAY BOBY FROM MOMO DEVELOPER SANDBOX *****************");
    console.log("****************************************************************************************");

    return res.json({status: true});
})

router.get('/uuid4', generateuuid4);

router.post('/base64encoded', async (req, res, next) => {

    const api_user = req.body.api_user || null;
    const api_key = req.body.api_key || null;

    if(api_key == null || api_user == null) return res.json({status: false, message: "Bad request"});

    const b64 = await base64encoded(api_user + ":" + api_key);

    return res.json({status: true, authorization_key: b64});
})

module.exports = router;
