const express = require("express");
const router = express.Router();

const {getAuthorization,transactionInitialization,callbackValidation} = require("../controllers/connector/connector.orange.ci.controller"); 

const verifyToken = require("../middlewares/verifyToken");

//Utilisateurs*

router.get("/generate-om-authorization",getAuthorization);
router.post("/initialize-om-tranasction",getAuthorization,transactionInitialization);


router.post("/callback-om-tranasction",callbackValidation);

module.exports = router;
