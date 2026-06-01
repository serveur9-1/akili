const express = require("express");
const {
  createApplication,
  updateApplication,
  getAllApplication,
  getApplicationById,
  deleteApplicationById,
  activeOrDesactiveApplication,
  getApplicationByStatus,
  activeOrDesactiveApplicationById,
} = require("../controllers/application/application.controller");
const router = express.Router();

router.post("/create-application", createApplication);
router.post("/update-application", updateApplication);
router.get("/get-all-application", getAllApplication);
router.get("/get-application-by-id/:id", getApplicationById);
router.get("/delete-application-by-id/:id", deleteApplicationById);
router.get(
  "/active-or-desactive-application-by-id/:id",
  activeOrDesactiveApplicationById
);
router.get("/get-application-by-status/:status", getApplicationByStatus);

module.exports = router;
