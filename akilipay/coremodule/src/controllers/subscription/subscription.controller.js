const { respond,reject } = require("../../helpers");
const ApplicationModel = require("../../models/application/application.model");
const MerchantModel = require("../../models/merchant/merchant.model");
const MerchantServiceModel = require("../../models/merchant_service/merchant_service.model");
const SubscriptionModel = require("../../models/subscription/subscription.model");
const crypto = require("crypto");


function createmerchantKey(){
  const idMerchantService = crypto.randomBytes(16).toString("hex");
  const serviceMerchant = MerchantServiceModel.findOne({merchandKey:idMerchantService});
  if(serviceMerchant===null){
    createmerchantKey()
  }else{
    return idMerchantService
  }
}

module.exports.createSubscription = async (req, res) => {
  const {
  //  merchandKey,
    description,
    idMerchantService,
    idMerchant,
    idApplication,
  } = req.body;

  /*let user = req.user
  let profile= req.profile
  let merchand = req.merchand
  let app = req.application*/
  /*if (merchandKey === "" || merchandKey == undefined || merchandKey == null)
    return reject(res, "Le nom de l'applicaton ne dois pas être vide");
*/
  if (
    idMerchantService === "" || idMerchantService == undefined || idMerchantService == null
  )
    return reject(res, "L'id du service marchand ne dois pas être vide");

  if (idMerchant === "" || idMerchant == undefined || idMerchant == null)
    return reject(res, "L'id du marchand ne dois pas être vide");

  if (
    idApplication === "" || idApplication == undefined || idApplication == null
  )
    return reject(res, "L'id de l'application ne dois pas être vide");

  try {
    const merchant = MerchantModel.findById(idMerchant);
    if (!merchant)
      return reject(res, "Le marchand n'a pas été trouvé verifier l'id");

    const serviceMerchant = MerchantServiceModel.findById(idMerchantService);
    if (!serviceMerchant)
      return reject(
        res,
        "Le service marchand n'a pas été trouvé verifier l'id"
      );

    const application = ApplicationModel.findById(idApplication);
    if (!application)
      return reject(res, "L'application n'a pas été trouvé verifier l'id");

    let subscription = new SubscriptionModel();
    subscription.merchandKey = merchandKey;
    subscription.desciption = description;
    subscription.idMerchant = idMerchant;
    subscription.idMerchantService = idMerchantService;
    subscription.idApplication = app._id;

    await subscription.save();
    return respond(res, "Application crée avec succès", subscription);
  } catch (error) {
    console.log("--- ERREUR --- ", error.message);
    return reject(
      res,
      "Une erreur est survenue pendant l'enregistrement de la souscription"
    );
  }
};

module.exports.updateSubscription = async (req, res) => {
  const {
    id,
    merchandKey,
    description,
    idMerchantService,
    idMerchant,
    idApplication,
  } = req.body;

  if (id === "" || id == undefined || id == null)
    return reject(res, "Le nom de la souscription  ne dois pas être vide");

  if (
    idMerchantService === "" ||
    idMerchantService == undefined ||
    idMerchantService == null
  )
    return reject(res, "L'id du service marchand ne dois pas être vide");

  if (idMerchant === "" || idMerchant == undefined || idMerchant == null)
    return reject(res, "L'id du marchand ne dois pas être vide");

  if (
    idApplication === "" ||
    idApplication == undefined ||
    idApplication == null
  )
    return reject(res, "L'id de l'application ne dois pas être vide");

  try {
    let subscription = await SubscriptionModel.findOne({
      _id: mongoose.Types.ObjectId(id),
    });
    if (!subscription)
      return reject(res, "La souscription est inconnue ou inexistante");

    const merchant = MerchantModel.findById(idMerchant);
    if (!merchant)
      return reject(res, "Le marchand n'a pas été trouvé verifier l'id");

    const serviceMerchant = MerchantServiceModel.findById(idMerchantService);
    if (!serviceMerchant)
      return reject(
        res,
        "Le service marchand n'a pas été trouvé verifier l'id"
      );

    const application = ApplicationModel.findById(idApplication);
    if (!application)
      return reject(res, "L'application n'a pas été trouvé verifier l'id");

    subscription.merchandKey = merchandKey;
    subscription.desciption = description;
    subscription.idMerchant = idMerchant;
    subscription.idMerchantService = idMerchantService;
    subscription.idApplication = idApplication;

    await subscription.save();
    return respond(res, "Application crée avec succès", subscription);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur est survenue pendant la modification de l'application"
    );
  }
};


module.exports.getAllSubscription = async (req, res) => {
  try {
    const subscriptions = await SubscriptionModel.find()
      .sort({ createdAt: -1 })
      .populate("idMerchant")
      .populate("idMerchantService")
      .populate("idApplication");
    return respond(res, subscriptions);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de la recupération des souscriptions"
    );
  }
};

module.exports.getSubscriptionById = async (req, res) => {
  try {
    const subscription = await SubscriptionModel.findOne({ _id: req.params.id });
    if (!subscription)
      return reject(
        res,
        "L'identifiant de la subscription est inconnu ou inexistant"
      );
    return respond(res, subscription);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de la recupération de la subscription"
    );
  }
};


module.exports.deleteSubscriptionById = async (req, res) => {
  try {
    SubscriptionModel.findByIdAndRemove(req.params.id, (err, doc) => {
      if (!err) {
        return res.json({
          status: true,
          message: "Suppression effectuée avec succes.",
        });
      } else {
        return res.json({
          status: false,
          message: "Une erreur est survenu pendant la suppression",
        });
      }
    });
  } catch (e) {
    return res.json({
      status: false,
      message: "Une erreur est survenue pendant la suppression",
    });
  }
};

module.exports.activeOrDesactiveSubscriptionById = async (req, res, next) => {
  const id = req.params.id;
  if (id === "" || !id || id == null)
    return reject(res, "L'identifiant de la souscription est obligatoire");
  try {
    const subscription = await SubscriptionModel.findOne({ id });

    if (subscription === null)
      return reject(res, "La souscription est inconnue ou inexistante");
      subscription.active = !subscription.active;
    await subscription.save();
    return respond(res, subscription);
  } catch (error) {
    console.log(error.message);
    return reject(
      res,
      "Une erreur s'est produite lors de l'activation ou la désactivation de la subscription"
    );
  }
};

module.exports.getSubscriptionByStatus = async (req, res, next) => {
  const active =
    req.params.active.toLocaleUpperCase() == "ACTIVATE"
      ? true
      : req.params.active.toLocaleUpperCase() == "DESACTIVATE"
      ? false
      : null;

  if (active === null)
    return reject(res, "Le statut demandé est inconnu ou inexistant");

  try {
    const subscription = await SubscriptionModel.find({ active });

    return respond(res,"", subscription);
  } catch (error) {
    console.log("Error ---- ",error);
    return reject(
      res,
      "Une erreur s'est produite pendant la recupération des applications par status"
    );
  }
};

