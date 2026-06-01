const express = require("express");
const router = express.Router();


const {
  createSubscription,
  updateSubscription,
  getAllSubscription,
  getSubscriptionById,
  deleteSubscriptionById,
  activeOrDesactiveSubscription,
  getSubscriptionByStatus,
  activeOrDesactiveSubscriptionById,
} = require("../controllers/subscription/subscription.controller");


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

const {
  createMerchantService,
  updateMerchantService,
  getAllMerchantService,
  getMerchantServiceById,
  deletMerchantServiceById,
  activeOrDesactiveMerchantService,
  getMerchantServiceByStatus,
  activeOrDesactiveMerchantServiceById,
} = require("../controllers/merchant_service/merchant_service.controller");

router.post("/create-subscription",createApplication,createMerchantService, createSubscription);
router.post("/update-subscription", updateSubscription);
router.get("/get-all-subscription", getAllSubscription);
router.get("/get-subscription-by-id/:id", getSubscriptionById);
router.get("/delete-subscription-by-id/:id", deleteSubscriptionById);
router.get(
  "/active-or-desactive-subscription-by-id/:id",
  activeOrDesactiveSubscriptionById
);
router.get("/get-subscription-by-status/:status", getSubscriptionByStatus);

module.exports = router;
