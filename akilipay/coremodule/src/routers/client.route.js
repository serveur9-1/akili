const express = require("express");
const { createClient, generateClient, updateClient, getAllClient, getClientById, getClientByUserId, deleteClient } = require("../controllers/users/client.controller");
const router = express.Router();

router.post("/create-client", createClient);
router.get("/generate-client/:nbr", generateClient);
router.post("/update-client", updateClient);
router.get("/get-all-client", getAllClient);
router.get("/get-client-by-id/:id", getClientById);
router.get("/get-client-by-idUser/:id", getClientByUserId);
router.get("/delete-client/:id", deleteClient);

module.exports = router;
